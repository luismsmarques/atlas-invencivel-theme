/**
 * Página inicial — envio do pedido de diagnóstico sem recarregar a página.
 * Sem JavaScript o formulário segue por admin-post.php e funciona na mesma.
 */
(function () {
    'use strict';

    var form = document.querySelector('[data-atlas-diagnostico]');
    if (!form || !window.fetch || !window.atlas_theme_ajax) {
        return;
    }

    var status = form.querySelector('[data-atlas-status]');
    var button = form.querySelector('button[type="submit"]');
    var en = document.documentElement.lang.toLowerCase().indexOf('en') === 0;
    var text = {
        sending: en ? 'Sending…' : 'A enviar…',
        ok: en ? 'Request received. We will reply within 24 hours.' : 'Pedido recebido. Respondemos em 24 horas.',
        dados: en ? 'Check the website address and the email.' : 'Confirme o endereço do site e o email.',
        limite: en ? 'Too many requests. Try again in an hour or write to us directly.' : 'Demasiados pedidos. Tente daqui a uma hora ou escreva-nos diretamente.',
        erro: en ? 'We could not send it. Please write to us directly.' : 'Não foi possível enviar. Escreva-nos diretamente, por favor.'
    };

    function show(message, state) {
        status.textContent = message;
        status.setAttribute('data-state', state);
    }

    form.addEventListener('submit', function (event) {
        event.preventDefault();

        var data = new FormData(form);
        button.disabled = true;
        show(text.sending, 'sending');

        fetch(window.atlas_theme_ajax.ajax_url, { method: 'POST', body: data, credentials: 'same-origin' })
            .then(function (response) {
                return response.json().catch(function () { return { success: false }; });
            })
            .then(function (json) {
                if (json && json.success) {
                    form.reset();
                    show(text.ok, 'ok');
                    return;
                }
                var code = json && json.data && json.data.code;
                show(text[code] || text.erro, 'error');
            })
            .catch(function () {
                show(text.erro, 'error');
            })
            .then(function () {
                button.disabled = false;
            });
    });
})();
