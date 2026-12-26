/* Página de contacto: marcação da primeira conversa e mensagem curta. */
(function () {
    'use strict';

    var cfg = window.atlas_theme_ajax || {};

    function post(action, data) {
        var body = new URLSearchParams();
        body.append('action', action);
        body.append('nonce', cfg.nonce || '');
        Object.keys(data).forEach(function (k) { body.append(k, data[k]); });
        return fetch(cfg.ajax_url, { method: 'POST', body: body, credentials: 'same-origin', cache: 'no-store' })
            .then(function (r) { return r.json().catch(function () { return { success: false, data: {} }; }); });
    }

    function el(tag, cls, text) {
        var n = document.createElement(tag);
        if (cls) { n.className = cls; }
        if (text !== undefined) { n.textContent = text; }
        return n;
    }

    function fields(form) {
        var out = {};
        Array.prototype.forEach.call(form.querySelectorAll('input[name], textarea[name]'), function (i) { out[i.name] = i.value.trim(); });
        return out;
    }

    /* ---------- Marcação ---------- */
    var box = document.querySelector('[data-atlas-booking]');
    if (box && cfg.ajax_url) {
        var lang = box.getAttribute('data-lang') === 'en' ? 'en' : 'pt';
        var daysEl = box.querySelector('[data-bk-days]');
        var timesEl = box.querySelector('[data-bk-times]');
        var timesTitle = box.querySelector('[data-bk-times-title]');
        var pick = box.querySelector('[data-bk-step="pick"]');
        var form = box.querySelector('[data-bk-form]');
        var chosenEl = box.querySelector('[data-bk-chosen]');
        var msg = box.querySelector('[data-bk-msg]');
        var okBox = box.querySelector('[data-bk-ok]');
        var empty = box.querySelector('[data-bk-empty]');
        var chosen = null;
        var busy = false;
        var T = lang === 'en'
            ? { at: ' at ', sending: 'Booking…', fail: 'We could not book it. Write to us by email.', data: 'Check the name and the email.' }
            : { at: ' às ', sending: 'A marcar…', fail: 'Não foi possível marcar. Escreva-nos por email.', data: 'Confirme o nome e o email.' };

        var showTimes = function (day, btn) {
            Array.prototype.forEach.call(daysEl.children, function (b) { b.setAttribute('aria-selected', b === btn ? 'true' : 'false'); });
            timesEl.textContent = '';
            timesTitle.hidden = false;
            day.slots.forEach(function (s) {
                var b = el('button', 'ac-time', s.t);
                b.type = 'button';
                b.addEventListener('click', function () {
                    chosen = s.ts;
                    chosenEl.textContent = day.long + T.at + s.t;
                    pick.hidden = true;
                    form.hidden = false;
                    msg.textContent = '';
                    form.querySelector('input[name="name"]').focus();
                });
                timesEl.appendChild(b);
            });
        };

        var load = function () {
            post('atlas_booking_slots', { lang: lang }).then(function (res) {
                var days = (res && res.success && res.data.days) || [];
                daysEl.textContent = '';
                timesEl.textContent = '';
                timesTitle.hidden = true;
                if (!days.length) {
                    pick.hidden = true;
                    empty.hidden = false;
                    return;
                }
                days.forEach(function (d, i) {
                    var b = el('button', 'ac-day');
                    b.type = 'button';
                    b.setAttribute('role', 'option');
                    b.setAttribute('aria-label', d.long);
                    b.appendChild(el('span', 'ac-day-wd', d.wd));
                    b.appendChild(el('b', '', String(d.day)));
                    b.appendChild(el('span', 'ac-day-mo', d.mo));
                    b.addEventListener('click', function () { showTimes(d, b); });
                    daysEl.appendChild(b);
                    if (i === 0) { showTimes(d, b); }
                });
            }).catch(function () {
                pick.hidden = true;
                empty.hidden = false;
            });
        };

        box.querySelector('[data-bk-change]').addEventListener('click', function () {
            form.hidden = true;
            pick.hidden = false;
        });

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            if (busy || !chosen) { return; }
            var data = fields(form);
            if (data.name.length < 2 || !/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(data.email)) {
                msg.textContent = T.data;
                return;
            }
            busy = true;
            msg.textContent = T.sending;
            data.ts = chosen;
            data.lang = lang;
            post('atlas_booking_create', data).then(function (res) {
                busy = false;
                if (res && res.success) {
                    chosen = null;
                    pick.hidden = true;
                    form.hidden = true;
                    okBox.hidden = false;
                    okBox.querySelector('[data-bk-ok-when]').textContent = res.data.when || '';
                    okBox.scrollIntoView({ block: 'center' });
                    return;
                }
                msg.textContent = (res && res.data && res.data.message) || T.fail;
                if (res && res.data && res.data.reload) {
                    chosen = null;
                    form.hidden = true;
                    pick.hidden = false;
                    load();
                }
            }).catch(function () {
                busy = false;
                msg.textContent = T.fail;
            });
        });

        load();
    }

    /* ---------- Mensagem curta ---------- */
    var cf = document.querySelector('[data-atlas-contact]');
    if (cf && cfg.ajax_url) {
        var cl = cf.getAttribute('data-lang') === 'en' ? 'en' : 'pt';
        var cm = cf.querySelector('[data-ct-msg]');
        var sending = false;
        var C = cl === 'en'
            ? { sending: 'Sending…', ok: 'Message sent. We reply within 24 hours.', fail: 'We could not send it. Write to us by email.', data: 'Fill in the name, the email and the message.' }
            : { sending: 'A enviar…', ok: 'Mensagem enviada. Respondemos em 24 horas.', fail: 'Não foi possível enviar. Escreva-nos por email.', data: 'Preencha o nome, o email e a mensagem.' };
        cf.addEventListener('submit', function (e) {
            e.preventDefault();
            if (sending) { return; }
            var data = fields(cf);
            if (data.name.length < 2 || !/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(data.email) || data.message.length < 5) {
                cm.textContent = C.data;
                return;
            }
            sending = true;
            cm.textContent = C.sending;
            data.lang = cl;
            post('atlas_contact_send', data).then(function (res) {
                sending = false;
                if (res && res.success) {
                    cf.reset();
                    cm.textContent = C.ok;
                } else {
                    cm.textContent = (res && res.data && res.data.message) || C.fail;
                }
            }).catch(function () {
                sending = false;
                cm.textContent = C.fail;
            });
        });
    }
})();
