<?php
/**
 * Ready-made SMTP settings for common providers.
 */

if (!defined('ABSPATH')) {
    exit;
}

class EnMail_Presets {

    public static function all() {
        $presets = array(
            'gmail' => array('label' => 'Gmail / Google Workspace', 'host' => 'smtp.gmail.com', 'port' => 587, 'enc' => 'tls', 'color' => '#ea4335',
                'help' => __('Turn on 2-Step Verification in your Google account and create an "App password". Use your full Gmail address as username and the 16-letter app password.', 'enmail-smtp')),
            'office365' => array('label' => 'Microsoft 365 / Exchange', 'host' => 'smtp.office365.com', 'port' => 587, 'enc' => 'tls', 'color' => '#0078d4',
                'help' => __('SMTP AUTH must be enabled for the mailbox in the Microsoft 365 admin center. Username: the full email address.', 'enmail-smtp')),
            'outlook' => array('label' => 'Outlook.com / Hotmail', 'host' => 'smtp-mail.outlook.com', 'port' => 587, 'enc' => 'tls', 'color' => '#0a66c2',
                'help' => __('Use your full address and an app password. Microsoft is phasing out password sign-in for personal accounts; if it is refused, use a transactional email service instead.', 'enmail-smtp')),
            'yahoo' => array('label' => 'Yahoo Mail', 'host' => 'smtp.mail.yahoo.com', 'port' => 465, 'enc' => 'ssl', 'color' => '#6001d2',
                'help' => __('Create an app password in your Yahoo account security settings.', 'enmail-smtp')),
            'icloud' => array('label' => 'iCloud Mail', 'host' => 'smtp.mail.me.com', 'port' => 587, 'enc' => 'tls', 'color' => '#3693f3',
                'help' => __('Create an app-specific password at appleid.apple.com. Username: your iCloud address.', 'enmail-smtp')),
            'zoho' => array('label' => 'Zoho Mail', 'host' => 'smtp.zoho.com', 'port' => 465, 'enc' => 'ssl', 'color' => '#e42527',
                'help' => __('Accounts in the EU data center use smtp.zoho.eu. Create an app password if two-factor authentication is on.', 'enmail-smtp')),
            'brevo' => array('label' => 'Brevo (Sendinblue)', 'host' => 'smtp-relay.brevo.com', 'port' => 587, 'enc' => 'tls', 'color' => '#0b996e',
                'help' => __('In Brevo › SMTP & API › SMTP, copy your SMTP login and create an SMTP key (it is the password).', 'enmail-smtp')),
            'sendgrid' => array('label' => 'SendGrid', 'host' => 'smtp.sendgrid.net', 'port' => 587, 'enc' => 'tls', 'user' => 'apikey', 'color' => '#1a82e2',
                'help' => __('Username is literally "apikey". The password is an API key with "Mail Send" permission.', 'enmail-smtp')),
            'mailgun' => array('label' => 'Mailgun', 'host' => 'smtp.mailgun.org', 'port' => 587, 'enc' => 'tls', 'color' => '#f06b66',
                'help' => __('Use the SMTP credentials of your sending domain. EU domains use smtp.eu.mailgun.org.', 'enmail-smtp')),
            // phpcs:ignore PluginCheck.CodeAnalysis.Offloading.OffloadedContent -- an SMTP server name, nothing is loaded from it.
            'ses' => array('label' => 'Amazon SES', 'host' => 'email-smtp.us-east-1.amazonaws.com', 'port' => 587, 'enc' => 'tls', 'color' => '#ff9900',
                'help' => __('Change the region in the host to yours. Create SMTP credentials in the SES console (they are not your AWS access keys).', 'enmail-smtp')),
            'postmark' => array('label' => 'Postmark', 'host' => 'smtp.postmarkapp.com', 'port' => 587, 'enc' => 'tls', 'color' => '#ffde00',
                'help' => __('Use your Server API token as both username and password.', 'enmail-smtp')),
            'sparkpost' => array('label' => 'SparkPost', 'host' => 'smtp.sparkpostmail.com', 'port' => 587, 'enc' => 'tls', 'user' => 'SMTP_Injection', 'color' => '#fa6423',
                'help' => __('Username is "SMTP_Injection" and the password an API key with "Send via SMTP" permission. EU accounts use smtp.eu.sparkpostmail.com.', 'enmail-smtp')),
            'mailjet' => array('label' => 'Mailjet', 'host' => 'in-v3.mailjet.com', 'port' => 587, 'enc' => 'tls', 'color' => '#9585f4',
                'help' => __('Username: your API key. Password: your secret key.', 'enmail-smtp')),
            'resend' => array('label' => 'Resend', 'host' => 'smtp.resend.com', 'port' => 465, 'enc' => 'ssl', 'user' => 'resend', 'color' => '#111111',
                'help' => __('Username is "resend" and the password an API key.', 'enmail-smtp')),
            'smtp2go' => array('label' => 'SMTP2GO', 'host' => 'mail.smtp2go.com', 'port' => 2525, 'enc' => 'tls', 'color' => '#2d9cdb',
                'help' => __('Create an SMTP user in SMTP2GO. Port 2525 works when 587 is blocked by your hosting.', 'enmail-smtp')),
            'elastic' => array('label' => 'Elastic Email', 'host' => 'smtp.elasticemail.com', 'port' => 2525, 'enc' => 'tls', 'color' => '#2e3192',
                'help' => __('Create SMTP credentials in Settings › SMTP of your Elastic Email account.', 'enmail-smtp')),
            'hostinger' => array('label' => 'Hostinger', 'host' => 'smtp.hostinger.com', 'port' => 465, 'enc' => 'ssl', 'color' => '#673de6',
                'help' => __('Use the full email address created in hPanel and its password.', 'enmail-smtp')),
            'godaddy' => array('label' => 'GoDaddy', 'host' => 'smtpout.secureserver.net', 'port' => 465, 'enc' => 'ssl', 'color' => '#1bdbdb',
                'help' => __('For Microsoft 365 mailboxes bought at GoDaddy, choose Microsoft 365 instead.', 'enmail-smtp')),
            'ionos' => array('label' => 'IONOS', 'host' => 'smtp.ionos.com', 'port' => 587, 'enc' => 'tls', 'color' => '#003d8f',
                'help' => __('Use the full email address and its password. Some countries use smtp.ionos.es, .de or .co.uk.', 'enmail-smtp')),
            'cpanel' => array('label' => __('My hosting (cPanel, Plesk…)', 'enmail-smtp'), 'host' => 'mail.example.com', 'port' => 465, 'enc' => 'ssl', 'color' => '#ff6c2c',
                'help' => __('Replace example.com with your domain, or use the server name your hosting shows in its email settings.', 'enmail-smtp')),
            'other' => array('label' => __('Other SMTP server', 'enmail-smtp'), 'host' => '', 'port' => 587, 'enc' => 'tls', 'color' => '#64748b',
                'help' => __('Enter the details your email provider gives you.', 'enmail-smtp')),
        );
        /**
         * Filters the SMTP presets.
         *
         * @param array $presets Key => settings.
         */
        return (array) apply_filters('enmail_presets', $presets);
    }

    /**
     * Two letters shown as a small logo.
     */
    public static function initials($label) {
        $words = preg_split('/[\s\/(]+/', trim($label));
        $out = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : substr($words[0], 1, 1)));
        return $out;
    }
}
