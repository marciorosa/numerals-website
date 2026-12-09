/* Build v2 — comportamento da interface. Sem dependências externas. */
(function () {
  'use strict';

  var $ = function (sel, root) { return (root || document).querySelector(sel); };
  var $$ = function (sel, root) { return Array.prototype.slice.call((root || document).querySelectorAll(sel)); };
  var meta = function (name) { var m = $('meta[name="' + name + '"]'); return m ? m.getAttribute('content') : ''; };
  var store = {
    get: function (k) { try { return window.localStorage.getItem(k); } catch (e) { return null; } },
    set: function (k, v) { try { window.localStorage.setItem(k, v); } catch (e) { /* sem armazenamento */ } }
  };

  // Tema: claro por padrão; o escuro fica guardado só neste navegador, se escolhido
  var theme = store.get('build-theme');
  if (theme === 'light' || theme === 'dark') { document.documentElement.setAttribute('data-theme', theme); }

  document.addEventListener('DOMContentLoaded', function () {
    var base = meta('app-base') || '/';
    var csrf = meta('csrf-token');

    $$('[data-theme-toggle]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        // Padrão é o tema claro; o escuro só vale quando escolhido aqui.
        var next = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
        document.documentElement.setAttribute('data-theme', next);
        store.set('build-theme', next);
      });
    });

    // Menu lateral no celular
    var toggle = $('[data-nav-toggle]');
    var closeNav = function () { document.body.classList.remove('nav-open'); if (toggle) { toggle.setAttribute('aria-expanded', 'false'); } };
    if (toggle) {
      toggle.addEventListener('click', function () {
        var open = document.body.classList.toggle('nav-open');
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      });
    }
    $$('[data-nav-close]').forEach(function (el) { el.addEventListener('click', closeNav); });
    document.addEventListener('keydown', function (ev) { if (ev.key === 'Escape') { closeNav(); } });

    $$('[data-dismiss]').forEach(function (b) { b.addEventListener('click', function () { b.parentNode.remove(); }); });

    // Relógio do login (como a tela antiga)
    var clock = $('[data-clock]');
    if (clock) {
      var tick = function () {
        var d = new Date();
        clock.textContent = d.toLocaleDateString('pt-BR', { weekday: 'long', day: '2-digit', month: 'long' }) + ' · ' + d.toLocaleTimeString('pt-BR');
      };
      tick(); setInterval(tick, 1000);
    }
    $$('[data-toggle-password]').forEach(function (b) {
      b.addEventListener('click', function () {
        var input = document.getElementById(b.getAttribute('data-toggle-password'));
        var show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        b.textContent = show ? 'Ocultar' : 'Mostrar';
        b.setAttribute('aria-label', show ? 'Ocultar senha' : 'Mostrar senha');
      });
    });

    // Filtro de período: ano + (ano inteiro | mês) preenchem as datas; editar as datas vira "Personalizado"
    $$('form[data-period]').forEach(function (form) {
      var year = $('[data-period-year]', form), month = $('[data-period-month]', form);
      var d1 = form.querySelector('[name=data1]'), d2 = form.querySelector('[name=data2]');
      var pad = function (n) { return (n < 10 ? '0' : '') + n; };
      var apply = function () {
        var y = parseInt(year.value, 10), m = month.value;
        if (m === 'ano') { d1.value = y + '-01-01'; d2.value = y + '-12-31'; return; }
        var mi = parseInt(m, 10);
        if (mi) { d1.value = y + '-' + pad(mi) + '-01'; d2.value = y + '-' + pad(mi) + '-' + pad(new Date(y, mi, 0).getDate()); return; }
        // Personalizado: troca só o ano das datas escolhidas
        var swap = function (v) {
          var mo = parseInt(v.slice(5, 7), 10), dd = Math.min(parseInt(v.slice(8, 10), 10), new Date(y, mo, 0).getDate());
          return y + '-' + pad(mo) + '-' + pad(dd);
        };
        if (d1.value) { d1.value = swap(d1.value); }
        if (d2.value) { d2.value = swap(d2.value); }
      };
      year.addEventListener('change', apply);
      month.addEventListener('change', apply);
      [d1, d2].forEach(function (el) { el.addEventListener('input', function () { month.value = ''; }); });
    });

    // Confirmações
    $$('[data-confirm]').forEach(function (b) {
      b.addEventListener('click', function (ev) { if (!window.confirm(b.getAttribute('data-confirm'))) { ev.preventDefault(); } });
    });
    $$('[data-confirm-delete]').forEach(function (b) {
      b.addEventListener('click', function (ev) {
        var n = $$('input[name="del[]"]:checked', b.form).length;
        if (n > 0 && !window.confirm('Excluir ' + n + ' registro(s) marcado(s)? Esta ação não pode ser desfeita.')) { ev.preventDefault(); }
      });
    });

    // Aviso ao sair com alterações não salvas
    $$('form[data-dirty-guard]').forEach(function (form) {
      var dirty = false;
      form.addEventListener('input', function () { dirty = true; });
      form.addEventListener('change', function () { dirty = true; });
      form.addEventListener('submit', function () { dirty = false; });
      window.addEventListener('beforeunload', function (ev) { if (dirty) { ev.preventDefault(); ev.returnValue = ''; } });
    });

    // Máscaras simples (dinheiro, CPF, CEP, telefone)
    var digits = function (s) { return (s || '').replace(/\D+/g, ''); };
    var masks = {
      money: function (v) {
        var d = digits(v); if (!d) { return ''; }
        d = d.replace(/^0+(?=\d{3})/, '');
        while (d.length < 3) { d = '0' + d; }
        var int = d.slice(0, -2), cents = d.slice(-2);
        int = int.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        return int + ',' + cents;
      },
      cpf: function (v) { var d = digits(v).slice(0, 11); return d.replace(/(\d{3})(\d)/, '$1.$2').replace(/(\d{3})(\d)/, '$1.$2').replace(/(\d{3})(\d{1,2})$/, '$1-$2'); },
      cep: function (v) { var d = digits(v).slice(0, 8); return d.replace(/(\d{5})(\d)/, '$1-$2'); },
      phone: function (v) {
        var d = digits(v).slice(0, 11);
        if (d.length <= 10) { return d.replace(/(\d{2})(\d)/, '($1) $2').replace(/(\d{4})(\d)/, '$1-$2'); }
        return d.replace(/(\d{2})(\d)/, '($1) $2').replace(/(\d{5})(\d)/, '$1-$2');
      }
    };
    $$('input[data-mask]').forEach(function (input) {
      var fn = masks[input.getAttribute('data-mask')]; if (!fn) { return; }
      // Valores antigos já gravados (ex.: "1699") só são formatados quando editados.
      input.addEventListener('input', function () { input.value = fn(input.value); });
    });

    // Estado → cidades
    $$('select[data-estado]').forEach(function (est) {
      var cid = document.getElementById(est.getAttribute('data-estado'));
      if (!cid) { return; }
      est.addEventListener('change', function () {
        cid.innerHTML = '<option value="">Carregando…</option>';
        fetch(base + 'brazil/inc/cidades.php?estado=' + encodeURIComponent(est.value), { credentials: 'same-origin' })
          .then(function (r) { return r.json(); })
          .then(function (list) {
            cid.innerHTML = '<option value="">Selecione</option>';
            (list || []).forEach(function (c) {
              var o = document.createElement('option'); o.value = c.codigo; o.textContent = c.descricao; cid.appendChild(o);
            });
          })
          .catch(function () { cid.innerHTML = '<option value="">Erro ao carregar cidades</option>'; });
      });
    });

    // Upload de arquivos
    $$('input[data-upload-input]').forEach(function (file) {
      var targetId = file.getAttribute('data-upload-input');
      var target = document.getElementById(targetId);
      var status = $('[data-upload-status="' + targetId + '"]');
      var preview = $('[data-preview="' + targetId + '"]');
      file.addEventListener('change', function () {
        if (!file.files || !file.files[0]) { return; }
        var fd = new FormData();
        fd.append('files[]', file.files[0]);
        fd.append('kind', file.getAttribute('data-kind') || 'file');
        if (status) { status.textContent = 'Enviando ' + file.files[0].name + '…'; }
        fetch(base + 'brazil/server/php/index.php', { method: 'POST', body: fd, credentials: 'same-origin', headers: { 'X-CSRF-Token': csrf } })
          .then(function (r) { return r.json(); })
          .then(function (res) {
            if (res && res.files && res.files[0]) {
              target.value = res.files[0].name;
              target.dispatchEvent(new Event('change', { bubbles: true }));
              if (status) { status.textContent = 'Arquivo enviado: ' + res.files[0].name; }
              if (preview) { preview.innerHTML = ''; var img = new Image(); img.alt = ''; img.src = res.files[0].url; preview.appendChild(img); }
            } else if (status) { status.textContent = (res && res.error) || 'Falha no envio.'; }
          })
          .catch(function () { if (status) { status.textContent = 'Falha no envio.'; } })
          .then(function () { file.value = ''; });
      });
    });

    // Editor de texto rico simples (HTML), com modo código-fonte
    $$('[data-editor]').forEach(function (ed) {
      var area = $('.editor-area', ed);
      var src = $('.editor-source', ed);
      area.innerHTML = src.value;
      ed.setAttribute('data-ready', '');
      var sync = function () { if (ed.getAttribute('data-mode') !== 'source') { src.value = area.innerHTML; } };
      area.addEventListener('input', function () { sync(); src.dispatchEvent(new Event('input', { bubbles: true })); });
      $$('.ed-btn', ed).forEach(function (b) {
        b.addEventListener('mousedown', function (ev) { ev.preventDefault(); });
        b.addEventListener('click', function () {
          var cmd = b.getAttribute('data-cmd');
          if (cmd === 'source') {
            var toSource = ed.getAttribute('data-mode') !== 'source';
            if (toSource) { src.value = area.innerHTML; ed.setAttribute('data-mode', 'source'); src.focus(); }
            else { area.innerHTML = src.value; ed.removeAttribute('data-mode'); area.focus(); }
            b.setAttribute('aria-pressed', toSource ? 'true' : 'false');
            return;
          }
          area.focus();
          if (cmd === 'h2' || cmd === 'h3' || cmd === 'p') { document.execCommand('formatBlock', false, cmd); }
          else if (cmd === 'createLink') {
            var u = window.prompt('Endereço do link (https://…):', 'https://');
            if (u && /^(https?:|mailto:|\/)/i.test(u)) { document.execCommand('createLink', false, u); }
          } else { document.execCommand(cmd, false, null); }
          sync();
        });
      });
      if (ed.closest('form')) { ed.closest('form').addEventListener('submit', sync); }
    });

    // Copiar link (links do checkout em Produtos)
    $$('[data-copy]').forEach(function (b) {
      b.addEventListener('click', function () {
        var txt = b.getAttribute('data-copy');
        var done = function () { var old = b.innerHTML; b.textContent = 'Copiado!'; setTimeout(function () { b.innerHTML = old; }, 1500); };
        if (navigator.clipboard && window.isSecureContext) { navigator.clipboard.writeText(txt).then(done, function () { window.prompt('Copie o link:', txt); }); }
        else { window.prompt('Copie o link:', txt); }
      });
    });

    // Envio de campanha em lotes: reenvia o formulário sozinho até terminar
    var auto = $('form[data-autosubmit]');
    if (auto) {
      var timer = setTimeout(function () { auto.submit(); }, parseInt(auto.getAttribute('data-autosubmit'), 10) || 2400);
      var stop = $('[data-autosubmit-stop]');
      if (stop) {
        stop.addEventListener('click', function () {
          clearTimeout(timer); stop.remove();
          var st = $('[data-autosubmit-status]'); if (st) { st.textContent = 'Envio pausado. Clique em "Disparar campanha" para continuar.'; }
        });
      }
    }
  });
})();
