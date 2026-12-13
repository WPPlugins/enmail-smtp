<?php
/**
 * Admin: Settings, Send a test, Email log, Help; dashboard widget and notices.
 */

if (!defined('ABSPATH')) {
    exit;
}

class EnMail_Admin {

    const SLUG = 'enmail';
    const PRO_URL = 'https://dev.xcodevs.com/products/enwebs-pro';

    public static function init() {
        add_action('admin_menu', array(__CLASS__, 'menu'));
        add_action('admin_enqueue_scripts', array(__CLASS__, 'enqueue'));
        add_action('admin_post_enmail_save', array(__CLASS__, 'handle_save'));
        add_action('admin_post_enmail_log_clear', array(__CLASS__, 'handle_log_clear'));
        add_action('admin_post_enmail_log_delete', array(__CLASS__, 'handle_log_delete'));
        add_action('wp_ajax_enmail_test', array(__CLASS__, 'ajax_test'));
        add_action('wp_dashboard_setup', array(__CLASS__, 'dashboard_widget'));
        add_action('admin_notices', array(__CLASS__, 'conflict_notice'));
        add_filter('plugin_action_links_' . plugin_basename(ENMAIL_FILE), array(__CLASS__, 'action_links'));
    }

    public static function url($page = self::SLUG, $args = array()) {
        return add_query_arg($args, admin_url('admin.php?page=' . $page));
    }

    public static function crown() {
        return ' <svg viewBox="0 0 24 24" width="12" height="12" aria-hidden="true" style="vertical-align:-1px;color:#f5b301"><path fill="currentColor" d="M2.5 7.5l5 4.2L12 4l4.5 7.7 5-4.2-2 11H4.5z M4.6 20h14.8v1.8H4.6z"/></svg>';
    }

    /**
     * Screens of the Enwebs Suite Pro add-on, shown as a preview while it is not installed.
     */
    public static function pro_screens() {
        if (defined('ENWEBS_PRO_VERSION')) {
            return array();
        }
        return array(
            'enmail-providers' => array(
                'menu' => __('Email APIs', 'enmail-smtp'),
                'icon' => 'bi-lightning-charge',
                'title' => __('Send through the API of your email service', 'enmail-smtp'),
                'points' => array(
                    __('Brevo, SendGrid, Mailgun, Amazon SES, Postmark, Resend and more', 'enmail-smtp'),
                    __('Faster and more reliable than SMTP, works where ports are blocked', 'enmail-smtp'),
                    __('Backup connection: if one fails, the other one sends', 'enmail-smtp'),
                ),
                'tiles' => array('Brevo', 'SendGrid', 'Mailgun', 'Amazon SES', 'Postmark', 'Resend'),
            ),
            'enmail-alerts' => array(
                'menu' => __('Alerts & reports', 'enmail-smtp'),
                'icon' => 'bi-bell',
                'title' => __('Know when an email fails', 'enmail-smtp'),
                'points' => array(
                    __('Instant alerts by email, Slack, Discord or Telegram', 'enmail-smtp'),
                    __('Resend any email from the log and export the log to CSV', 'enmail-smtp'),
                    __('Weekly delivery report', 'enmail-smtp'),
                ),
                'tiles' => array(__('Slack', 'enmail-smtp'), __('Discord', 'enmail-smtp'), __('Telegram', 'enmail-smtp'), __('Weekly report', 'enmail-smtp')),
            ),
            'enmail-enwebs-pro' => array(
                'menu' => 'Enwebs Suite Pro',
                'icon' => 'bi-gem',
                'title' => __('One license, every Pro feature', 'enmail-smtp'),
                'points' => array(
                    __('EnMail SMTP: email APIs, backup connection, alerts, resend and CSV export', 'enmail-smtp'),
                    __('EnMigrate, EnLogin and EnAdmin UI Pro features', 'enmail-smtp'),
                    __('Automatic updates and priority support', 'enmail-smtp'),
                ),
                'tiles' => array('EnMail SMTP', 'EnMigrate Pro', 'EnLogin Variants', 'EnAdmin UI Theme'),
            ),
        );
    }

