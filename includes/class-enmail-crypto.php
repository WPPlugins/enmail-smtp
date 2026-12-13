<?php
/**
 * Stores passwords and API keys encrypted with a key derived from the site salts.
 */

if (!defined('ABSPATH')) {
    exit;
}

class EnMail_Crypto {

    const PREFIX = 'enm1:';

    private static function key() {
        return hash('sha256', wp_salt('secure_auth') . '|enmail-smtp', true);
    }

    public static function encrypt($plain) {
        $plain = (string) $plain;
        if ($plain === '' || !function_exists('openssl_encrypt')) {
            return $plain;
        }
        $iv = random_bytes(16);
        $cipher = openssl_encrypt($plain, 'aes-256-cbc', self::key(), OPENSSL_RAW_DATA, $iv);
        if ($cipher === false) {
            return '';
        }
        $mac = hash_hmac('sha256', $iv . $cipher, self::key(), true);
        return self::PREFIX . base64_encode($iv . $mac . $cipher); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode -- binary ciphertext storage.
    }

    public static function decrypt($value) {
        $value = (string) $value;
        if (strpos($value, self::PREFIX) !== 0) {
            return $value;
        }
        $raw = base64_decode(substr($value, strlen(self::PREFIX)), true); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_decode -- binary ciphertext storage.
        if ($raw === false || strlen($raw) < 49) {
            return '';
        }
        $iv = substr($raw, 0, 16);
        $mac = substr($raw, 16, 32);
        $cipher = substr($raw, 48);
        if (!hash_equals(hash_hmac('sha256', $iv . $cipher, self::key(), true), $mac)) {
            return '';
        }
        $plain = openssl_decrypt($cipher, 'aes-256-cbc', self::key(), OPENSSL_RAW_DATA, $iv);
        return $plain === false ? '' : $plain;
    }
}
