<?php
/**
 * Help.
 */

if (!defined('ABSPATH')) {
    exit;
}
?>
<div class="wrap ems">
    <?php EnMail_Admin::header(__('Help', 'enmail-smtp'), __('Set up reliable email in a few minutes.', 'enmail-smtp'), 'bi-question-circle'); ?>
    <div class="ems-body">
        <section class="ems-card">
            <div class="ems-card-head"><h2><i class="bi bi-book"></i> <?php esc_html_e('Full documentation', 'enmail-smtp'); ?></h2></div>
            <div class="ems-card-body">
                <p><?php esc_html_e('Step-by-step guides for every feature, with examples, on our documentation site.', 'enmail-smtp'); ?></p>
                <a class="ems-btn ems-btn-primary" href="https://docs.xcodevs.com/enmail-smtp" target="_blank" rel="noopener noreferrer"><i class="bi bi-box-arrow-up-right"></i> <?php esc_html_e('Open the documentation', 'enmail-smtp'); ?></a>
            </div>
        </section>
        <div class="ems-cols">
            <div class="ems-col">
                <section class="ems-card">
                    <div class="ems-card-head"><h2><i class="bi bi-rocket-takeoff"></i> <?php esc_html_e('Getting started', 'enmail-smtp'); ?></h2></div>
                    <div class="ems-card-body">
                        <ol class="ems-steps">
                            <li><?php esc_html_e('In Settings choose "SMTP server" and click your provider: host, port and encryption are filled in.', 'enmail-smtp'); ?></li>
                            <li><?php esc_html_e('Enter the username and password (or SMTP key) of your email account or service.', 'enmail-smtp'); ?></li>
                            <li><?php esc_html_e('Set the From email to an address of that account, and turn on "Force this email".', 'enmail-smtp'); ?></li>
                            <li><?php esc_html_e('Save and open "Send a test". If it fails, the result explains what to change.', 'enmail-smtp'); ?></li>
                        </ol>
                    </div>
                </section>
                <section class="ems-card">
                    <div class="ems-card-head"><h2><i class="bi bi-shield-check"></i> <?php esc_html_e('Avoid the spam folder', 'enmail-smtp'); ?></h2></div>
                    <div class="ems-card-body">
                        <p><?php esc_html_e('Ask your email provider for the DNS records of your domain and add them where your domain is managed:', 'enmail-smtp'); ?></p>
                        <ul class="ems-list">
                            <li><strong>SPF</strong> — <?php esc_html_e('says which servers can send emails for your domain.', 'enmail-smtp'); ?></li>
                            <li><strong>DKIM</strong> — <?php esc_html_e('signs every email so it can\'t be faked.', 'enmail-smtp'); ?></li>
                            <li><strong>DMARC</strong> — <?php esc_html_e('tells receivers what to do with emails that fail the checks.', 'enmail-smtp'); ?></li>
                        </ul>
                    </div>
                </section>
            </div>
            <div class="ems-col ems-col-side">
                <section class="ems-card">
                    <div class="ems-card-head"><h2><i class="bi bi-chat-square-dots"></i> <?php esc_html_e('Questions', 'enmail-smtp'); ?></h2></div>
                    <div class="ems-card-body">
                        <dl class="ems-faq">
                            <dt><?php esc_html_e('Gmail says my password is wrong.', 'enmail-smtp'); ?></dt>
                            <dd><?php esc_html_e('Google needs an "App password": turn on 2-Step Verification, then create one in your Google account security page.', 'enmail-smtp'); ?></dd>
                            <dt><?php esc_html_e('The test times out.', 'enmail-smtp'); ?></dt>
                            <dd><?php esc_html_e('Your hosting probably blocks that port. Try 587 with TLS, 465 with SSL or 2525, or ask your hosting.', 'enmail-smtp'); ?></dd>
                            <dt><?php esc_html_e('Which plugin sends an email?', 'enmail-smtp'); ?></dt>
                            <dd><?php esc_html_e('The "Sent by" column of the email log shows the plugin or theme that called wp_mail().', 'enmail-smtp'); ?></dd>
                            <dt><?php esc_html_e('Can I keep the password out of the database?', 'enmail-smtp'); ?></dt>
                            <dd><?php esc_html_e('Yes: add define( \'ENMAIL_SMTP_PASS\', \'your-password\' ); to wp-config.php.', 'enmail-smtp'); ?></dd>
                            <dt><?php esc_html_e('Another SMTP plugin is installed.', 'enmail-smtp'); ?></dt>
                            <dd><?php esc_html_e('Keep only one active: both replace the same WordPress mailer.', 'enmail-smtp'); ?></dd>
                        </dl>
                    </div>
                </section>
            </div>
        </div>
    </div>
    <?php EnMail_Admin::footer(); ?>
</div>
