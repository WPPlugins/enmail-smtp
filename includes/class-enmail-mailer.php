<?php
/**
 * Sending: sets the From address, sends through PHP mail, SMTP or an add-on transport,
 * tries a fallback when one is configured, and logs every email.
 */

if (!defined('ABSPATH')) {
    exit;
}

class EnMail_Mailer {

    /** Test mode: SMTP conversation is recorded (passwords hidden). */
    private static $testing = false;
    private static $delivered = false;
    private static $taken_at = null;
    private static $transcript = array();
    private static $last_server = '';

    public static function init() {
        add_filter('pre_wp_mail', array(__CLASS__, 'take_over'), 1);
        add_filter('wp_mail_from', array(__CLASS__, 'from_email'), 99);
        add_filter('wp_mail_from_name', array(__CLASS__, 'from_name'), 99);
    }

    /**
     * Before wp_mail() builds the email, make sure it uses our PHPMailer.
     */
    public static function take_over($return) {
        global $phpmailer;
        if (!($phpmailer instanceof EnMail_PHPMailer)) {
            require_once ABSPATH . WPINC . '/PHPMailer/PHPMailer.php';
            require_once ABSPATH . WPINC . '/PHPMailer/SMTP.php';
            require_once ABSPATH . WPINC . '/PHPMailer/Exception.php';
            if (file_exists(ABSPATH . WPINC . '/class-wp-phpmailer.php')) {
                require_once ABSPATH . WPINC . '/class-wp-phpmailer.php';
            }
            require_once ENMAIL_DIR . 'includes/class-enmail-sender.php';
            $phpmailer = new EnMail_PHPMailer(true); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- wp_mail() reuses this global; ours only changes how it is sent.
            $phpmailer::$validator = static function ($email) {
                return (bool) is_email($email);
            };
        }
        return $return;
    }

    private static function default_from() {
        $host = wp_parse_url(network_home_url(), PHP_URL_HOST);
        if (strpos((string) $host, 'www.') === 0) {
            $host = substr($host, 4);
        }
        return 'wordpress@' . $host;
    }

    /**
     * Use the configured address when forced, or instead of WordPress' default one.
     */
    public static function from_email($email) {
        $mine = EnMail_Settings::get('from_email');
        if ($mine === '') {
            // No From set: with an SMTP account that is an email, send from that account. The
            // default wordpress@ address is often refused by Gmail and others (SPF, DMARC).
            $user = (string) EnMail_Settings::get('smtp_user');
            if (EnMail_Settings::mailer() === 'smtp' && is_email($user) && $email === self::default_from()) {
                return $user;
            }
            return $email;
        }
        return (EnMail_Settings::get('force_from') || $email === self::default_from()) ? $mine : $email;
    }

    public static function from_name($name) {
        $mine = EnMail_Settings::get('from_name');
        if ($mine === '') {
            return $name;
        }
        return (EnMail_Settings::get('force_name') || $name === 'WordPress') ? $mine : $name;
    }

    /* ------------------------------------------------------------------ Sending */

    public static function deliver($mail) {
        self::$delivered = true;
        $mailer = EnMail_Settings::mailer();
        $source = EnMail_Log::source();

        if (EnMail_Settings::get('disable_emails') && !self::$testing) {
            EnMail_Log::add($mail, 'blocked', $mailer, __('Emails are turned off in EnMail SMTP.', 'enmail-smtp'), $source);
            return true;
        }

        $used = $mailer;
        $error = '';
        $ok = false;
        try {
            $ok = self::send_with($mailer, $mail);
        } catch (\Exception $e) {
            $error = $e->getMessage();
        }

        if (!$ok) {
            if ($error === '') {
                $error = $mail->ErrorInfo !== '' ? $mail->ErrorInfo : __('The email could not be sent.', 'enmail-smtp');
            }
            $error .= self::server_reply($mail);
            /**
             * Filters the backup mailer tried when the main one fails ('' = none).
             *
             * @param string $fallback Mailer key.
             * @param string $mailer   Mailer that failed.
             * @param string $error    Error message.
             */
            $fallback = (string) apply_filters('enmail_fallback_mailer', '', $mailer, $error);
            if ($fallback !== '' && $fallback !== $mailer && !self::$testing) {
                try {
                    if (self::send_with($fallback, $mail)) {
                        $ok = true;
                        $used = $fallback;
                        /* translators: 1: main mailer, 2: error */
                        $error = sprintf(__('Sent with the backup connection after %1$s failed: %2$s', 'enmail-smtp'), $mailer, $error);
                    }
                } catch (\Exception $e) {
                    $error .= ' | ' . $e->getMessage();
                }
            }
        }

        $log_id = EnMail_Log::add($mail, $ok ? 'sent' : 'failed', $used, $ok ? ($used !== $mailer ? $error : '') : $error, $source);

        /**
         * Fires after each email.
         *
         * @param bool   $ok     Sent or not.
         * @param object $mail   PHPMailer instance.
         * @param string $used   Mailer used.
         * @param string $error  Error message ('' when sent normally).
         * @param int    $log_id Log row ID (0 when the log is off).
         */
        do_action('enmail_after_send', $ok, $mail, $used, $error, $log_id);

        if (!$ok) {
            throw new PHPMailer\PHPMailer\Exception(esc_html($error));
        }
        return true;
    }

