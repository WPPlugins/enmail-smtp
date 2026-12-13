<?php
/**
 * One email of the log. Expects $enmail_row.
 */

if (!defined('ABSPATH')) {
    exit;
}

$enmail_labels = array('sent' => __('Sent', 'enmail-smtp'), 'failed' => __('Failed', 'enmail-smtp'), 'blocked' => __('Blocked', 'enmail-smtp'));
$enmail_mailers = EnMail_Settings::mailers();
?>
<div class="wrap ems">
    <?php EnMail_Admin::header(__('Email details', 'enmail-smtp'), $enmail_row ? $enmail_row->subject : '', 'bi-envelope-open'); ?>
    <div class="ems-body">
        <p><a href="<?php echo esc_url(EnMail_Admin::url('enmail-log')); ?>"><i class="bi bi-arrow-left"></i> <?php esc_html_e('Email log', 'enmail-smtp'); ?></a></p>
        <?php if (!$enmail_row) : ?>
            <div class="ems-alert ems-alert-error"><?php esc_html_e('This entry no longer exists.', 'enmail-smtp'); ?></div>
        <?php else : ?>
            <div class="ems-cols">
                <div class="ems-col">
                    <section class="ems-card">
                        <div class="ems-card-head"><h2><i class="bi bi-info-circle"></i> <?php esc_html_e('Summary', 'enmail-smtp'); ?></h2>
                            <span class="ems-status ems-status-<?php echo esc_attr($enmail_row->status); ?>"><?php echo esc_html(isset($enmail_labels[$enmail_row->status]) ? $enmail_labels[$enmail_row->status] : $enmail_row->status); ?></span></div>
                        <div class="ems-card-body">
                            <dl class="ems-dl">
                                <dt><?php esc_html_e('Subject', 'enmail-smtp'); ?></dt><dd><?php echo esc_html($enmail_row->subject); ?></dd>
                                <dt><?php esc_html_e('To', 'enmail-smtp'); ?></dt><dd><?php echo esc_html($enmail_row->to_email); ?></dd>
                                <dt><?php esc_html_e('Date', 'enmail-smtp'); ?></dt><dd><?php echo esc_html(mysql2date(get_option('date_format') . ' ' . get_option('time_format') . ':s', $enmail_row->created_at)); ?></dd>
                                <dt><?php esc_html_e('Sent by', 'enmail-smtp'); ?></dt><dd><?php echo esc_html(EnMail_Log::source_label($enmail_row->source)); ?></dd>
                                <dt><?php esc_html_e('Mailer', 'enmail-smtp'); ?></dt><dd><?php echo esc_html(isset($enmail_mailers[$enmail_row->mailer]) ? $enmail_mailers[$enmail_row->mailer]['label'] : $enmail_row->mailer); ?></dd>
                            </dl>
                            <?php if ($enmail_row->error !== '') : ?>
                                <div class="ems-alert ems-alert-<?php echo $enmail_row->status === 'sent' ? 'info' : 'error'; ?>"><strong><?php esc_html_e('Message from the server:', 'enmail-smtp'); ?></strong> <?php echo esc_html($enmail_row->error); ?></div>
                                <?php if ($enmail_row->status === 'failed') : ?>
                                    <ul class="ems-hints">
                                        <?php foreach (EnMail_Mailer::diagnose($enmail_row->error) as $enmail_hint) : ?>
                                            <li><?php echo esc_html($enmail_hint); ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </section>
                    <?php
                    $enmail_headers = $enmail_row->headers ? json_decode($enmail_row->headers, true) : array();
                    $enmail_files = $enmail_row->attachments ? json_decode($enmail_row->attachments, true) : array();
                    $enmail_has_body = $enmail_row->body !== null && $enmail_row->body !== '';
                    ?>
                    <section class="ems-card">
                        <div class="ems-card-head"><h2><i class="bi bi-envelope-open"></i> <?php esc_html_e('Email', 'enmail-smtp'); ?></h2></div>
                        <div class="ems-card-body">
                            <?php if (!$enmail_has_body) : ?>
                                <p class="ems-muted">
                                    <?php esc_html_e('The content of this email was not saved.', 'enmail-smtp'); ?>
                                    <a href="<?php echo esc_url(EnMail_Admin::url('enmail')); ?>"><?php esc_html_e('Turn on "Keep the content of each email" in Settings', 'enmail-smtp'); ?></a>
                                </p>
                            <?php else : ?>
                                <?php if (!empty($enmail_headers['from'][0])) : ?>
                                    <dl class="ems-dl">
                                        <dt><?php esc_html_e('From', 'enmail-smtp'); ?></dt><dd><?php echo esc_html(trim($enmail_headers['from'][1] . ' <' . $enmail_headers['from'][0] . '>')); ?></dd>
                                        <?php if (!empty($enmail_headers['reply_to'])) : ?><dt><?php esc_html_e('Reply to', 'enmail-smtp'); ?></dt><dd><?php echo esc_html(implode(', ', $enmail_headers['reply_to'])); ?></dd><?php endif; ?>
                                        <?php if (!empty($enmail_headers['cc'])) : ?><dt>Cc</dt><dd><?php echo esc_html(implode(', ', $enmail_headers['cc'])); ?></dd><?php endif; ?>
                                        <?php if (!empty($enmail_headers['bcc'])) : ?><dt>Bcc</dt><dd><?php echo esc_html(implode(', ', $enmail_headers['bcc'])); ?></dd><?php endif; ?>
                                        <?php if ($enmail_files) : ?><dt><?php esc_html_e('Attachments', 'enmail-smtp'); ?></dt><dd><?php echo esc_html(implode(', ', wp_list_pluck($enmail_files, 'name'))); ?></dd><?php endif; ?>
                                    </dl>
                                <?php endif; ?>
                                <?php $enmail_is_html = isset($enmail_headers['content_type']) && $enmail_headers['content_type'] === 'text/html'; ?>
                                <pre class="ems-mail-text"><?php echo esc_html(EnMail_Log::body_text($enmail_row->body, $enmail_is_html)); ?></pre>
                                <?php if ($enmail_is_html) : ?>
                                    <p class="ems-mail-note"><?php esc_html_e('Shown as plain text: images and other content of the email are not loaded, so opening it contacts no outside server.', 'enmail-smtp'); ?></p>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </section>
                    <?php
                    /**
                     * Prints extra details of a log entry (add-ons add a resend button here).
                     *
                     * @param object $row Log row.
                     */
                    do_action('enmail_log_entry', $enmail_row);
                    ?>
                </div>
                <div class="ems-col ems-col-side">
                    <?php if (!has_action('enmail_log_entry')) : ?>
                        <section class="ems-card ems-pro-note">
                            <div class="ems-card-body">
                                <span class="ems-crown"><?php echo wp_kses(EnMail_Admin::crown(), EnMail_Kses::svg()); ?></span>
                                <strong><?php esc_html_e('Resend emails and export the log', 'enmail-smtp'); ?></strong>
                                <p><?php esc_html_e('The separate Enwebs Suite Pro add-on adds a resend button and a CSV export of the log.', 'enmail-smtp'); ?></p>
                                <a href="<?php echo esc_url(EnMail_Admin::url('enmail-alerts')); ?>"><?php esc_html_e('See what Pro adds', 'enmail-smtp'); ?> <i class="bi bi-arrow-right"></i></a>
                            </div>
                        </section>
                    <?php endif; ?>
                    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="ems-confirm" data-confirm="delete">
                        <?php wp_nonce_field('enmail_log_delete'); ?>
                        <input type="hidden" name="action" value="enmail_log_delete">
                        <input type="hidden" name="id" value="<?php echo esc_attr($enmail_row->id); ?>">
                        <button type="submit" class="ems-btn ems-btn-danger-light"><i class="bi bi-trash"></i> <?php esc_html_e('Delete entry', 'enmail-smtp'); ?></button>
                    </form>
                </div>
            </div>
        <?php endif; ?>
    </div>
    <?php EnMail_Admin::footer(); ?>
</div>
