<?php
/**
 * Send a test email.
 */

if (!defined('ABSPATH')) {
    exit;
}

$enmail_mailers = EnMail_Settings::mailers();
$enmail_current = $enmail_mailers[EnMail_Settings::mailer()]['label'];
?>
<div class="wrap ems">
    <?php EnMail_Admin::header(__('Send a test', 'enmail-smtp'), __('Check that your settings work before your visitors need them.', 'enmail-smtp'), 'bi-send-check'); ?>
    <div class="ems-body">
        <div class="ems-cols">
            <div class="ems-col">
                <section class="ems-card">
                    <div class="ems-card-head"><h2><i class="bi bi-envelope-check"></i> <?php esc_html_e('Test email', 'enmail-smtp'); ?></h2></div>
                    <div class="ems-card-body">
                        <form class="ems-test-form">
                            <div class="ems-field">
                                <label for="ems-test-to"><?php esc_html_e('Send to', 'enmail-smtp'); ?></label>
                                <input type="email" id="ems-test-to" value="<?php echo esc_attr(wp_get_current_user()->user_email); ?>" required>
                            </div>
                            <label class="ems-check">
                                <input type="checkbox" id="ems-test-html" value="1" checked>
                                <span><strong><?php esc_html_e('HTML email', 'enmail-smtp'); ?></strong><small><?php esc_html_e('Turn it off to send plain text.', 'enmail-smtp'); ?></small></span>
                            </label>
                            <p class="ems-muted">
                                <?php
                                /* translators: %s: mailer name */
                                echo esc_html(sprintf(__('It will be sent with: %s', 'enmail-smtp'), $enmail_current));
                                ?>
                                · <a href="<?php echo esc_url(EnMail_Admin::url()); ?>"><?php esc_html_e('change', 'enmail-smtp'); ?></a>
                            </p>
                            <button type="submit" class="ems-btn ems-btn-primary"><i class="bi bi-send"></i> <?php esc_html_e('Send test email', 'enmail-smtp'); ?></button>
                        </form>
                    </div>
                </section>
            </div>
            <div class="ems-col ems-col-side">
                <section class="ems-card ems-test-result" hidden>
                    <div class="ems-card-head"><h2><i class="bi bi-clipboard-pulse"></i> <?php esc_html_e('Result', 'enmail-smtp'); ?></h2></div>
                    <div class="ems-card-body">
                        <div class="ems-result-status"></div>
                        <ul class="ems-hints"></ul>
                        <details class="ems-transcript" hidden>
                            <summary><?php esc_html_e('Technical log (passwords hidden)', 'enmail-smtp'); ?></summary>
                            <pre></pre>
                        </details>
                    </div>
                </section>
                <section class="ems-card ems-tips">
                    <div class="ems-card-head"><h2><i class="bi bi-lightbulb"></i> <?php esc_html_e('Good to know', 'enmail-smtp'); ?></h2></div>
                    <div class="ems-card-body">
                        <ul>
                            <li><?php esc_html_e('Look in the spam folder too. If it lands there, set up SPF and DKIM for your domain with your email provider.', 'enmail-smtp'); ?></li>
                            <li><?php esc_html_e('Send the test to an address of another provider (for example Gmail) to be sure it really leaves your server.', 'enmail-smtp'); ?></li>
                            <li><?php esc_html_e('Every test is also saved in the email log.', 'enmail-smtp'); ?></li>
                        </ul>
                    </div>
                </section>
            </div>
        </div>
    </div>
    <?php EnMail_Admin::footer(); ?>
</div>