    /**
     * The SMTP server's own answer (code and text, not translated), when there is one.
     */
    private static function server_reply($mail) {
        if ($mail->Mailer !== 'smtp') {
            return '';
        }
        // Last error answer of the server (4xx/5xx), else the connection error.
        foreach (array_reverse(self::$transcript) as $line) {
            if (preg_match('/SERVER -> CLIENT:\s*([45]\d\d[ -].*)$/', $line, $m)) {
                return ' [' . trim($m[1]) . ']';
            }
        }
        foreach (array_reverse(self::$transcript) as $line) {
            if (stripos($line, 'Connection failed') !== false || stripos($line, 'Failed to connect') !== false || stripos($line, 'SMTP ERROR') !== false) {
                return ' [' . trim(preg_replace('/^.*?(Connection failed|Failed to connect|SMTP ERROR)/i', '$1', $line)) . ']';
            }
        }
        return '';
    }

    /**
     * Send with one mailer. Returns true or throws.
     */
    public static function send_with($key, $mail) {
        if ($key === 'php') {
            $mail->isMail();
            return $mail->native_send();
        }
        if ($key === 'smtp') {
            self::configure_smtp($mail);
            return $mail->native_send();
        }
        /**
         * Filters the transport of an add-on mailer: an object with a send($phpmailer)
         * method returning true or a WP_Error. The message is already built (preSend()).
         *
         * @param object|null $transport Transport.
         * @param string      $key       Mailer key.
         */
        $transport = apply_filters('enmail_transport', null, $key);
        if (!is_object($transport) || !method_exists($transport, 'send')) {
            throw new PHPMailer\PHPMailer\Exception(esc_html__('This mailer is not available. Is Enwebs Suite Pro active?', 'enmail-smtp'));
        }
        if (!$mail->preSend()) {
            throw new PHPMailer\PHPMailer\Exception(esc_html($mail->ErrorInfo));
        }
        $result = $transport->send($mail);
        if (is_wp_error($result)) {
            throw new PHPMailer\PHPMailer\Exception(esc_html($result->get_error_message()));
        }
        return true;
    }

    private static function configure_smtp($mail) {
        $s = EnMail_Settings::all();
        $mail->isSMTP();
        $mail->Host = $s['smtp_host'];
        $mail->Port = (int) $s['smtp_port'];
        $mail->SMTPSecure = $s['smtp_encryption'] === 'none' ? '' : $s['smtp_encryption'];
        $mail->SMTPAutoTLS = $s['smtp_encryption'] === 'none' ? (bool) $s['smtp_autotls'] : false;
        $mail->SMTPAuth = (bool) $s['smtp_auth'];
        if ($mail->SMTPAuth) {
            $mail->Username = $s['smtp_user'];
            $mail->Password = EnMail_Settings::smtp_password();
        }
        $mail->Timeout = 20;
        // Never wait minutes for a server that stops answering (PHPMailer waits 300 seconds by default).
        $mail->getSMTPInstance()->Timelimit = 30;
        if ($s['return_path']) {
            $mail->Sender = $mail->From;
        }
        // The conversation is kept in memory (never printed) so a failure can show the
        // server's own answer; a test keeps all of it for the technical log.
        self::$transcript = self::$testing ? self::$transcript : array();
        $mail->SMTPDebug = self::$testing ? 3 : 2;
        $mail->Debugoutput = array(__CLASS__, 'record');
    }

