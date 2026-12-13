<?php
/**
 * Email log list.
 */

if (!defined('ABSPATH')) {
    exit;
}

// phpcs:disable WordPress.Security.NonceVerification.Recommended -- read-only filters.
$enmail_status = isset($_GET['status']) ? sanitize_key(wp_unslash($_GET['status'])) : '';
$enmail_search = isset($_GET['s']) ? sanitize_text_field(wp_unslash($_GET['s'])) : '';
$enmail_paged = isset($_GET['paged']) ? max(1, absint($_GET['paged'])) : 1;
// phpcs:enable
$enmail_result = EnMail_Log::query(array('status' => $enmail_status, 'search' => $enmail_search, 'page' => $enmail_paged));
$enmail_pages = max(1, (int) ceil($enmail_result['total'] / 25));
$enmail_stats = EnMail_Log::stats(30);
$enmail_format = get_option('date_format') . ' ' . get_option('time_format');
$enmail_labels = array('sent' => __('Sent', 'enmail-smtp'), 'failed' => __('Failed', 'enmail-smtp'), 'blocked' => __('Blocked', 'enmail-smtp'));
$enmail_mailers = EnMail_Settings::mailers();
?>
<div class="wrap ems">
    <?php EnMail_Admin::header(__('Email log', 'enmail-smtp'), __('Every email your site sent, with its status and the plugin that sent it.', 'enmail-smtp'), 'bi-journal-text'); ?>
    <div class="ems-body">
        <?php self::notice(); ?>
        <?php if (!EnMail_Settings::get('log')) : ?>
            <div class="ems-alert ems-alert-info"><i class="bi bi-info-circle"></i> <?php esc_html_e('The log is turned off in Settings.', 'enmail-smtp'); ?></div>
        <?php endif; ?>

        <div class="ems-stats">
            <div><strong><?php echo esc_html($enmail_stats['sent']); ?></strong><span><?php esc_html_e('sent (30 days)', 'enmail-smtp'); ?></span></div>
            <div class="<?php echo $enmail_stats['failed'] ? 'is-bad' : ''; ?>"><strong><?php echo esc_html($enmail_stats['failed']); ?></strong><span><?php esc_html_e('failed', 'enmail-smtp'); ?></span></div>
            <div><strong><?php echo esc_html($enmail_stats['blocked']); ?></strong><span><?php esc_html_e('blocked', 'enmail-smtp'); ?></span></div>
        </div>

        <section class="ems-card">
            <div class="ems-card-head ems-log-tools">
                <div class="ems-filters">
                    <?php foreach (array('' => __('All', 'enmail-smtp')) + $enmail_labels as $enmail_k => $enmail_l) : ?>
                        <a class="<?php echo $enmail_status === $enmail_k ? 'is-active' : ''; ?>" href="<?php echo esc_url(EnMail_Admin::url('enmail-log', array_filter(array('status' => $enmail_k, 's' => $enmail_search)))); ?>"><?php echo esc_html($enmail_l); ?></a>
                    <?php endforeach; ?>
                </div>
                <form method="get" class="ems-search">
                    <input type="hidden" name="page" value="enmail-log">
                    <?php if ($enmail_status) : ?><input type="hidden" name="status" value="<?php echo esc_attr($enmail_status); ?>"><?php endif; ?>
                    <input type="search" name="s" value="<?php echo esc_attr($enmail_search); ?>" placeholder="<?php esc_attr_e('Search email or subject', 'enmail-smtp'); ?>">
                    <button type="submit" class="ems-btn ems-btn-light"><i class="bi bi-search"></i></button>
                </form>
            </div>
            <div class="ems-card-body ems-table-wrap">
                <?php if (!$enmail_result['rows']) : ?>
                    <p class="ems-empty"><i class="bi bi-inbox"></i> <?php esc_html_e('No emails here yet.', 'enmail-smtp'); ?></p>
                <?php else : ?>
                    <table class="ems-table">
                        <thead><tr>
                            <th><?php esc_html_e('Status', 'enmail-smtp'); ?></th>
                            <th><?php esc_html_e('Subject', 'enmail-smtp'); ?></th>
                            <th><?php esc_html_e('To', 'enmail-smtp'); ?></th>
                            <th><?php esc_html_e('Sent by', 'enmail-smtp'); ?></th>
                            <th><?php esc_html_e('Date', 'enmail-smtp'); ?></th>
                        </tr></thead>
                        <tbody>
                            <?php foreach ($enmail_result['rows'] as $enmail_row) : ?>
                                <tr>
                                    <td><span class="ems-status ems-status-<?php echo esc_attr($enmail_row->status); ?>"><?php echo esc_html(isset($enmail_labels[$enmail_row->status]) ? $enmail_labels[$enmail_row->status] : $enmail_row->status); ?></span></td>
                                    <td class="ems-subject">
                                        <a href="<?php echo esc_url(EnMail_Admin::url('enmail-log', array('view' => $enmail_row->id))); ?>"><?php echo esc_html($enmail_row->subject !== '' ? $enmail_row->subject : __('(no subject)', 'enmail-smtp')); ?></a>
                                        <?php if ($enmail_row->error !== '') : ?><small class="ems-err"><?php echo esc_html(wp_trim_words($enmail_row->error, 18)); ?></small><?php endif; ?>
                                    </td>
                                    <td class="ems-to"><?php echo esc_html($enmail_row->to_email); ?></td>
                                    <td><?php echo esc_html(EnMail_Log::source_label($enmail_row->source)); ?><small class="ems-muted"><?php echo esc_html(isset($enmail_mailers[$enmail_row->mailer]) ? $enmail_mailers[$enmail_row->mailer]['label'] : $enmail_row->mailer); ?></small></td>
                                    <td class="ems-muted"><?php echo esc_html(mysql2date($enmail_format, $enmail_row->created_at)); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
            <div class="ems-card-foot">
                <span class="ems-muted">
                    <?php
                    /* translators: %d: number of emails */
                    echo esc_html(sprintf(_n('%d email', '%d emails', $enmail_result['total'], 'enmail-smtp'), $enmail_result['total']));
                    ?>
                </span>
                <?php if ($enmail_pages > 1) : ?>
                    <span class="ems-pages">
                        <?php
                        echo wp_kses_post(paginate_links(array(
                            'base' => add_query_arg('paged', '%#%'),
                            'format' => '',
                            'current' => $enmail_paged,
                            'total' => $enmail_pages,
                            'prev_text' => '&lsaquo;',
                            'next_text' => '&rsaquo;',
                        )));
                        ?>
                    </span>
                <?php endif; ?>
                <?php
                /**
                 * Prints extra tools at the bottom of the email log (export, for example).
                 */
                do_action('enmail_log_tools');
                ?>
                <?php if ($enmail_result['total']) : ?>
                    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="ems-confirm" data-confirm="clear">
                        <?php wp_nonce_field('enmail_log_clear'); ?>
                        <input type="hidden" name="action" value="enmail_log_clear">
                        <button type="submit" class="ems-btn ems-btn-danger-light"><i class="bi bi-trash"></i> <?php esc_html_e('Empty log', 'enmail-smtp'); ?></button>
                    </form>
                <?php endif; ?>
            </div>
        </section>
    </div>
    <?php EnMail_Admin::footer(); ?>
</div>
