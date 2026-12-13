/* EnMail SMTP - admin screens. */
(function ($) {
    'use strict';

    var cfg = window.enmail_admin_vars || {};
    var t = cfg.i18n || {};

    /* Mailer choice shows the SMTP card */
    function syncMailer() {
        var mailer = $('input[name="enmail[mailer]"]:checked').val();
        $('[data-mailer]').each(function () { this.hidden = $(this).data('mailer') !== mailer; });
    }
    $(document).on('change', 'input[name="enmail[mailer]"]', syncMailer);

    /* Presets fill in host, port and encryption */
    $(document).on('click', '.ems-preset', function () {
        var key = $(this).data('preset');
        var p = (cfg.presets || {})[key];
        if (!p) { return; }
        $('.ems-preset').removeClass('is-active');
        $(this).addClass('is-active');
        $('#ems-preset').val(key);
        if (p.host) { $('#ems-host').val(p.host); }
        $('#ems-port').val(p.port);
        $('#ems-enc').val(p.enc).trigger('change');
        if (p.user) { $('#ems-user').val(p.user); }
        $('#ems-auth').prop('checked', true).trigger('change');
        $('.ems-preset-help span').text(p.help);
        $('#ems-host').trigger('focus');
    });

    /* Port follows the encryption when it was the usual one */
    $(document).on('change', '#ems-enc', function () {
        var port = $('#ems-port');
        if (this.value === 'ssl' && port.val() === '587') { port.val('465'); }
        if (this.value === 'tls' && port.val() === '465') { port.val('587'); }
        $('.ems-autotls').prop('hidden', this.value !== 'none');
    });

    $(document).on('change', '#ems-auth', function () {
        $('.ems-auth-field').toggle(this.checked);
    });
    $('#ems-auth').trigger('change');

    /* The SMTP password travels base64-encoded, so the server can sanitize the field without changing it. */
    $(document).on('submit', 'form', function () {
        var $p = $(this).find('input[name="enmail[smtp_pass]"]');
        if ($p.length && $p.val() !== '' && $p.val().indexOf('b64:') !== 0) {
            var bytes = new TextEncoder().encode($p.val());
            var bin = '';
            bytes.forEach(function (b) { bin += String.fromCharCode(b); });
            $p.attr('type', 'hidden').val('b64:' + window.btoa(bin));
        }
    });
    $(document).on('click', '.ems-eye', function () {
        var input = $(this).prev('input')[0];
        var show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        $(this).find('.bi').toggleClass('bi-eye bi-eye-slash');
        $(this).attr('aria-label', show ? t.hide : t.show);
    });

    /* Test email */
    $(document).on('submit', '.ems-test-form', function (e) {
        e.preventDefault();
        var $b = $(this).find('button[type=submit]').prop('disabled', true);
        var html = $b.html();
        $b.html('<i class="bi bi-hourglass-split"></i> ' + t.sending);
        var $box = $('.ems-test-result').prop('hidden', false);
        var to = $('#ems-test-to').val();
        $box.find('.ems-result-status').removeClass('ems-alert-success ems-alert-error').text(t.sending);
        $box.find('.ems-hints').empty();
        $box.find('.ems-transcript').prop('hidden', true);
        $.post(cfg.ajaxurl, { action: 'enmail_test', nonce: cfg.nonce, to: to, html: $('#ems-test-html').is(':checked') ? 1 : 0 }).done(function (res) {
            if (!res.success) {
                $box.find('.ems-result-status').attr('class', 'ems-result-status ems-alert ems-alert-error').text(res.data && res.data.message ? res.data.message : t.error);
                return;
            }
            var d = res.data;
            if (d.ok) {
                $box.find('.ems-result-status').attr('class', 'ems-result-status ems-alert ems-alert-success').text('✅ ' + t.sent + ' ' + to);
            } else {
                $box.find('.ems-result-status').attr('class', 'ems-result-status ems-alert ems-alert-error').text('⚠️ ' + t.failed + (d.error ? ' ' + d.error : ''));
                d.hints.forEach(function (h) { $('<li>').text(h).appendTo($box.find('.ems-hints')); });
            }
            if (d.transcript) {
                $box.find('.ems-transcript').prop('hidden', false).find('pre').text(d.transcript);
            }
        }).fail(function () {
            $box.find('.ems-result-status').attr('class', 'ems-result-status ems-alert ems-alert-error').text(t.error);
        }).always(function () {
            $b.prop('disabled', false).html(html);
        });
    });

    /* Confirmations */
    $(document).on('submit', '.ems-confirm', function (e) {
        var text = $(this).data('confirm') === 'clear' ? t.confirmClear : t.confirmDelete;
        if (!window.confirm(text)) { e.preventDefault(); }
    });

    syncMailer();
})(jQuery);
