<?php
/**
 * Email log: one row per email (recipients, subject, status, error and which plugin or
 * theme sent it). Add-ons can also store the content with the enmail_log_content filter.
 */

if (!defined('ABSPATH')) {
    exit;
}

class EnMail_Log {

    const DB_VERSION = '1';
    const CRON = 'enmail_log_cleanup';

    public static function init() {
        add_action('admin_init', array(__CLASS__, 'maybe_install'));
        add_action(self::CRON, array(__CLASS__, 'cleanup'));
        // Scheduling reads every plugin's cron schedules, whose labels are translated: wait for init.
        $schedule = static function () {
            if (!wp_next_scheduled(self::CRON)) {
                wp_schedule_event(time() + HOUR_IN_SECONDS, 'daily', self::CRON);
            }
        };
        if (did_action('init')) {
            $schedule();
        } else {
            add_action('init', $schedule);
        }
    }

    public static function table() {
        global $wpdb;
        return $wpdb->prefix . 'enmail_log';
    }

    public static function install() {
        global $wpdb;
        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        $charset = $wpdb->get_charset_collate();
        dbDelta('CREATE TABLE ' . self::table() . " (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            created_at datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
            status varchar(20) NOT NULL DEFAULT '',
            mailer varchar(40) NOT NULL DEFAULT '',
            to_email text NULL,
            subject varchar(255) NOT NULL DEFAULT '',
            error text NULL,
            source varchar(120) NOT NULL DEFAULT '',
            headers longtext NULL,
            body longtext NULL,
            attachments text NULL,
            PRIMARY KEY  (id),
            KEY created_at (created_at),
            KEY status (status)
        ) $charset;");
        // Only record the version once the table really exists.
        if ($wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', self::table())) === self::table()) { // phpcs:ignore WordPress.DB.DirectDatabaseQuery
            update_option('enmail_db', self::DB_VERSION, false);
        }
    }

    public static function maybe_install() {
        if (get_option('enmail_db') !== self::DB_VERSION) {
            self::install();
        }
    }

