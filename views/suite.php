<?php
/**
 * Enwebs Suite Pro: what the add-on adds to EnMail SMTP and to every other Enwebs plugin.
 * Information only: no Pro feature is included in this plugin.
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('is_plugin_active')) {
    require_once ABSPATH . 'wp-admin/includes/plugin.php';
}
$enmail_suite_features = array();
foreach (EnMail_Admin::pro_screens() as $enmail_suite_s) {
    if (isset($enmail_suite_s['icon']) && $enmail_suite_s['icon'] !== 'bi-gem') {
        $enmail_suite_features[] = array($enmail_suite_s['icon'], $enmail_suite_s['menu'], $enmail_suite_s['title']);
    }
}
$enmail_suite_plugins = array(
    'admin' => array('EnAdmin UI Theme', 'enadmin-ui-theme', 'enadmin-ui-theme/enadmin-ui-theme.php', 'bi-palette', __('13 premium admin templates, menu editor, role profiles, dashboard builder and full white label', 'enmail-smtp')),
    'migrate' => array('EnMigrate Pro', 'enmigrate-pro', 'enmigrate-pro/enmigrate-pro.php', 'bi-cloud-arrow-up', __('Backups to Google Drive, Dropbox, OneDrive and S3, unlimited schedules, encryption and staging sites', 'enmail-smtp')),
    'login' => array('EnLogin Variants', 'enlogin-variants', 'enlogin-variants/enlogin-variants.php', 'bi-person-lock', __('10 more login designs, social login, two-step verification, login modals and login security', 'enmail-smtp')),
    'mail' => array('EnMail SMTP', 'enmail-smtp', 'enmail-smtp/enmail-smtp.php', 'bi-envelope-at', __('12 email APIs, a backup connection, resend and CSV export from the log, and failure alerts', 'enmail-smtp')),
    'speed' => array('EnSpeed', 'enspeed', 'enspeed/enspeed.php', 'bi-lightning-charge', __('Delay JavaScript, AVIF images, local Google Fonts, video facades, CDN and Cloudflare', 'enmail-smtp')),
    'cookies' => array('EnCookies', 'encookies', 'encookies/encookies.php', 'bi-cookie', __('Cookie scanner, rules by country, consent statistics and more banner designs', 'enmail-smtp')),
    'shield' => array('EnShield', 'enshield', 'enshield/enshield.php', 'bi-shield-check', __('Early firewall, country blocking, IP reputation, file monitoring and instant alerts', 'enmail-smtp')),
    'marketing' => array('EnMarketing Sending', 'enmarketing-sending', 'enmarketing/enmarketing.php', 'bi-megaphone', __('SMS and WhatsApp campaigns with 14 providers, replies inbox and campaigns through email APIs', 'enmail-smtp')),
    'forms' => array('EnForms', 'enforms', 'enforms/enforms.php', 'bi-ui-checks-grid', __('Conditional logic, multi-step forms, file and signature fields, webhooks, Mailchimp and Brevo', 'enmail-smtp')),
    'seo' => array('EnSEO', 'enseo', 'enseo/enseo.php', 'bi-search', __('Rich results schema, local business, redirects with a 404 log, content analysis and Search Console', 'enmail-smtp')),
    'booking' => array('EnBooking', 'enbooking', 'enbooking/enbooking.php', 'bi-calendar-check', __('13 more payment gateways, deposits, coupons, SMS reminders, staff and calendar sync', 'enmail-smtp')),
    'popups' => array('EnPopups', 'enpopups', 'enpopups/enpopups.php', 'bi-window-stack', __('10 designs, countdown timers, a spin-to-win wheel, A/B tests and advanced targeting', 'enmail-smtp')),
    'stats' => array('EnStats', 'enstats', 'enstats/enstats.php', 'bi-graph-up', __('Goals and funnels, WooCommerce revenue, campaign results and email reports', 'enmail-smtp')),
    'documents' => array('EnDocuments', 'endocuments', 'endocuments/endocuments.php', 'bi-file-earmark-text', __('Several signers in order, reminders, SMS code and fingerprint checks, payment on signing and recurring invoices', 'enmail-smtp')),
);
$enmail_suite_url = 'https://dev.xcodevs.com/products/enwebs-pro';
?>
<div class="ems-suite">
    <?php if (true) : ?>
        <section class="ems-suite-hero">
            <div class="ems-suite-hero-text">
                <span class="ems-suite-badge"><i class="bi bi-gem" aria-hidden="true"></i> Enwebs Suite Pro</span>
                <h2><?php esc_html_e('One license, every Pro feature', 'enmail-smtp'); ?></h2>
                <p><?php
                /* translators: 1: name of this plugin, 2: number of plugins */
                echo esc_html(sprintf(__('Enwebs Suite Pro unlocks the Pro features of %1$s and of every other Enwebs plugin you install: %2$d plugins, one license.', 'enmail-smtp'), 'EnMail SMTP', count($enmail_suite_plugins)));
                ?></p>
                <a class="ems-suite-buy" href="<?php echo esc_url($enmail_suite_url); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e('Get Enwebs Suite Pro', 'enmail-smtp'); ?> <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                <p class="ems-suite-note"><?php esc_html_e('Install it next to your Enwebs plugins and activate your license key. Your settings are kept. Includes automatic updates and priority support.', 'enmail-smtp'); ?> <a href="<?php echo esc_url(admin_url('plugin-install.php?tab=upload')); ?>"><?php esc_html_e('Already bought it? Upload the plugin', 'enmail-smtp'); ?></a></p>
            </div>
            <div class="ems-suite-mosaic" aria-hidden="true">
                <?php foreach ($enmail_suite_plugins as $enmail_suite_p) : ?>
                    <span><i class="bi <?php echo esc_attr($enmail_suite_p[3]); ?>"></i></span>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($enmail_suite_features) : ?>
        <h2 class="ems-suite-title"><?php
        /* translators: %s: name of this plugin */
        echo esc_html(sprintf(__('What Pro adds to %s', 'enmail-smtp'), 'EnMail SMTP'));
        ?></h2>
        <div class="ems-suite-features">
            <?php foreach ($enmail_suite_features as $enmail_suite_f) : ?>
                <section class="ems-suite-card">
                    <span class="ems-suite-icon"><i class="bi <?php echo esc_attr($enmail_suite_f[0]); ?>" aria-hidden="true"></i></span>
                    <h3><?php echo esc_html($enmail_suite_f[1]); ?></h3>
                    <p><?php echo esc_html($enmail_suite_f[2]); ?></p>
                </section>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <h2 class="ems-suite-title"><?php esc_html_e('Every Enwebs plugin, one license', 'enmail-smtp'); ?></h2>
    <p class="ems-suite-lead"><?php esc_html_e('The free plugins are complete on their own. With Enwebs Suite Pro each one you install gets its Pro features, marked with a gold crown in its menu.', 'enmail-smtp'); ?></p>
    <div class="ems-suite-plugins">
        <?php foreach ($enmail_suite_plugins as $enmail_suite_key => $enmail_suite_p) : ?>
            <?php
            $enmail_suite_this = $enmail_suite_key === 'mail';
            $enmail_suite_on = $enmail_suite_this || is_plugin_active($enmail_suite_p[2]);
            ?>
            <section class="ems-suite-plugin<?php echo $enmail_suite_this ? ' is-this' : ''; ?>">
                <div class="ems-suite-plugin-head">
                    <span class="ems-suite-icon"><i class="bi <?php echo esc_attr($enmail_suite_p[3]); ?>" aria-hidden="true"></i></span>
                    <h3><?php echo esc_html($enmail_suite_p[0]); ?></h3>
                </div>
                <p><?php echo esc_html($enmail_suite_p[4]); ?></p>
                <div class="ems-suite-plugin-foot">
                    <?php if ($enmail_suite_this) : ?>
                        <span class="ems-suite-tag is-this"><i class="bi bi-star-fill" aria-hidden="true"></i> <?php esc_html_e('This plugin', 'enmail-smtp'); ?></span>
                    <?php elseif ($enmail_suite_on) : ?>
                        <span class="ems-suite-tag is-on"><i class="bi bi-check-circle-fill" aria-hidden="true"></i> <?php esc_html_e('Installed', 'enmail-smtp'); ?></span>
                    <?php else : ?>
                        <a class="ems-suite-get" href="<?php echo esc_url('https://enwebs.net/free-tools/' . $enmail_suite_p[1]); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e('Get the free plugin', 'enmail-smtp'); ?> <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i></a>
                    <?php endif; ?>
                </div>
            </section>
        <?php endforeach; ?>
    </div>

    <section class="ems-suite-strip">
        <div>
            <strong><?php esc_html_e('One price for all of them', 'enmail-smtp'); ?></strong>
            <span><?php esc_html_e('Plans for 1 site, 3 sites or unlimited sites, with updates and support.', 'enmail-smtp'); ?></span>
        </div>
        <a class="ems-suite-buy" href="<?php echo esc_url($enmail_suite_url); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e('See plans', 'enmail-smtp'); ?> <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
    </section>
</div>
