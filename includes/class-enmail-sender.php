<?php
/**
 * PHPMailer used by wp_mail() while EnMail SMTP is active. Only send() changes:
 * EnMail_Mailer decides how the email leaves (PHP mail, SMTP or an add-on API) and logs it.
 * Loaded only after WordPress' PHPMailer classes.
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!class_exists('EnMail_PHPMailer_Base', false)) {
    if (class_exists('WP_PHPMailer')) {
        class_alias('WP_PHPMailer', 'EnMail_PHPMailer_Base');
    } else {
        class_alias('PHPMailer\PHPMailer\PHPMailer', 'EnMail_PHPMailer_Base');
    }
}

class EnMail_PHPMailer extends EnMail_PHPMailer_Base {

    public function send() {
        return EnMail_Mailer::deliver($this);
    }

    /**
     * The original PHPMailer send (PHP mail or SMTP, as configured).
     */
    public function native_send() {
        return parent::send();
    }
}
