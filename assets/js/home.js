/**
 * Página inicial — análise gratuita do site e pedido manual.
 * A análise fala com admin-ajax.php (inc/analysis.php); sem JavaScript, o
 * pedido manual segue por admin-post.php e funciona na mesma.
 */
(function () {
    'use strict';

    var cfg = window.atlas_theme_ajax;
    if (!window.fetch || !cfg) {
        return;
    }
    var en = document.documentElement.lang.toLowerCase().indexOf('en') === 0;
    var T = en ? {
        sending: 'Sending…', queued: 'In the queue…', running: 'Analysing your website. It takes about a minute.',
        dados: 'Check the website address.', limite: 'Too many requests. Try again in an hour or write to us directly.',
        erro: 'We could not finish it. Try again or write to us directly.', falhou: 'We could not read that website. Check the address.',
        done: 'Done. This is how your website is doing.', yours: 'Your website', more: ' more points in the full list.', none: 'No problems found in what we checked.',
        mailOk: 'Sent. Check your inbox.', mailErr: 'We could not send it. Check the email address.',
        okManual: 'Request received. We will reply within 24 hours.', dadosManual: 'Check the website address and the email.',
        mobile: 'Speed on mobile', pages: 'Pages read', partial: 'We could only read a few pages of this site, so this analysis is partial.', unmeasured: 'Not measured here: ', note24: 'That is what our note within 24 hours covers.', noSerious: 'We found no serious problems. The points below are improvements.'
    } : {
        sending: 'A enviar…', queued: 'Na fila…', running: 'A analisar o seu site. Demora cerca de um minuto.',
        dados: 'Confirme o endereço do site.', limite: 'Demasiados pedidos. Tente daqui a uma hora ou escreva-nos diretamente.',
        erro: 'Não foi possível terminar. Tente de novo ou escreva-nos diretamente.', falhou: 'Não conseguimos ler esse site. Confirme o endereço.',
        done: 'Pronto. É assim que está o seu site.', yours: 'O seu site', more: ' pontos a mais na lista completa.', none: 'Não encontrámos problemas no que verificámos.',
        mailOk: 'Enviado. Veja a sua caixa de correio.', mailErr: 'Não foi possível enviar. Confirme o email.',
        okManual: 'Pedido recebido. Respondemos em 24 horas.', dadosManual: 'Confirme o endereço do site e o email.',
        mobile: 'Velocidade no telemóvel', pages: 'Páginas lidas', partial: 'Só conseguimos ler poucas páginas deste site, por isso esta análise é parcial.', unmeasured: 'Não medido aqui: ', note24: 'É o que vem na nossa nota em 24 horas.', noSerious: 'Não encontrámos problemas graves. Os pontos abaixo são melhorias.'
    };

    function post(action, data) {
        var body = new URLSearchParams(data);
        body.set('action', action);
        body.set('nonce', cfg.nonce);
        return fetch(cfg.ajax_url, { method: 'POST', credentials: 'same-origin', body: body }).then(function (r) { return r.json(); });
    }
    function say(el, message, state) {
        if (el) { el.textContent = message; el.setAttribute('data-state', state || ''); }
    }
    function el(tag, cls, text) {
        var n = document.createElement(tag);
        if (cls) { n.className = cls; }
        n.textContent = text || '';
        return n;
    }

    /* ---------- Análise automática ---------- */
    var form = document.querySelector('[data-atlas-analise]');
    var card = document.querySelector('[data-atlas-result]');
    if (form && card) {
        var status = document.querySelector('[data-atlas-status]');
        var button = form.querySelector('button');
        var report = card.querySelector('[data-atlas-report]');
        var job = '';

        var show = function (r) {
            card.querySelector('[data-r-domain]').textContent = r.domain;
            card.querySelector('[data-r-tag]').textContent = T.yours;
            card.querySelector('[data-r-grade]').textContent = r.grade;
            card.querySelector('[data-r-score]').textContent = r.score + ' / 100';
            var list = card.querySelector('[data-r-list]');
            list.textContent = '';
            r.top.forEach(function (p) {
                var row = el('div', 'ah-prob');
                row.appendChild(el('em', 'sev-' + p.severity, p.label));
                row.appendChild(el('strong', '', p.title));
                if (p.detail) { row.appendChild(el('span', '', p.detail)); }
                list.appendChild(row);
            });
            var facts = card.querySelector('[data-r-facts]');
            if (facts) {
                facts.textContent = '';
                var fact = function (label, value, cls) {
                    var li = el('li');
                    li.appendChild(el('span', '', label));
                    li.appendChild(el('b', cls || '', value));
                    facts.appendChild(li);
                };
                if (r.mobile !== null && r.mobile !== undefined) {
                    fact(T.mobile, r.mobile + ' / 100', r.mobile < 50 ? 'sev-high' : (r.mobile < 90 ? 'sev-medium' : ''));
                }
                fact(T.pages, String(r.pages));
                if (r.pages < 5) { facts.appendChild(el('li', 'ah-facts-note', T.partial)); }
                if (r.unmeasured && r.unmeasured.length) { facts.appendChild(el('li', 'ah-facts-note', T.unmeasured + r.unmeasured.join(', ').toLowerCase() + '. ' + T.note24)); }
                if (r.total && !r.serious) { facts.appendChild(el('li', 'ah-facts-note', T.noSerious)); }
            }
            var rest = r.total - r.top.length;
            card.querySelector('[data-r-more]').textContent = r.total ? (rest > 0 ? '+ ' + rest + T.more : '') : T.none;
            card.removeAttribute('data-state');
            if (report && r.total) { report.hidden = false; }
        };

        var poll = function (tries) {
            if (tries > 80) { say(status, T.erro, 'erro'); button.disabled = false; card.removeAttribute('data-state'); return; }
            fetch(cfg.ajax_url + '?action=atlas_analise_status&job=' + job, { credentials: 'same-origin' })
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    var d = res.data || {};
                    if (res.success && d.status === 'done' && d.result) {
                        show(d.result); say(status, T.done, 'ok'); button.disabled = false;
                    } else if (res.success && d.status === 'failed') {
                        say(status, T.falhou, 'erro'); button.disabled = false; card.removeAttribute('data-state');
                    } else if (!res.success && d.code === 'dados') {
                        say(status, T.erro, 'erro'); button.disabled = false; card.removeAttribute('data-state');
                    } else {
                        say(status, d.status === 'queued' ? T.queued : ((!en && d.stage) || T.running), '');
                        setTimeout(function () { poll(tries + 1); }, 3000);
                    }
                })
                .catch(function () { setTimeout(function () { poll(tries + 1); }, 5000); });
        };

        var start = function () {
            button.disabled = true;
            if (report) { report.hidden = true; }
            say(status, T.sending, '');
            card.setAttribute('data-state', 'loading');
            post('atlas_analise_start', new FormData(form)).then(function (res) {
                if (res.success && res.data.job) {
                    job = res.data.job; say(status, T.running, ''); poll(0);
                } else {
                    say(status, T[(res.data || {}).code] || T.erro, 'erro'); button.disabled = false; card.removeAttribute('data-state');
                }
            }).catch(function () { say(status, T.erro, 'erro'); button.disabled = false; card.removeAttribute('data-state'); });
        };

        form.addEventListener('submit', function (e) { e.preventDefault(); start(); });

        // O campo da abertura leva o endereço para aqui e arranca a análise.
        var opener = document.querySelector('[data-atlas-analise-open]');
        if (opener) {
            opener.addEventListener('submit', function (e) {
                e.preventDefault();
                form.querySelector('[name="site"]').value = opener.querySelector('[name="site"]').value;
                document.getElementById('analise').scrollIntoView({ behavior: 'smooth' });
                start();
            });
        }

        if (report) {
            var rs = report.querySelector('[data-atlas-report-status]');
            report.addEventListener('submit', function (e) {
                e.preventDefault();
                var b = report.querySelector('button');
                b.disabled = true; say(rs, T.sending, '');
                post('atlas_analise_report', { job: job, email: report.querySelector('[name="email"]').value }).then(function (res) {
                    say(rs, res.success ? T.mailOk : T.mailErr, res.success ? 'ok' : 'erro');
                    b.disabled = res.success;
                }).catch(function () { say(rs, T.mailErr, 'erro'); b.disabled = false; });
            });
        }
    }

    /* ---------- Pedido manual (enquanto o motor não está ligado) ---------- */
    var manual = document.querySelector('[data-atlas-diagnostico]');
    if (manual) {
        var ms = manual.querySelector('[data-atlas-status]');
        var mb = manual.querySelector('button[type="submit"]');
        manual.addEventListener('submit', function (e) {
            e.preventDefault();
            mb.disabled = true; say(ms, T.sending, '');
            var data = new FormData(manual);
            data.set('action', 'atlas_diagnostico');
            fetch(cfg.ajax_url, { method: 'POST', credentials: 'same-origin', body: data })
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    if (res.success) { say(ms, T.okManual, 'ok'); manual.reset(); }
                    else { var c = (res.data || {}).code; say(ms, c === 'dados' ? T.dadosManual : (T[c] || T.erro), 'erro'); }
                    mb.disabled = false;
                })
                .catch(function () { say(ms, T.erro, 'erro'); mb.disabled = false; });
        });
    }
})();