    /**
     * Which plugin or theme called wp_mail().
     */
    public static function source() {
        $plugins = wp_normalize_path(WP_PLUGIN_DIR) . '/';
        $mu = wp_normalize_path(WPMU_PLUGIN_DIR) . '/';
        $themes = wp_normalize_path(get_theme_root()) . '/';
        foreach (debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS) as $frame) { // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_debug_backtrace -- finds the plugin that sent the email.
            if (empty($frame['file'])) {
                continue;
            }
            $file = wp_normalize_path($frame['file']);
            if (strpos($file, $plugins) === 0) {
                $slug = strtok(substr($file, strlen($plugins)), '/');
                if ($slug !== 'enmail-smtp' && $slug !== 'enwebs-pro') {
                    return 'plugin:' . $slug;
                }
            } elseif (strpos($file, $mu) === 0) {
                return 'mu:' . strtok(substr($file, strlen($mu)), '/');
            } elseif (strpos($file, $themes) === 0) {
                return 'theme:' . strtok(substr($file, strlen($themes)), '/');
            }
        }
        return 'wordpress';
    }

    /**
     * Readable name of a source.
     */
    public static function source_label($source) {
        if ($source === 'wordpress' || $source === '') {
            return 'WordPress';
        }
        list($type, $slug) = array_pad(explode(':', $source, 2), 2, '');
        if ($type === 'plugin') {
            if (!function_exists('get_plugins')) {
                require_once ABSPATH . 'wp-admin/includes/plugin.php';
            }
            foreach (get_plugins() as $file => $data) {
                if (strtok($file, '/') === $slug) {
                    return $data['Name'];
                }
            }
        } elseif ($type === 'theme') {
            $theme = wp_get_theme($slug);
            if ($theme->exists()) {
                return $theme->get('Name');
            }
        }
        return $slug;
    }

    /**
     * @param PHPMailer\PHPMailer\PHPMailer $mail
     */
    public static function add($mail, $status, $mailer, $error = '', $source = '') {
        if (!EnMail_Settings::get('log')) {
            return 0;
        }
        global $wpdb;
        $to = array();
        foreach (array_merge($mail->getToAddresses(), $mail->getCcAddresses(), $mail->getBccAddresses()) as $address) {
            $to[] = $address[0];
        }
        $row = array(
            'created_at' => current_time('mysql'),
            'status' => $status,
            'mailer' => $mailer,
            'to_email' => implode(', ', $to),
            'subject' => mb_substr((string) $mail->Subject, 0, 250),
            'error' => (string) $error,
            'source' => $source,
        );
        /**
         * Filters whether the content of the email (headers, body, attachment names) is kept in the log.
         *
         * @param bool $keep The "Keep the content of each email" setting.
         */
        if (apply_filters('enmail_log_content', (bool) EnMail_Settings::get('log_content'))) {
            $names = array();
            foreach ($mail->getAttachments() as $attachment) {
                $names[] = array('path' => $attachment[0], 'name' => $attachment[2]);
            }
            $row['headers'] = wp_json_encode(array(
                'from' => array($mail->From, $mail->FromName),
                'reply_to' => array_values(array_map(function ($r) { return $r[0]; }, $mail->getReplyToAddresses())),
                'cc' => array_map(function ($r) { return $r[0]; }, $mail->getCcAddresses()),
                'bcc' => array_map(function ($r) { return $r[0]; }, $mail->getBccAddresses()),
                'content_type' => $mail->ContentType,
                'custom' => $mail->getCustomHeaders(),
            ));
            $row['body'] = (string) $mail->Body;
            $row['attachments'] = wp_json_encode($names);
        }
        $wpdb->insert(self::table(), $row); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
        return (int) $wpdb->insert_id;
    }

    /**
     * Readable plain text of a saved email body. HTML is never rendered in the admin, so opening
     * a log entry loads nothing from outside (no remote images or tracking pixels).
     */
    public static function body_text($body, $is_html) {
        $body = (string) $body;
        if (!$is_html) {
            return trim($body);
        }
        $text = preg_replace('#<(head|style|script|title)\b[^>]*>.*?</\1>#is', '', $body);
        $text = preg_replace_callback('#<a\b[^>]*href=(["\'])(.*?)\1[^>]*>(.*?)</a>#is', function ($m) {
            $label = trim(wp_strip_all_tags($m[3]));
            $url = trim(html_entity_decode($m[2], ENT_QUOTES, 'UTF-8'));
            return ($label !== '' && $label !== $url) ? $label . ' (' . $url . ')' : $url;
        }, $text);
        $text = preg_replace('#<img\b[^>]*>#i', ' [' . __('image', 'enmail-smtp') . '] ', $text);
        $text = preg_replace('#<br\s*/?>#i', "\n", $text);
        $text = preg_replace('#</(li|tr)>#i', "\n", $text);
        $text = preg_replace('#</(p|div|h[1-6]|ul|ol|table|blockquote|section|header|footer)>#i', "\n\n", $text);
        $text = preg_replace('#<li\b[^>]*>#i', '- ', $text);
        $text = html_entity_decode(wp_strip_all_tags($text), ENT_QUOTES, 'UTF-8');
        $text = preg_replace("/[ \t\x{00A0}]+/u", ' ', $text);
        $text = preg_replace("/ *\n */", "\n", $text);
        $text = preg_replace("/\n{3,}/", "\n\n", $text);
        return trim($text);
    }

    public static function get($id) {
        global $wpdb;
        return $wpdb->get_row($wpdb->prepare('SELECT * FROM %i WHERE id = %d', self::table(), $id)); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
    }

    /**
     * Page of rows. $args: status, search, page, per_page.
     */
    public static function query($args) {
        global $wpdb;
        $args = wp_parse_args($args, array('status' => '', 'search' => '', 'page' => 1, 'per_page' => 25));
        $status = in_array($args['status'], array('sent', 'failed', 'blocked'), true) ? $args['status'] : '';
        $search = (string) $args['search'];
        $like = '%' . $wpdb->esc_like($search) . '%';
        $total = (int) $wpdb->get_var($wpdb->prepare( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
            "SELECT COUNT(*) FROM %i WHERE (%s = '' OR status = %s) AND (%s = '' OR to_email LIKE %s OR subject LIKE %s)",
            self::table(), $status, $status, $search, $like, $like
        ));
        $rows = $wpdb->get_results($wpdb->prepare( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
            "SELECT id, created_at, status, mailer, to_email, subject, error, source FROM %i WHERE (%s = '' OR status = %s) AND (%s = '' OR to_email LIKE %s OR subject LIKE %s) ORDER BY id DESC LIMIT %d OFFSET %d",
            self::table(), $status, $status, $search, $like, $like, (int) $args['per_page'], max(0, ((int) $args['page'] - 1) * (int) $args['per_page'])
        ));
        return array('rows' => $rows, 'total' => $total);
    }

    /**
     * Sent and failed counts for the last $days days.
     */
    public static function stats($days = 7) {
        global $wpdb;
        $since = wp_date('Y-m-d H:i:s', time() - $days * DAY_IN_SECONDS);
        $rows = $wpdb->get_results($wpdb->prepare('SELECT status, COUNT(*) AS n FROM %i WHERE created_at >= %s GROUP BY status', self::table(), $since)); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
        $out = array('sent' => 0, 'failed' => 0, 'blocked' => 0);
        foreach ($rows as $row) {
            $out[$row->status] = (int) $row->n;
        }
        return $out;
    }

    public static function cleanup() {
        global $wpdb;
        $days = max(1, (int) EnMail_Settings::get('log_days'));
        $wpdb->query($wpdb->prepare('DELETE FROM %i WHERE created_at < %s', self::table(), wp_date('Y-m-d H:i:s', time() - $days * DAY_IN_SECONDS))); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
    }

    public static function clear() {
        global $wpdb;
        $wpdb->query($wpdb->prepare('TRUNCATE TABLE %i', self::table())); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.DirectDatabaseQuery.SchemaChange
    }

    public static function delete($id) {
        global $wpdb;
        $wpdb->delete(self::table(), array('id' => (int) $id)); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
    }
}