    public static function menu() {
        add_menu_page(__('EnMail SMTP', 'enmail-smtp'), __('EnMail SMTP', 'enmail-smtp'), 'manage_options', self::SLUG, array(__CLASS__, 'render_settings'), 'dashicons-email-alt');
        add_submenu_page(self::SLUG, __('Settings', 'enmail-smtp'), __('Settings', 'enmail-smtp'), 'manage_options', self::SLUG, array(__CLASS__, 'render_settings'));
        add_submenu_page(self::SLUG, __('Send a test', 'enmail-smtp'), __('Send a test', 'enmail-smtp'), 'manage_options', 'enmail-test', array(__CLASS__, 'render_test'));
        add_submenu_page(self::SLUG, __('Email log', 'enmail-smtp'), __('Email log', 'enmail-smtp'), 'manage_options', 'enmail-log', array(__CLASS__, 'render_log'));
        foreach (self::pro_screens() as $slug => $screen) {
            add_submenu_page(self::SLUG, $screen['title'], $screen['menu'] . self::crown(), 'manage_options', $slug, array(__CLASS__, 'render_teaser'));
        }
        add_submenu_page(self::SLUG, __('Help', 'enmail-smtp'), __('Help', 'enmail-smtp'), 'manage_options', 'enmail-help', array(__CLASS__, 'render_help'));
    }

    public static function action_links($links) {
        array_unshift($links, '<a href="' . esc_url(self::url()) . '">' . esc_html__('Settings', 'enmail-smtp') . '</a>');
        $links[] = '<a href="https://docs.xcodevs.com/enmail-smtp" target="_blank" rel="noopener noreferrer">' . esc_html__('Docs', 'enmail-smtp') . '</a>';
        return $links;
    }

    public static function enqueue($hook) {
        if (strpos((string) $hook, 'enmail') === false) {
            return;
        }
        wp_enqueue_style('enmail-icons', ENMAIL_URL . 'assets/vendor/bootstrap-icons/bootstrap-icons.min.css', array(), '1.11.3');
        wp_enqueue_style('enmail-admin', ENMAIL_URL . 'assets/css/admin.css', array('enmail-icons'), enmail_asset_ver('assets/css/admin.css'));
        wp_enqueue_script('enmail-admin', ENMAIL_URL . 'assets/js/admin.js', array('jquery'), enmail_asset_ver('assets/js/admin.js'), true);
        wp_localize_script('enmail-admin', 'enmail_admin_vars', array(
            'ajaxurl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('enmail_test'),
            'presets' => EnMail_Presets::all(),
            'i18n' => array(
                'sending' => __('Sending…', 'enmail-smtp'),
                'sent' => __('Sent! Check the inbox (and the spam folder) of', 'enmail-smtp'),
                'failed' => __('The email could not be sent.', 'enmail-smtp'),
                'error' => __('Something went wrong. Please try again.', 'enmail-smtp'),
                'confirmClear' => __('Delete every entry of the email log?', 'enmail-smtp'),
                'confirmDelete' => __('Delete this entry?', 'enmail-smtp'),
                'show' => __('Show', 'enmail-smtp'),
                'hide' => __('Hide', 'enmail-smtp'),
            ),
        ));
    }

    /* ------------------------------------------------------------------ Shared parts */

    public static function header($title, $text, $icon, $pro = false) {
        ?>
        <div class="ems-hero">
            <div class="ems-hero-inner">
                <h1><i class="bi <?php echo esc_attr($icon); ?>"></i> <?php echo esc_html($title); ?><?php if ($pro) : ?> <span class="ems-pro-pill">Pro</span><?php endif; ?></h1>
                <p><?php echo esc_html($text); ?></p>
                <?php self::nav(); ?>
            </div>
        </div>
        <?php
    }

    /**
     * Tabs inside the header with every screen of the plugin's menu (also the Pro ones).
     */
    public static function nav() {
        global $submenu;
        if (empty($submenu['enmail'])) {
            return;
        }
        $icons = array('enmail' => 'bi-gear', 'enmail-test' => 'bi-send', 'enmail-log' => 'bi-journal-text', 'enmail-providers' => 'bi-cloud-arrow-up', 'enmail-alerts' => 'bi-bell', 'enmail-enwebs-pro' => 'bi-gem', 'enmail-help' => 'bi-life-preserver');
        $current = isset($_GET['page']) ? sanitize_key(wp_unslash($_GET['page'])) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- menu highlight only.
        echo '<nav class="ems-tabs" aria-label="' . esc_attr__('EnMail SMTP sections', 'enmail-smtp') . '">';
        foreach ($submenu['enmail'] as $item) {
            if (!current_user_can($item[1])) {
                continue;
            }
            $raw = (string) $item[0];
            $count = preg_match('#awaiting-mod[^>]*>\s*(\d+)#', $raw, $m) ? (int) $m[1] : 0;
            $label = trim(wp_strip_all_tags(preg_replace('#<span class="(awaiting-mod|update-plugins)[^"]*">.*?</span>#s', '', $raw)));
            $crown = strpos($raw, '<svg') !== false;
            $active = $item[2] === $current;
            echo '<a href="' . esc_url(admin_url('admin.php?page=' . $item[2])) . '"' . ($active ? ' class="is-active" aria-current="page"' : '') . '>'
                . '<i class="bi ' . esc_attr(isset($icons[$item[2]]) ? $icons[$item[2]] : 'bi-dot') . '"></i> ' . esc_html($label)
                . ($count ? ' <span class="ems-tab-count">' . (int) $count . '</span>' : '')
                . ($crown ? wp_kses(self::crown(), EnMail_Kses::svg()) : '')
                . '</a>';
        }
        echo '</nav>';
    }

