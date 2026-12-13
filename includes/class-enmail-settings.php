<?php
/**
 * Settings: storage, defaults and sanitization.
 */

if (!defined('ABSPATH')) {
    exit;
}

class EnMail_Settings {

    const OPTION = 'enmail_settings';

    private static $cache = null;

    public static function defaults() {
        return array(
            'mailer' => 'php',
            'preset' => 'other',
            'from_email' => '',
            'from_name' => '',
            'force_from' => false,
            'force_name' => false,
            'return_path' => true,
            'smtp_host' => '',
            'smtp_port' => 587,
            'smtp_encryption' => 'tls',
            'smtp_autotls' => true,
            'smtp_auth' => true,
            'smtp_user' => '',
            'smtp_pass' => '',
            'log' => true,
            'log_content' => false,
            'log_days' => 30,
            'disable_emails' => false,
        );
    }

    public static function all() {
        if (self::$cache === null) {
            $saved = get_option(self::OPTION, array());
            self::$cache = array_merge(self::defaults(), is_array($saved) ? $saved : array());
        }
        return self::$cache;
    }

    public static function get($key) {
        $all = self::all();
        return isset($all[$key]) ? $all[$key] : null;
    }

    public static function flush() {
        self::$cache = null;
    }

    /**
     * SMTP password, decrypted. A constant in wp-config.php wins when it is defined.
     */
    public static function smtp_password() {
        if (defined('ENMAIL_SMTP_PASS')) {
            return (string) constant('ENMAIL_SMTP_PASS');
        }
        return EnMail_Crypto::decrypt(self::get('smtp_pass'));
    }

    /**
     * Mailers: php and smtp here; add-ons add more with the enmail_mailers filter.
     */
    public static function mailers() {
        $mailers = array(
            'php' => array('label' => __('Default (PHP mail)', 'enmail-smtp'), 'icon' => 'bi-server'),
            'smtp' => array('label' => __('SMTP server', 'enmail-smtp'), 'icon' => 'bi-envelope-at'),
        );
        /**
         * Filters the available mailers. Add-ons add API mailers here and handle them
         * with the enmail_transport filter.
         *
         * @param array $mailers Key => array(label, icon).
         */
        return (array) apply_filters('enmail_mailers', $mailers);
    }

    public static function mailer() {
        $mailer = self::get('mailer');
        return array_key_exists($mailer, self::mailers()) ? $mailer : 'php';
    }

    public static function save($input) {
        $old = self::all();
        $new = $old;
        $mailer = isset($input['mailer']) ? sanitize_key($input['mailer']) : 'php';
        $new['mailer'] = array_key_exists($mailer, self::mailers()) ? $mailer : 'php';
        $preset = isset($input['preset']) ? sanitize_key($input['preset']) : 'other';
        $new['preset'] = array_key_exists($preset, EnMail_Presets::all()) ? $preset : 'other';
        $new['from_email'] = sanitize_email(isset($input['from_email']) ? $input['from_email'] : '');
        $new['from_name'] = sanitize_text_field(isset($input['from_name']) ? $input['from_name'] : '');
        foreach (array('force_from', 'force_name', 'return_path', 'smtp_autotls', 'smtp_auth', 'log', 'log_content', 'disable_emails') as $key) {
            $new[$key] = !empty($input[$key]);
        }
        $new['smtp_host'] = sanitize_text_field(isset($input['smtp_host']) ? trim($input['smtp_host']) : '');
        $new['smtp_port'] = isset($input['smtp_port']) ? max(1, min(65535, absint($input['smtp_port']))) : 587;
        $enc = isset($input['smtp_encryption']) ? sanitize_key($input['smtp_encryption']) : 'tls';
        $new['smtp_encryption'] = in_array($enc, array('none', 'ssl', 'tls'), true) ? $enc : 'tls';
        $new['smtp_user'] = sanitize_text_field(isset($input['smtp_user']) ? trim($input['smtp_user']) : '');
        $pass = isset($input['smtp_pass']) ? (string) $input['smtp_pass'] : '';
        if ($pass !== '') {
            $new['smtp_pass'] = EnMail_Crypto::encrypt($pass);
        } elseif (!empty($input['smtp_pass_clear'])) {
            $new['smtp_pass'] = '';
        }
        $new['log_days'] = isset($input['log_days']) ? max(1, min(365, absint($input['log_days']))) : 30;

        /**
         * Filters the settings before they are saved (add-ons save their own fields here).
         *
         * @param array $new   Settings to save.
         * @param array $input Raw input.
         * @param array $old   Previous settings.
         */
        $new = (array) apply_filters('enmail_save_settings', $new, $input, $old);
        update_option(self::OPTION, $new, false);
        self::flush();
        return $new;
    }
}
