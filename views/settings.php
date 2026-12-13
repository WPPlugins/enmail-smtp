<?php
/**
 * Settings screen.
 */

if (!defined('ABSPATH')) {
    exit;
}

$enmail_s = EnMail_Settings::all();
$enmail_mailer = EnMail_Settings::mailer();
$enmail_presets = EnMail_Presets::all();
$enmail_has_pass = EnMail_Settings::smtp_password() !== '';
$enmail_const_pass = defined('ENMAIL_SMTP_PASS');
?>
<div class="wrap ems">
    <?php EnMail_Admin::header(__('EnMail SMTP', 'enmail-smtp'), __('Make sure every email of your site arrives: contact forms, orders, password resets and notifications.', 'enmail-smtp'), 'bi-envelope-paper-heart'); ?>
    <div class="ems-body">
        <?php self::notice(); ?>
        <?php if ($enmail_mailer === 'php') : ?>
            <div class="ems-alert ems-alert-info"><i class="bi bi-lightbulb"></i> <?php esc_html_e('Right now emails go out with the server\'s PHP mail, which often ends in spam or never arrives. Choose "SMTP server" and a provider below.', 'enmail-smtp'); ?></div>
        <?php endif; ?>

        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" autocomplete="off">
            <?php wp_nonce_field('enmail_save'); ?>
            <input type="hidden" name="action" value="enmail_save">
            <input type="hidden" name="enmail[preset]" id="ems-preset" value="<?php echo esc_attr($enmail_s['preset']); ?>">

            <div class="ems-cols">
                <div class="ems-col">
                    <section class="ems-card">
                        <div class="ems-card-head"><h2><i class="bi bi-send"></i> <?php esc_html_e('How emails are sent', 'enmail-smtp'); ?></h2></div>
                        <div class="ems-card-body">
                            <div class="ems-mailers">
                                <?php foreach (EnMail_Settings::mailers() as $enmail_key => $enmail_m) : ?>
                                    <label class="ems-mailer<?php echo !empty($enmail_m['pro']) ? ' is-pro' : ''; ?>"<?php echo !empty($enmail_m['color']) ? ' style="--c: ' . esc_attr($enmail_m['color']) . '"' : ''; ?>>
                                        <input type="radio" name="enmail[mailer]" value="<?php echo esc_attr($enmail_key); ?>" <?php checked($enmail_mailer, $enmail_key); ?>>
                                        <span class="ems-mailer-card"><i class="bi <?php echo esc_attr($enmail_m['icon']); ?>"></i><span><?php echo esc_html($enmail_m['label']); ?></span><?php echo !empty($enmail_m['pro']) ? '<span class="ems-crown">' . wp_kses(EnMail_Admin::crown(), EnMail_Kses::svg()) . '</span>' : ''; ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                            <?php if (count(EnMail_Settings::mailers()) <= 2) : ?>
                                <?php
                                /**
                                 * Filters where the "more email APIs" link goes.
                                 *
                                 * @param string $url URL.
                                 */
                                $enmail_pro_url = apply_filters('enmail_pro_url', EnMail_Admin::url('enmail-providers'));
                                ?>
                                <a class="ems-pro-strip" href="<?php echo esc_url($enmail_pro_url); ?>">
                                    <span class="ems-crown"><?php echo wp_kses(EnMail_Admin::crown(), EnMail_Kses::svg()); ?></span>
                                    <?php esc_html_e('Send through Brevo, SendGrid, Mailgun, Amazon SES and other APIs with Enwebs Suite Pro', 'enmail-smtp'); ?> <i class="bi bi-arrow-right"></i>
                                </a>
                            <?php endif; ?>
                            <?php
                            /**
                             * Prints the settings of add-on mailers (inside the settings form).
                             *
                             * @param array $s Saved settings.
                             */
                            do_action('enmail_mailer_settings', $enmail_s);
                            ?>
                        </div>
                    </section>

                    <section class="ems-card ems-smtp" data-mailer="smtp"<?php echo $enmail_mailer === 'smtp' ? '' : ' hidden'; ?>>
                        <div class="ems-card-head"><h2><i class="bi bi-envelope-at"></i> <?php esc_html_e('SMTP server', 'enmail-smtp'); ?></h2></div>
                        <div class="ems-card-body">
                            <p class="ems-label"><?php esc_html_e('Your provider (fills in the server details)', 'enmail-smtp'); ?></p>
                            <div class="ems-presets">
                                <?php foreach ($enmail_presets as $enmail_key => $enmail_p) : ?>
                                    <button type="button" class="ems-preset<?php echo $enmail_s['preset'] === $enmail_key ? ' is-active' : ''; ?>" data-preset="<?php echo esc_attr($enmail_key); ?>" style="--c: <?php echo esc_attr($enmail_p['color']); ?>">
                                        <span class="ems-preset-logo"><?php echo esc_html(EnMail_Presets::initials($enmail_p['label'])); ?></span>
                                        <span><?php echo esc_html($enmail_p['label']); ?></span>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                            <div class="ems-preset-help" role="note"><i class="bi bi-info-circle"></i> <span><?php echo esc_html($enmail_presets[isset($enmail_presets[$enmail_s['preset']]) ? $enmail_s['preset'] : 'other']['help']); ?></span></div>

                            <div class="ems-grid">
                                <div class="ems-field ems-span-2">
                                    <label for="ems-host"><?php esc_html_e('SMTP host', 'enmail-smtp'); ?></label>
                                    <input type="text" id="ems-host" name="enmail[smtp_host]" value="<?php echo esc_attr($enmail_s['smtp_host']); ?>" placeholder="smtp.example.com">
                                </div>
                                <div class="ems-field">
                                    <label for="ems-port"><?php esc_html_e('Port', 'enmail-smtp'); ?></label>
                                    <input type="number" id="ems-port" name="enmail[smtp_port]" value="<?php echo esc_attr($enmail_s['smtp_port']); ?>" min="1" max="65535">
                                </div>
                                <div class="ems-field">
                                    <label for="ems-enc"><?php esc_html_e('Encryption', 'enmail-smtp'); ?></label>
                                    <select id="ems-enc" name="enmail[smtp_encryption]">
                                        <option value="tls" <?php selected($enmail_s['smtp_encryption'], 'tls'); ?>>TLS (587)</option>
                                        <option value="ssl" <?php selected($enmail_s['smtp_encryption'], 'ssl'); ?>>SSL (465)</option>
                                        <option value="none" <?php selected($enmail_s['smtp_encryption'], 'none'); ?>><?php esc_html_e('None', 'enmail-smtp'); ?></option>
                                    </select>
                                </div>
                                <label class="ems-check ems-span-2 ems-autotls"<?php echo $enmail_s['smtp_encryption'] === 'none' ? '' : ' hidden'; ?>>
                                    <input type="checkbox" name="enmail[smtp_autotls]" value="1" <?php checked($enmail_s['smtp_autotls']); ?>>
                                    <span><?php esc_html_e('Use TLS automatically when the server offers it', 'enmail-smtp'); ?></span>
                                </label>
                                <label class="ems-check ems-span-2">
                                    <input type="checkbox" name="enmail[smtp_auth]" id="ems-auth" value="1" <?php checked($enmail_s['smtp_auth']); ?>>
                                    <span><?php esc_html_e('The server needs a username and password', 'enmail-smtp'); ?></span>
                                </label>
                                <div class="ems-field ems-auth-field">
                                    <label for="ems-user"><?php esc_html_e('Username', 'enmail-smtp'); ?></label>
                                    <input type="text" id="ems-user" name="enmail[smtp_user]" value="<?php echo esc_attr($enmail_s['smtp_user']); ?>" autocomplete="off">
                                </div>
                                <div class="ems-field ems-auth-field">
                                    <label for="ems-pass"><?php esc_html_e('Password', 'enmail-smtp'); ?></label>
                                    <?php if ($enmail_const_pass) : ?>
                                        <input type="text" id="ems-pass" value="<?php esc_attr_e('Defined in wp-config.php', 'enmail-smtp'); ?>" disabled>
                                    <?php else : ?>
                                        <span class="ems-pass"><input type="password" id="ems-pass" name="enmail[smtp_pass]" value="" autocomplete="new-password" placeholder="<?php echo $enmail_has_pass ? esc_attr__('Saved. Leave empty to keep it.', 'enmail-smtp') : ''; ?>"><button type="button" class="ems-eye" aria-label="<?php esc_attr_e('Show', 'enmail-smtp'); ?>"><i class="bi bi-eye"></i></button></span>
                                    <?php endif; ?>
                                </div>
                                <p class="description ems-span-2"><?php esc_html_e('The password is stored encrypted. For extra safety you can define it in wp-config.php:', 'enmail-smtp'); ?> <code>define( 'ENMAIL_SMTP_PASS', '…' );</code></p>
                            </div>
                        </div>
                    </section>
                </div>

                <div class="ems-col ems-col-side">
                    <section class="ems-card">
                        <div class="ems-card-head"><h2><i class="bi bi-person-badge"></i> <?php esc_html_e('Sender', 'enmail-smtp'); ?></h2></div>
                        <div class="ems-card-body">
                            <div class="ems-field">
                                <label for="ems-from"><?php esc_html_e('From email', 'enmail-smtp'); ?></label>
                                <input type="email" id="ems-from" name="enmail[from_email]" value="<?php echo esc_attr($enmail_s['from_email']); ?>" placeholder="<?php echo esc_attr(get_option('admin_email')); ?>">
                                <p class="ems-help"><?php esc_html_e('Empty: emails are sent from the SMTP account when it is an email address. Use an address of your own domain: Gmail and others refuse emails from addresses that don\'t match.', 'enmail-smtp'); ?></p>
                            </div>
                            <label class="ems-check">
                                <input type="checkbox" name="enmail[force_from]" value="1" <?php checked($enmail_s['force_from']); ?>>
                                <span><strong><?php esc_html_e('Force this email', 'enmail-smtp'); ?></strong><small><?php esc_html_e('Also for emails from other plugins. Most providers only accept their own address.', 'enmail-smtp'); ?></small></span>
                            </label>
                            <div class="ems-field">
                                <label for="ems-name"><?php esc_html_e('From name', 'enmail-smtp'); ?></label>
                                <input type="text" id="ems-name" name="enmail[from_name]" value="<?php echo esc_attr($enmail_s['from_name']); ?>" placeholder="<?php echo esc_attr(get_bloginfo('name')); ?>">
                            </div>
                            <label class="ems-check">
                                <input type="checkbox" name="enmail[force_name]" value="1" <?php checked($enmail_s['force_name']); ?>>
                                <span><strong><?php esc_html_e('Force this name', 'enmail-smtp'); ?></strong></span>
                            </label>
                            <label class="ems-check">
                                <input type="checkbox" name="enmail[return_path]" value="1" <?php checked($enmail_s['return_path']); ?>>
                                <span><strong><?php esc_html_e('Return-Path same as From', 'enmail-smtp'); ?></strong><small><?php esc_html_e('Bounces go back to the sender address.', 'enmail-smtp'); ?></small></span>
                            </label>
                        </div>
                    </section>

                    <section class="ems-card">
                        <div class="ems-card-head"><h2><i class="bi bi-journal-text"></i> <?php esc_html_e('Log and options', 'enmail-smtp'); ?></h2></div>
                        <div class="ems-card-body">
                            <label class="ems-check">
                                <input type="checkbox" name="enmail[log]" value="1" <?php checked($enmail_s['log']); ?>>
                                <span><strong><?php esc_html_e('Keep an email log', 'enmail-smtp'); ?></strong><small><?php esc_html_e('Recipients, subject, status, error and which plugin sent it.', 'enmail-smtp'); ?></small></span>
                            </label>
                            <label class="ems-check">
                                <input type="checkbox" name="enmail[log_content]" value="1" <?php checked($enmail_s['log_content']); ?>>
                                <span><strong><?php esc_html_e('Keep the content of each email', 'enmail-smtp'); ?></strong><small><?php esc_html_e('Also saves the sender, Cc, Bcc, attachment names and the message, so you can read each email in the log. It is stored in your database and deleted with the log entry.', 'enmail-smtp'); ?></small></span>
                            </label>
                            <div class="ems-field">
                                <label for="ems-days"><?php esc_html_e('Keep entries for (days)', 'enmail-smtp'); ?></label>
                                <input type="number" id="ems-days" name="enmail[log_days]" min="1" max="365" value="<?php echo esc_attr($enmail_s['log_days']); ?>" class="ems-short">
                            </div>
                            <label class="ems-check ems-check-warn">
                                <input type="checkbox" name="enmail[disable_emails]" value="1" <?php checked($enmail_s['disable_emails']); ?>>
                                <span><strong><?php esc_html_e('Stop all emails', 'enmail-smtp'); ?></strong><small><?php esc_html_e('For test or staging copies: nothing is sent and every email is logged as "blocked". Test emails still go out.', 'enmail-smtp'); ?></small></span>
                            </label>
                        </div>
                    </section>

                    <div class="ems-savebar"><button type="submit" class="ems-btn ems-btn-primary"><i class="bi bi-check2-circle"></i> <?php esc_html_e('Save settings', 'enmail-smtp'); ?></button>
                        <a class="ems-btn ems-btn-light" href="<?php echo esc_url(EnMail_Admin::url('enmail-test')); ?>"><i class="bi bi-send-check"></i> <?php esc_html_e('Send a test', 'enmail-smtp'); ?></a></div>
                </div>
            </div>
        </form>
    </div>
    <?php EnMail_Admin::footer(); ?>
</div>
