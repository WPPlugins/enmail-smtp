<?php
/**
 * A screen of the Enwebs Suite Pro add-on, shown while it is not installed.
 * No Pro feature is included in this plugin. Expects $enmail_screen.
 */

if (!defined('ABSPATH')) {
    exit;
}
?>
<div class="wrap ems">
    <?php EnMail_Admin::header($enmail_screen['menu'], $enmail_screen['title'], $enmail_screen['icon'], true); ?>
<?php if (isset($enmail_screen['icon']) && $enmail_screen['icon'] === 'bi-gem') : ?>
    <?php include __DIR__ . '/suite.php'; ?>
<?php else : ?>
    <div class="ems-body">
        <div class="ems-teaser">
            <div class="ems-teaser-preview" aria-hidden="true">
                <?php foreach ($enmail_screen['tiles'] as $enmail_tile) : ?>
                    <div class="ems-card ems-teaser-tile"><span></span><strong><?php echo esc_html($enmail_tile); ?></strong><i></i><i></i><b></b></div>
                <?php endforeach; ?>
            </div>
            <div class="ems-teaser-card">
                <span class="ems-teaser-crown" aria-hidden="true"><svg viewBox="0 0 24 24"><path fill="currentColor" d="M2.5 7.5l5 4.2L12 4l4.5 7.7 5-4.2-2 11H4.5z M4.6 20h14.8v1.8H4.6z"/></svg></span>
                <span class="ems-teaser-kicker"><?php esc_html_e('Enwebs Suite Pro add-on', 'enmail-smtp'); ?></span>
                <h2><?php echo esc_html($enmail_screen['title']); ?></h2>
                <ul>
                    <?php foreach ($enmail_screen['points'] as $enmail_point) : ?>
                        <li><?php echo esc_html($enmail_point); ?></li>
                    <?php endforeach; ?>
                </ul>
                <a class="ems-teaser-buy" href="<?php echo esc_url(EnMail_Admin::PRO_URL); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e('Get Enwebs Suite Pro', 'enmail-smtp'); ?></a>
                <p class="ems-teaser-note">
                    <?php esc_html_e('Enwebs Suite Pro is a separate plugin. Already bought it? Download it from your account and upload it in Plugins › Add New.', 'enmail-smtp'); ?>
                    <a href="<?php echo esc_url(admin_url('plugin-install.php?tab=upload')); ?>"><?php esc_html_e('Upload plugin', 'enmail-smtp'); ?></a>
                </p>
            </div>
        </div>
    </div>
    <?php EnMail_Admin::footer(); ?>
</div>
<?php endif; ?>