    public static function footer() {
        ?>
        <footer class="ems-footer">
            <p>&copy; <?php echo esc_html(gmdate('Y')); ?> <strong>EnMail SMTP</strong> | Enwebs Estudios v<?php echo esc_html(ENMAIL_VERSION); ?></p>
            <p>
                <a href="<?php echo esc_url(self::url('enmail-help')); ?>"><?php esc_html_e('Help', 'enmail-smtp'); ?></a>
                <span>|</span>
                <a href="https://enwebs.net/free-tools/enmail-smtp" target="_blank" rel="noopener noreferrer"><?php esc_html_e('Plugin website', 'enmail-smtp'); ?></a>
            </p>
        </footer>
        <?php
    }

    private static function notice() {
        $key = 'enmail_notice_' . get_current_user_id();
        $notice = get_transient($key);
        if ($notice) {
            delete_transient($key);
            printf('<div class="ems-alert ems-alert-%1$s"><i class="bi %2$s"></i> %3$s</div>', esc_attr($notice[0]), $notice[0] === 'success' ? 'bi-check-circle' : 'bi-exclamation-triangle', esc_html($notice[1]));
        }
    }

    private static function back($page, $type, $message, $args = array()) {
        set_transient('enmail_notice_' . get_current_user_id(), array($type, $message), 60);
        wp_safe_redirect(self::url($page, $args));
        exit;
    }

