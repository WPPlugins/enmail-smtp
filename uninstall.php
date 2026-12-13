<?php
/**
 * Uninstall EnMail SMTP: remove its settings and the email log.
 */

if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

delete_option('enmail_settings');
delete_option('enmail_db');
wp_clear_scheduled_hook('enmail_log_cleanup');

global $wpdb;
// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.DirectDatabaseQuery.SchemaChange -- removing the plugin's own table.
$wpdb->query($wpdb->prepare('DROP TABLE IF EXISTS %i', $wpdb->prefix . 'enmail_log'));
