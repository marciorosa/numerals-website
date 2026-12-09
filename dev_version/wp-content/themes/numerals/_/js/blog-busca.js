/*
 * Numerals — busca do blog (lupa)
 * - Clique na lupa abre o campo; Esc ou clique fora fecha.
 * - Na lista do blog, filtra os posts enquanto digita (título, categoria e resumo, sem diferenciar acentos).
 * - Em outras páginas (post aberto), a busca leva para /blog/?s=termo, que já abre filtrado.
 * - Funciona com a navegação AJAX do site.
 */
(function () {
  'use strict';

  var ATIVO = 'c-blog-header__search-form--active';

  function normalizar(t) {
    t = (t || '').toLowerCase();
    return t.normalize ? t.normalize('NFD').replace(/[̀-ͯ]/g, '') : t;
  }

  function iniciar() {
    var gatilho = document.getElementById('blog-header-search-trigger');
    var caixa = document.getElementById('blog-header-search');
    if (!gatilho || !caixa || gatilho.getAttribute('data-busca-ok')) return;
    gatilho.setAttribute('data-busca-ok', '1');

    var form = caixa.querySelector('form');
    var campo = document.getElementById('blog-header-search-input');
    if (!form || !campo) return;

    form.setAttribute('action', location.origin + '/blog/');
    campo.setAttribute('placeholder', 'buscar no blog');

    function abrir() {
      caixa.classList.add(ATIVO);
      setTimeout(function () { campo.focus(); }, 60);
    }
    function fechar() { caixa.classList.remove(ATIVO); }

    gatilho.addEventListener('click', function (e) {
      e.preventDefault();
      if (caixa.classList.contains(ATIVO)) fechar(); else abrir();
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') fechar();
    });
    document.addEventListener('click', function (e) {
      if (!caixa.contains(e.target) && !gatilho.contains(e.target)) fechar();
    });

    var posts = document.querySelectorAll('.c-posts__post');
    if (!posts.length) return; // página de post: o formulário envia para /blog/?s=

    var lista = document.querySelector('.c-posts__list') || posts[0].parentNode;
    var aviso = document.createElement('p');
    aviso.className = 'busca-vazia';
    aviso.style.cssText = 'display:none;padding:40px 0;font-size:20px;';
    lista.appendChild(aviso);

    function filtrar(termo) {
      var q = normalizar(termo).trim();
      var achados = 0;
      for (var i = 0; i < posts.length; i++) {
        var ok = !q || normalizar(posts[i].textContent).indexOf(q) > -1;
        posts[i].style.display = ok ? '' : 'none';
        if (ok) achados++;
      }
      if (q && !achados) {
        aviso.textContent = 'Nenhum post encontrado para "' + termo.trim() + '".';
        aviso.style.display = '';
      } else {
        aviso.style.display = 'none';
      }
    }

    campo.addEventListener('input', function () { filtrar(campo.value); });
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      filtrar(campo.value);
      fechar();
    });

    var inicial = new URLSearchParams(location.search).get('s');
    if (inicial) { campo.value = inicial; filtrar(inicial); }
  }

  iniciar();
  if ('MutationObserver' in window) {
    var espera;
    new MutationObserver(function () {
      clearTimeout(espera);
      espera = setTimeout(iniciar, 150);
    }).observe(document.body, { childList: true, subtree: true });
  }
})();
