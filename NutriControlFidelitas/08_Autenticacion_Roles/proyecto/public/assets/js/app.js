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

            if (result.new_item_html) {
                const $list = $('#consumo-lista');
                const $item = $(result.new_item_html);
                if ($('#orden-consumos').val() === 'asc') {
                    $list.append($item);
                } else {
                    $list.prepend($item);
                }
                $('#consumos-vacio').remove();
                $item.hide().fadeIn(180);
                form.reset();
                $('#contador-alimento').text('0 caracteres');
            }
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
    // P06: delimited server-generated HTML fragments are inserted at the top or bottom.
    $(document).on('click', '.js-delete-consumo', function () {
        if (!window.confirm('Eliminar este registro de laboratorio?')) return;
        const $button = $(this);
        const $row = $button.closest('[data-consumo-id]');
        $.ajax({
            url: endpoint + '?ajax=1&action=consumo_eliminar', method: 'POST',
            dataType: 'json', data: {
                _token: csrfToken(), id: $button.attr('data-id'),
                paciente_id: $button.attr('data-paciente-id')
            }
        }).done(function (result) {
            if (result.ok) {
                $row.fadeOut(180, function () { $(this).remove(); });
                showNotice(result.notice, 'success');
            }
        }).fail(displayFailure);
    });
    $(document).on('change', '#orden-consumos', function () {
        const $list = $('#consumo-lista');
        $list.append($list.children().get().reverse());
    });
    // P07: the edit form is rendered in PHP, then mounted inside an overlay.
    $(document).on('click', '.js-edit-medicion', function () {
        $.get(endpoint, {
            ajax: 1, action: 'medicion_editar', id: $(this).attr('data-id'),
            paciente_id: $(this).attr('data-paciente-id')
        }).done(function (html) {
            $('#modal-root').html(html).find('.modal-backdrop').hide().fadeIn(180);
            $('#modal-root').find('input:visible').first().trigger('focus');
        }).fail(displayFailure);
    });
    $(document).on('click', '.js-modal-close', function () {
        $('#modal-root').empty();
    });
    $(document).on('keydown', function (event) {
        if (event.key === 'Escape') $('#modal-root').empty();
    });
    $(document).on('click', '.js-highlight-measure', function () {
        const $item = $(this).closest('.measurement-card');
        $item.toggleClass('is-highlighted');
        $(this).attr('aria-pressed', $item.hasClass('is-highlighted') ? 'true' : 'false');
    });
    $(document).ajaxComplete(function () {
        const $bar = $('#progreso-medicion');
        if ($bar.length) $bar.css('width', String($bar.attr('data-percent')) + '%');
    });
})(jQuery);
