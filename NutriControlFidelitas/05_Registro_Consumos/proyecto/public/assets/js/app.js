/* NutriControl SC-502: the server renders HTML and jQuery updates the shell. */
/* This file evolves by prototype; the common AJAX engine is present in P01. */
(function ($) {
    'use strict';
    const $content = $('#contenido');
    const endpoint = 'index.php';

    function showNotice(text, kind) {
        const $notice = $('<div/>', {
            'class': 'notice notice-' + (kind || 'success'),
            text: text
        });
        $('#avisos').empty().append($notice);
        $notice.hide().fadeIn(180);
        window.setTimeout(function () { $notice.fadeOut(220); }, 4300);
    }

    function csrfToken() {
        return $('meta[name="csrf-token"]').attr('content');
    }

    function displayFailure(jqXHR) {
        let message = 'No se pudo comunicar con el servidor. Revise Apache y MySQL.';
        const header = jqXHR.getResponseHeader('X-Nutri-Error');
        if (header) {
            message = decodeURIComponent(header);
        }
        if (jqXHR.responseJSON && jqXHR.responseJSON.error) {
            message = jqXHR.responseJSON.error;
        }
        showNotice(message, 'danger');
        if (jqXHR.status === 401 && Number($('body').data('stage')) >= 8) {
            loadView('entrar_form');
        }
    }

    function setActive(route) {
        $('#app-nav .nav-link').removeClass('is-active').filter(function () {
            return $(this).data('route') === route;
        }).addClass('is-active');
    }

    function loadView(route, params) {
        const query = $.extend({ajax: 1, action: route}, params || {});
        $content.attr('aria-busy', 'true');
        return $.ajax({url: endpoint, method: 'GET', data: query, dataType: 'html', cache: false})
            .done(function (html) {
                $content.html(html);
                setActive(route);
                $('#modal-root').empty();
                $content.attr('aria-busy', 'false');
            })
            .fail(function (xhr) {
                $content.attr('aria-busy', 'false');
                displayFailure(xhr);
            });
    }

    $(document).on('click', '.js-route', function (event) {
        event.preventDefault();
        const $button = $(this);
        const options = {};
        if ($button.attr('data-paciente-id')) options.paciente_id = $button.attr('data-paciente-id');
        if ($button.attr('data-fecha')) options.fecha = $button.attr('data-fecha');
        loadView(String($button.data('route')), options);
    });

    $(document).on('submit', '.js-filter-form', function (event) {
        event.preventDefault();
        const values = {};
        $(this).serializeArray().forEach(function (field) { values[field.name] = field.value; });
        loadView(String($(this).data('route')), values);
    });

    $(document).on('submit', '.js-ajax-form', function (event) {
        event.preventDefault();
        const form = this;
        const $form = $(form);
        const action = String($form.data('action'));
        const data = new FormData(form);
        data.set('_token', csrfToken());
        const $submit = $form.find('button[type="submit"]');
        $submit.prop('disabled', true);
        $.ajax({
            url: endpoint + '?ajax=1&action=' + encodeURIComponent(action),
            method: 'POST', data: data, processData: false,
            contentType: false, dataType: 'json'
        }).done(function (result) {
            if (result.csrf) $('meta[name="csrf-token"]').attr('content', result.csrf);
            if (result.nav_html !== undefined) $('#app-nav').html(result.nav_html);
            if (result.view_html !== undefined) {
                $content.html(result.view_html);
                $('#modal-root').empty();
            }
            if (result.notice) showNotice(result.notice, 'success');
            if (result.next_action) setActive(result.next_action);

        }).fail(displayFailure).always(function () { $submit.prop('disabled', false); });
    });

    $(function () {
        loadView(String($('body').data('default-route')));
    });


    // P05: read and modify a form value via jQuery, without replacing the backend.
    $(document).on('input', '#alimento-c', function () {
        $('#contador-alimento').text(String($(this).val()).length + ' caracteres');
    });
    $(document).on('click', '.js-clear-food', function () {
        $('#alimento-c').val('').trigger('input').trigger('focus');
    });
})(jQuery);