    /**
     * Keep the SMTP conversation of a test, without credentials.
     */
    public static function record($line) {
        $line = rtrim((string) $line);
        if (strpos($line, 'SERVER -> CLIENT:') !== false) {
            self::$last_server = trim(substr($line, strpos($line, ':') + 1));
        } elseif (strpos($line, 'CLIENT -> SERVER:') !== false) {
            $payload = trim(substr($line, strpos($line, ':') + 1));
            if (strpos(self::$last_server, '334') === 0 || stripos($payload, 'AUTH PLAIN ') === 0 || stripos($payload, 'AUTH XOAUTH2 ') === 0) {
                $line = 'CLIENT -> SERVER: [' . __('hidden', 'enmail-smtp') . ']';
            }
        }
        self::$transcript[] = $line;
        if (!self::$testing && count(self::$transcript) > 40) {
            array_shift(self::$transcript);
        }
    }

    /* ------------------------------------------------------------------ Test */

    /**
     * Send a test email. Returns array(ok, error, transcript, hints).
     */
    public static function test($to, $html = true) {
        self::$testing = true;
        self::$transcript = array();
        $error = '';
        $catch = function ($wp_error) use (&$error) {
            $error = $wp_error->get_error_message();
        };
        add_action('wp_mail_failed', $catch);

        $site = wp_specialchars_decode(get_bloginfo('name'), ENT_QUOTES);
        $mailers = EnMail_Settings::mailers();
        $mailer = $mailers[EnMail_Settings::mailer()]['label'];
        /* translators: %s: site name */
        $subject = sprintf(__('[%s] EnMail SMTP test email', 'enmail-smtp'), $site);
        if ($html) {
            $body = '<div style="font-family:-apple-system,Segoe UI,Roboto,Arial,sans-serif;max-width:520px;margin:0 auto;padding:28px;border-radius:14px;background:#f8fafc;color:#0f172a">'
                . '<div style="font-size:40px">&#9993;&#65039;</div>'
                . '<h2 style="margin:10px 0 8px">' . esc_html__('It works!', 'enmail-smtp') . '</h2>'
                /* translators: 1: site name, 2: mailer */
                . '<p style="margin:0 0 12px;line-height:1.6">' . esc_html(sprintf(__('This test email was sent from %1$s with %2$s.', 'enmail-smtp'), $site, $mailer)) . '</p>'
                . '<p style="margin:0;color:#64748b;font-size:13px">' . esc_html(wp_date(get_option('date_format') . ' ' . get_option('time_format'))) . ' · EnMail SMTP</p></div>';
            $headers = array('Content-Type: text/html; charset=UTF-8');
        } else {
            /* translators: 1: site name, 2: mailer */
            $body = sprintf(__("It works! This test email was sent from %1\$s with %2\$s.", 'enmail-smtp'), $site, $mailer);
            $headers = array();
        }
        self::$delivered = false;
        $probes = self::add_probes();
        $ok = wp_mail($to, $subject, $body, $headers);
        foreach ($probes as $priority => $probe) {
            remove_filter('pre_wp_mail', $probe, $priority);
        }
        if ($ok && !self::$delivered) {
            // wp_mail() said yes, but the email never reached EnMail SMTP: something else took it.
            $ok = false;
            $who = self::interceptors(self::$taken_at);
            $error = $who
                /* translators: %s: plugin or file names */
                ? sprintf(__('The email was not sent: %s took it before EnMail SMTP could send it. Turn that plugin off, or set it to let emails through, and try again.', 'enmail-smtp'), implode(', ', $who))
                : __('The email was not sent: another plugin took it before EnMail SMTP could send it.', 'enmail-smtp');
        }

        remove_action('wp_mail_failed', $catch);
        self::$testing = false;
        $transcript = implode("\n", self::$transcript);
        return array(
            'ok' => (bool) $ok,
            'error' => $error,
            'transcript' => $transcript,
            'hints' => $ok || !self::$delivered ? array() : self::diagnose($error . "\n" . $transcript),
        );
    }

    /**
     * A probe after each priority of pre_wp_mail notes where the answer stopped being empty,
     * so the plugin that kept the email can be named.
     */
    private static function add_probes() {
        global $wp_filter;
        self::$taken_at = null;
        $probes = array();
        if (empty($wp_filter['pre_wp_mail'])) {
            return $probes;
        }
        foreach (array_keys($wp_filter['pre_wp_mail']->callbacks) as $priority) {
            $probes[$priority] = static function ($value) use ($priority) {
                if ($value !== null && self::$taken_at === null) {
                    self::$taken_at = $priority;
                }
                return $value;
            };
            add_filter('pre_wp_mail', $probes[$priority], $priority);
        }
        return $probes;
    }

