<?php
/**
 * Plugin Name:       EnMail SMTP
 * Plugin URI:        https://enwebs.net/free-tools/enmail-smtp
 * Description:       Make WordPress emails arrive: send them through any SMTP server (Gmail, Outlook, Brevo, SendGrid, Mailgun, Amazon SES and more) with one-click presets, a test tool with diagnosis and an email log.
 * Version:           1.0.6
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            Enwebs Estudios
 * Author URI:        https://enwebs.net
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       enmail-smtp
 * Domain Path:       /languages
 */

if (!defined('ABSPATH')) {
    exit;
}

define('ENMAIL_VERSION', '1.0.6');
define('ENMAIL_FILE', __FILE__);
define('ENMAIL_DIR', plugin_dir_path(__FILE__));
require_once ENMAIL_DIR . 'includes/class-enmail-kses.php';
define('ENMAIL_URL', plugin_dir_url(__FILE__));

/**
 * Asset version: plugin version plus the file's modification time.
 */
function enmail_asset_ver($relative) {
    $file = ENMAIL_DIR . $relative;
    return ENMAIL_VERSION . (file_exists($file) ? '.' . filemtime($file) : '');
}

foreach (array('crypto', 'settings', 'presets', 'log', 'mailer', 'admin') as $enmail_part) {
    require_once ENMAIL_DIR . 'includes/class-enmail-' . $enmail_part . '.php';
}
unset($enmail_part);

add_action('plugins_loaded', function () {
    EnMail_Mailer::init();
    EnMail_Log::init();
    if (is_admin()) {
        EnMail_Admin::init();
    }
    /**
     * Fires when EnMail SMTP is loaded (add-ons hook in here).
     */
    do_action('enmail_loaded');
}, 5);

register_activation_hook(__FILE__, array('EnMail_Log', 'install'));
register_deactivation_hook(__FILE__, function () {
    wp_clear_scheduled_hook('enmail_log_cleanup');
});