    private static function guard($action) {
        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('You are not allowed to do this.', 'enmail-smtp'), 403);
        }
        check_admin_referer($action);
    }

    /* ------------------------------------------------------------------ Pages */

    public static function render_settings() {
        include ENMAIL_DIR . 'views/settings.php';
    }

    public static function render_test() {
        include ENMAIL_DIR . 'views/test.php';
    }

    public static function render_log() {
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only screen switch.
        $id = isset($_GET['view']) ? absint($_GET['view']) : 0;
        if ($id) {
            $enmail_row = EnMail_Log::get($id);
            include ENMAIL_DIR . 'views/log-entry.php';
            return;
        }
        include ENMAIL_DIR . 'views/log.php';
    }

    public static function render_help() {
        include ENMAIL_DIR . 'views/help.php';
    }

    public static function render_teaser() {
        $screens = self::pro_screens();
        $page = isset($_GET['page']) ? sanitize_key(wp_unslash($_GET['page'])) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- menu routing.
        $enmail_screen = isset($screens[$page]) ? $screens[$page] : reset($screens);
        include ENMAIL_DIR . 'views/pro.php';
    }

    /* ------------------------------------------------------------------ Actions */

    public static function handle_save() {
        self::guard('enmail_save');
        // phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce checked in guard().
        $input = isset($_POST['enmail']) && is_array($_POST['enmail']) ? map_deep(wp_unslash($_POST['enmail']), 'sanitize_text_field') : array();
        // The password is sent base64-encoded by the settings screen, so sanitizing cannot change it.
        if (isset($input['smtp_pass']) && strpos($input['smtp_pass'], 'b64:') === 0) {
            $decoded = base64_decode(substr($input['smtp_pass'], 4), true); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_decode -- the password field is sent base64-encoded.
            $input['smtp_pass'] = $decoded === false ? '' : $decoded;
        }
        EnMail_Settings::save((array) $input);
        self::back(self::SLUG, 'success', __('Settings saved. Send a test email to check them.', 'enmail-smtp'));
    }

    public static function handle_log_clear() {
        self::guard('enmail_log_clear');
        EnMail_Log::clear();
        self::back('enmail-log', 'success', __('The email log is empty.', 'enmail-smtp'));
    }

    public static function handle_log_delete() {
        self::guard('enmail_log_delete');
        EnMail_Log::delete(isset($_POST['id']) ? absint($_POST['id']) : 0); // phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce checked in guard().
        self::back('enmail-log', 'success', __('Entry deleted.', 'enmail-smtp'));
    }

    public static function ajax_test() {
        check_ajax_referer('enmail_test', 'nonce');
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => __('You are not allowed to do this.', 'enmail-smtp')), 403);
        }
        $to = isset($_POST['to']) ? sanitize_email(wp_unslash($_POST['to'])) : '';
        if (!is_email($to)) {
            wp_send_json_error(array('message' => __('Enter a valid email address.', 'enmail-smtp')));
        }
        $result = EnMail_Mailer::test($to, !empty($_POST['html']));
        wp_send_json_success($result);
    }

    /* ------------------------------------------------------------------ Dashboard and notices */

    public static function dashboard_widget() {
        if (current_user_can('manage_options') && EnMail_Settings::get('log')) {
            wp_add_dashboard_widget('enmail_widget', __('Email delivery (7 days)', 'enmail-smtp'), array(__CLASS__, 'render_widget'));
        }
    }

    public static function render_widget() {
        $stats = EnMail_Log::stats(7);
        $total = $stats['sent'] + $stats['failed'];
        $rate = $total ? round($stats['sent'] * 100 / $total) : 100;
        ?>
        <div style="display:flex;gap:12px;text-align:center">
            <div style="flex:1;padding:12px;border-radius:10px;background:#ecfdf5"><strong style="display:block;font-size:24px;color:#047857"><?php echo esc_html($stats['sent']); ?></strong><?php esc_html_e('Sent', 'enmail-smtp'); ?></div>
            <div style="flex:1;padding:12px;border-radius:10px;background:<?php echo $stats['failed'] ? '#fef2f2' : '#f8fafc'; ?>"><strong style="display:block;font-size:24px;color:<?php echo $stats['failed'] ? '#b91c1c' : '#64748b'; ?>"><?php echo esc_html($stats['failed']); ?></strong><?php esc_html_e('Failed', 'enmail-smtp'); ?></div>
            <div style="flex:1;padding:12px;border-radius:10px;background:#eef2ff"><strong style="display:block;font-size:24px;color:#4338ca"><?php echo esc_html($rate); ?>%</strong><?php esc_html_e('Delivered', 'enmail-smtp'); ?></div>
        </div>
        <p style="margin:12px 0 0"><a href="<?php echo esc_url(self::url('enmail-log')); ?>"><?php esc_html_e('Open the email log', 'enmail-smtp'); ?></a> · <a href="<?php echo esc_url(self::url('enmail-test')); ?>"><?php esc_html_e('Send a test', 'enmail-smtp'); ?></a></p>
        <?php
    }

    /**
     * Two SMTP plugins replace the same mailer: say so.
     */
    public static function conflict_notice() {
        if (!current_user_can('manage_options')) {
            return;
        }
        $screen = function_exists('get_current_screen') ? get_current_screen() : null;
        if (!$screen || (strpos($screen->id, 'enmail') === false && $screen->id !== 'plugins')) {
            return;
        }
        if (!function_exists('is_plugin_active')) {
            require_once ABSPATH . 'wp-admin/includes/plugin.php';
        }
        $others = array(
            'wp-mail-smtp/wp_mail_smtp.php' => 'WP Mail SMTP',
            'wp-mail-smtp-pro/wp_mail_smtp.php' => 'WP Mail SMTP Pro',
            'post-smtp/postman-smtp.php' => 'Post SMTP',
            'fluent-smtp/fluent-smtp.php' => 'FluentSMTP',
            'easy-wp-smtp/easy-wp-smtp.php' => 'Easy WP SMTP',
            'wp-smtp/wp-smtp.php' => 'WP SMTP',
            'gmail-smtp/main.php' => 'Gmail SMTP',
        );
        $found = array();
        foreach ($others as $file => $name) {
            if (is_plugin_active($file)) {
                $found[] = $name;
            }
        }
        if ($found) {
            printf(
                '<div class="notice notice-warning"><p><strong>EnMail SMTP:</strong> %s</p></div>',
                /* translators: %s: plugin names */
                esc_html(sprintf(__('%s is also active. Two SMTP plugins replace the same mailer, so emails may use the wrong settings. Keep only one active.', 'enmail-smtp'), implode(', ', $found)))
            );
        }
    }
}