    /**
     * Plugins (or must-use files) hooked to pre_wp_mail, at one priority or at all of them.
     */
    public static function interceptors($priority = null) {
        global $wp_filter;
        $out = array();
        if (empty($wp_filter['pre_wp_mail'])) {
            return $out;
        }
        foreach ($wp_filter['pre_wp_mail']->callbacks as $at => $callbacks) {
            if ($priority !== null && (int) $at !== (int) $priority) {
                continue;
            }
            foreach ($callbacks as $cb) {
                $fn = $cb['function'];
                if (is_array($fn) && is_string($fn[0]) && $fn[0] === __CLASS__) {
                    continue;
                }
                try {
                    $ref = is_array($fn) ? new ReflectionMethod($fn[0], $fn[1]) : (is_string($fn) && strpos($fn, '::') !== false ? new ReflectionMethod($fn) : new ReflectionFunction($fn));
                    $file = wp_normalize_path((string) $ref->getFileName());
                } catch (ReflectionException $e) {
                    continue;
                }
                $plugins = wp_normalize_path(WP_PLUGIN_DIR) . '/';
                $mu = wp_normalize_path(WPMU_PLUGIN_DIR) . '/';
                if (strpos($file, $plugins) === 0) {
                    $slug = strtok(substr($file, strlen($plugins)), '/');
                    $out[] = sprintf('"%s"', $slug);
                } elseif (strpos($file, $mu) === 0) {
                    /* translators: %s: file name */
                    $out[] = sprintf(__('the must-use file "%s"', 'enmail-smtp'), basename($file));
                } else {
                    $out[] = sprintf('"%s"', basename($file));
                }
            }
        }
        return array_values(array_unique($out));
    }

    /**
     * Plain-language advice for common errors.
     */
    public static function diagnose($text) {
        $text = strtolower($text);
        $hints = array();
        $rules = array(
            array(array('could not authenticate', '535', '534', 'authentication failed', 'authentication credentials', 'auth not accepted', 'authenticate', 'password command failed', 'username command failed', 'username and password not accepted', 'invalid credentials'),
                __('The server refused the username or password. Check them again; Gmail, Yahoo, iCloud and Outlook need an "app password", not your normal password.', 'enmail-smtp')),
            array(array('could not connect to smtp host', 'connection refused', 'connection timed out', 'failed to connect', 'failed to connect to server', 'network is unreachable', 'timed out'),
                __('The site could not reach the SMTP server. Check the host name; many hostings block ports 25, 465 or 587. Try the other port (587 with TLS, 465 with SSL) or 2525, or ask your hosting to open it.', 'enmail-smtp')),
            array(array('certificate', 'ssl operation failed', 'tls', 'crypto'),
                __('The secure connection failed. Use SSL with port 465 and TLS with port 587. If your own server has a self-signed certificate, ask your hosting for its valid host name.', 'enmail-smtp')),
            array(array('sender address rejected', 'not owned by user', 'sender not allowed', 'from address', 'not authorized to send', 'send as'),
                __('The server does not let this account send from the "From" address. Set the From email to the same address as the SMTP account (or a verified sender) and turn on "Force From email".', 'enmail-smtp')),
            array(array('could not instantiate mail function', 'mail() function'),
                __('PHP mail is not available on this server. Choose "SMTP server" and use the details of an email account or service.', 'enmail-smtp')),
            array(array('getaddrinfo', 'name or service not known', 'no such host'),
                __('The SMTP host name does not exist. Check for typos (for example smtp.gmail.com).', 'enmail-smtp')),
            array(array('smtp auth', 'smtpclientauthentication is disabled', '5.7.139', '5.7.3'),
                __('SMTP authentication is disabled for this mailbox. In Microsoft 365, enable "Authenticated SMTP" for the user, or use a transactional email service.', 'enmail-smtp')),
            array(array('daily', 'quota', 'limit exceeded', 'too many'),
                __('The account reached a sending limit. Wait or use a transactional email service with a higher limit.', 'enmail-smtp')),
        );
        foreach ($rules as $rule) {
            foreach ($rule[0] as $needle) {
                if (strpos($text, $needle) !== false) {
                    $hints[] = $rule[1];
                    break;
                }
            }
        }
        if (!$hints) {
            $hints[] = __('Check every SMTP field again and open the technical log below; the last lines from the server usually explain the problem.', 'enmail-smtp');
        }
        return array_values(array_unique($hints));
    }
}
