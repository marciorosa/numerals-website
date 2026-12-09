/*
 * Numerals — animações dos cabeçalhos (linhas finas pretas sobre branco)
 *
 * Uma cena por página, escolhida pelo endereço:
 *   home        → órbitas em torno de um núcleo (ativos e tokens)
 *   solutions   → rede de nós com pulsos percorrendo as ligações (blockchain)
 *   process     → camadas com dados subindo (trocado com whitelabel, a pedido)
 *   about-us    → globo de pontos com os escritórios (empresa)
 *   contact     → globo em linhas com arcos ligando as cidades (contato)
 *   careers     → grade de pontos que reage ao mouse (carreira)
 *   whitelabel  → etapas desenhadas em sequência (trocado com process, a pedido)
 *   custom / development → módulos de software se montando (serviços)
 *   demais      → ondas de linhas
 *
 * - Desenho próprio em canvas, sem bibliotecas.
 * - Respeita "reduzir movimento" do sistema (mostra um quadro parado).
 * - Pausa quando o cabeçalho sai da tela.
 * - Funciona com a navegação AJAX do site (reinicia quando a página muda).
 * - Para desligar tudo, remova a linha que carrega este arquivo em inc/footer.php.
 */
(function () {
  'use strict';

  var PRETO = '0, 0, 0';
  var reduzir = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---------- utilitários ---------- */

  function rgba(a) { return 'rgba(' + PRETO + ',' + Math.max(0, Math.min(1, a)).toFixed(3) + ')'; }

  // Gira um ponto 3D em torno dos eixos X, Y e Z.
  function girar(p, ax, ay, az) {
    var x = p[0], y = p[1], z = p[2], c, s, t;
    if (ax) { c = Math.cos(ax); s = Math.sin(ax); t = y * c - z * s; z = y * s + z * c; y = t; }
    if (ay) { c = Math.cos(ay); s = Math.sin(ay); t = x * c + z * s; z = -x * s + z * c; x = t; }
    if (az) { c = Math.cos(az); s = Math.sin(az); t = x * c - y * s; y = x * s + y * c; x = t; }
    return [x, y, z];
  }

  function linha(ctx, a, b, alfa, largura, tracejado) {
    ctx.beginPath();
    ctx.moveTo(a.x, a.y);
    ctx.lineTo(b.x, b.y);
    ctx.strokeStyle = rgba(alfa);
    ctx.lineWidth = largura || 0.7;
    if (tracejado) ctx.setLineDash([4, 4]);
    ctx.stroke();
    if (tracejado) ctx.setLineDash([]);
  }

  // Nó: círculo branco com contorno preto (ou cheio).
  function no(ctx, x, y, r, cheio, alfa) {
    ctx.beginPath();
    ctx.arc(x, y, r, 0, Math.PI * 2);
    ctx.fillStyle = cheio ? rgba(alfa == null ? 1 : alfa) : '#ffffff';
    ctx.fill();
    ctx.lineWidth = 0.9;
    ctx.strokeStyle = rgba(alfa == null ? 1 : alfa);
    ctx.stroke();
  }

  // Desenha uma curva 3D fechada ou aberta, com transparência pela profundidade.
  function curva3d(ctx, pts, proj, tracejada) {
    var ant = null;
    for (var k = 0; k < pts.length; k++) {
      var p = proj(pts[k]);
      if (ant && (!tracejada || (k % 6) < 3)) {
        var prof = ((p.z + ant.z) / 2 + 1) / 2; // 0 = fundo, 1 = frente
        linha(ctx, ant, p, 0.25 + prof * 0.65, 0.7);
      }
      ant = p;
    }
  }

  /* ---------- cenas ---------- */

  var CENAS = {};

  // HOME — órbitas em torno de um núcleo
  CENAS.orbitas = function (ctx, v, t) {
    var ORB = [
      { r: 1.00, incl: 1.25, giro: 0.00, vel: 0.22, ativos: 1, cheio: true },
      { r: 1.00, incl: 0.95, giro: 1.05, vel: -0.18, ativos: 1 },
      { r: 1.00, incl: 1.45, giro: 2.10, vel: 0.15, ativos: 1 },
      { r: 0.62, incl: 0.35, giro: 0.40, vel: 0.35, ativos: 2 },
      { r: 1.32, incl: 1.48, giro: 0.20, vel: -0.10, ativos: 1, tracejada: true },
      { r: 0.38, incl: 1.05, giro: 2.60, vel: 0.50, ativos: 1 }
    ];
    var R = v.R, angY = t * 0.00006 + v.my * 0.35, nos = [];
    function proj(p, o) {
      var q = girar(p, o.incl, 0, o.giro);
      q = girar(q, v.mx * 0.25, angY, 0);
      return { x: v.cx + q[0] * R, y: v.cy + q[1] * R, z: q[2] / o.r };
    }
    ORB.forEach(function (o, i) {
      var pts = [], passos = Math.round(160 * o.r) + 60;
      for (var k = 0; k <= passos; k++) {
        var a = k / passos * Math.PI * 2;
        pts.push([Math.cos(a) * o.r, 0, Math.sin(a) * o.r]);
      }
      curva3d(ctx, pts, function (p) { return proj(p, o); }, o.tracejada);
      for (k = 0; k < o.ativos; k++) {
        var ang = k / o.ativos * Math.PI * 2 + i + t * 0.001 * o.vel;
        var p = proj([Math.cos(ang) * o.r, 0, Math.sin(ang) * o.r], o);
        nos.push({ x: p.x, y: p.y, z: p.z, cheio: o.cheio && k === 0 });
      }
    });
    nos.sort(function (a, b) { return a.z - b.z; });
    nos.forEach(function (n) { no(ctx, n.x, n.y, 7.5, n.cheio); });
    no(ctx, v.cx, v.cy, 7.5, false);
    no(ctx, v.cx, v.cy, 2, true);
  };

  // SOLUÇÕES — rede de nós (blockchain) com pulsos nas ligações
  var REDE = null;
  CENAS.rede = function (ctx, v, t) {
    if (!REDE) {
      var n = 34, pts = [], arestas = [], i, j;
      for (i = 0; i < n; i++) { // pontos distribuídos numa esfera
        var y = 1 - (i / (n - 1)) * 2, r = Math.sqrt(1 - y * y), th = i * 2.399963;
        pts.push([Math.cos(th) * r, y, Math.sin(th) * r]);
      }
      for (i = 0; i < n; i++) for (j = i + 1; j < n; j++) {
        var dx = pts[i][0] - pts[j][0], dy = pts[i][1] - pts[j][1], dz = pts[i][2] - pts[j][2];
        if (dx * dx + dy * dy + dz * dz < 0.42) arestas.push([i, j]);
      }
      REDE = { pts: pts, arestas: arestas };
    }
    var R = v.R * 1.05, ay = t * 0.00008 + v.my * 0.4, ax = 0.35 + v.mx * 0.25;
    var P = REDE.pts.map(function (p) {
      var q = girar(p, ax, ay, 0);
      return { x: v.cx + q[0] * R, y: v.cy + q[1] * R, z: q[2] };
    });
    REDE.arestas.forEach(function (a, k) {
      var A = P[a[0]], B = P[a[1]], prof = ((A.z + B.z) / 2 + 1) / 2;
      linha(ctx, A, B, 0.18 + prof * 0.6, 0.7, k % 9 === 0);
      if (k % 5 === 0) { // pulso viajando pela ligação
        var f = ((t * 0.0004 + k * 0.137) % 1);
        no(ctx, A.x + (B.x - A.x) * f, A.y + (B.y - A.y) * f, 1.8, true, 0.3 + prof * 0.7);
      }
    });
    P.map(function (p, i) { return { p: p, i: i }; })
      .sort(function (a, b) { return a.p.z - b.p.z; })
      .forEach(function (o) {
        var prof = (o.p.z + 1) / 2;
        if (o.i % 7 === 0) no(ctx, o.p.x, o.p.y, 3 + prof * 3, true, 0.4 + prof * 0.6);
        else no(ctx, o.p.x, o.p.y, 2.5 + prof * 3.5, false, 0.4 + prof * 0.6);
      });
  };

  // PROCESSO — etapas desenhadas em sequência ao longo de uma linha
  CENAS.processo = function (ctx, v, t) {
    var etapas = 5, ciclo = 9000, f = (t % ciclo) / ciclo;
    var larg = Math.min(v.larg * 0.86, v.R * 5.2), r = larg / etapas / 2;
    var x0 = v.cx - larg / 2, y = v.cy + v.mx * 10;
    // linha-guia tracejada
    linha(ctx, { x: x0 - 20, y: y }, { x: x0 + larg + 20, y: y }, 0.45, 0.7, true);
    for (var i = 0; i < etapas; i++) {
      var cx = x0 + r + i * r * 2;
      // círculo de referência tracejado
      ctx.beginPath();
      ctx.arc(cx, y, r, 0, Math.PI * 2);
      ctx.setLineDash([3, 5]);
      ctx.strokeStyle = rgba(0.25);
      ctx.lineWidth = 0.7;
      ctx.stroke();
      ctx.setLineDash([]);
      // desenho progressivo da etapa
      var p = Math.max(0, Math.min(1, (f * 1.35 - i * 0.16) / 0.22));
      if (f > 0.9) p *= (1 - (f - 0.9) / 0.1); // recolhe no fim do ciclo
      if (p > 0) {
        ctx.beginPath();
        var ini = i % 2 ? 0 : Math.PI;
        ctx.arc(cx, y, r, ini, ini + p * Math.PI * 2 * (i % 2 ? 1 : -1), i % 2 === 0);
        ctx.strokeStyle = rgba(0.9);
        ctx.lineWidth = 0.9;
        ctx.stroke();
      }
      no(ctx, cx - r, y, 4, p >= 1, 1);
    }
    no(ctx, x0 + larg, y, 4, f > 0.75 && f <= 0.9, 1);
    // marcador percorrendo a linha
    var mx = x0 + Math.min(1, f * 1.15) * larg;
    no(ctx, mx, y, 7.5, false);
  };

  // Globo (EMPRESA e CONTATO)
  var CIDADES = [ // [latitude, longitude] dos escritórios
    [-23.55, -46.63], [51.51, -0.13], [40.42, -3.70], [37.57, 126.98], [32.08, 34.78], [52.23, 21.01]
  ];
  function ponto(lat, lon) {
    var la = lat * Math.PI / 180, lo = lon * Math.PI / 180;
    return [Math.cos(la) * Math.sin(lo), -Math.sin(la), Math.cos(la) * Math.cos(lo)];
  }
  var PONTOS_GLOBO = null;
  function globo(ctx, v, t, modo) {
    var R = v.R * 1.1, ay = t * 0.00007 + v.my * 0.5 + 0.6, ax = -0.35 + v.mx * 0.2;
    function proj(p) { var q = girar(p, 0, ay, 0); q = girar(q, ax, 0, 0); return { x: v.cx + q[0] * R, y: v.cy + q[1] * R, z: q[2] }; }
    var i, k, pts;
    // contorno
    ctx.beginPath(); ctx.arc(v.cx, v.cy, R, 0, Math.PI * 2);
    ctx.strokeStyle = rgba(0.85); ctx.lineWidth = 0.8; ctx.stroke();

    if (modo === 'pontos') {
      if (!PONTOS_GLOBO) {
        PONTOS_GLOBO = [];
        var n = 900;
        for (i = 0; i < n; i++) {
          var y = 1 - (i / (n - 1)) * 2, r = Math.sqrt(1 - y * y), th = i * 2.399963;
          PONTOS_GLOBO.push([Math.cos(th) * r, y, Math.sin(th) * r]);
        }
      }
      PONTOS_GLOBO.forEach(function (p) {
        var q = proj(p);
        if (q.z < -0.15) return;
        var tam = 0.6 + (q.z + 1) * 0.5;
        ctx.fillStyle = rgba(0.15 + (q.z + 1) / 2 * 0.6);
        ctx.fillRect(q.x - tam / 2, q.y - tam / 2, tam, tam);
      });
    } else {
      for (i = 0; i < 6; i++) { // meridianos
        pts = [];
        for (k = 0; k <= 80; k++) pts.push(ponto(-90 + k * 180 / 80, i * 30));
        curva3d(ctx, pts, proj, false);
      }
      for (i = -2; i <= 2; i++) { // paralelos
        pts = [];
        for (k = 0; k <= 120; k++) pts.push(ponto(i * 30, -180 + k * 3));
        curva3d(ctx, pts, proj, i === 0);
      }
    }

    // arcos ligando São Paulo às outras cidades (desenhados aos poucos)
    var base = ponto(CIDADES[0][0], CIDADES[0][1]);
    for (i = 1; i < CIDADES.length; i++) {
      var alvo = ponto(CIDADES[i][0], CIDADES[i][1]);
      var prog = Math.min(1, ((t * 0.00025 + i * 0.18) % 1.4));
      pts = [];
      var passos = 40;
      for (k = 0; k <= Math.round(passos * prog); k++) {
        var f = k / passos, alt = 1 + Math.sin(f * Math.PI) * 0.25;
        var x = base[0] + (alvo[0] - base[0]) * f, y2 = base[1] + (alvo[1] - base[1]) * f, z = base[2] + (alvo[2] - base[2]) * f;
        var m = Math.sqrt(x * x + y2 * y2 + z * z) || 1;
        pts.push([x / m * alt, y2 / m * alt, z / m * alt]);
      }
      if (pts.length > 1) curva3d(ctx, pts, proj, modo === 'pontos');
    }
    CIDADES.forEach(function (c, j) {
      var q = proj(ponto(c[0], c[1]));
      if (q.z > -0.1) no(ctx, q.x, q.y, j === 0 ? 5 : 4.5, j === 0, 0.5 + (q.z + 1) / 4);
    });
  }
  CENAS.globoPontos = function (ctx, v, t) { globo(ctx, v, t, 'pontos'); };
  CENAS.globoLinhas = function (ctx, v, t) { globo(ctx, v, t, 'linhas'); };

  // CARREIRA — grade de pontos que se afasta do mouse e ondula
  CENAS.grade = function (ctx, v, t) {
    var passo = 24, mx = v.px, my = v.py, raio = 140;
    var cols = Math.ceil(v.larg / passo) + 1, lins = Math.ceil(v.alt / passo) + 1;
    for (var i = 0; i < cols; i++) for (var j = 0; j < lins; j++) {
      var x = i * passo, y = j * passo;
      y += Math.sin(t * 0.0012 + i * 0.35 + j * 0.2) * 2.5;
      var dx = x - mx, dy = y - my, d = Math.sqrt(dx * dx + dy * dy);
      if (d < raio && d > 0) { var k = (1 - d / raio) * 26; x += dx / d * k; y += dy / d * k; }
      var perto = d < raio ? 1 - d / raio : 0;
      if ((i * 7 + j * 3) % 29 === 0) no(ctx, x, y, 3.5 + perto * 3, false, 0.6 + perto * 0.4);
      else {
        var tam = 1.1 + perto * 1.4;
        ctx.fillStyle = rgba(0.35 + perto * 0.6);
        ctx.fillRect(x - tam / 2, y - tam / 2, tam, tam);
      }
    }
  };

  // WHITELABEL (Banco Digital BaaS) — camadas da plataforma com transações subindo
  CENAS.camadas = function (ctx, v, t) {
    var L = v.R * 1.15, n = 4, gap = v.R * 0.42;
    var ay = 0.78 + t * 0.00008 + v.my * 0.4, ax = 0.62 + v.mx * 0.15;
    function proj(p) { var q = girar(p, 0, ay, 0); q = girar(q, ax, 0, 0); return { x: v.cx + q[0], y: v.cy + q[1], z: q[2] / L }; }
    var cantos = [[-1, -1], [1, -1], [1, 1], [-1, 1]], i, k;
    for (i = 0; i < n; i++) {
      var y = (i - (n - 1) / 2) * gap, P = [];
      for (k = 0; k < 4; k++) P.push(proj([cantos[k][0] * L / 2, -y, cantos[k][1] * L / 2]));
      for (k = 0; k < 4; k++) {
        var a = P[k], b = P[(k + 1) % 4];
        linha(ctx, a, b, 0.3 + ((a.z + b.z) / 2 + 1) / 2 * 0.6, 0.8, i === 0);
      }
      // grade interna da camada do meio
      if (i === 1 || i === 2) for (k = 1; k < 4; k++) {
        var f = k / 4 - 0.5;
        linha(ctx, proj([f * L, -y, -L / 2]), proj([f * L, -y, L / 2]), 0.15, 0.6);
      }
    }
    // ligações verticais nos cantos
    for (k = 0; k < 4; k++) {
      var topo = proj([cantos[k][0] * L / 2, (n - 1) / 2 * gap, cantos[k][1] * L / 2]);
      var base = proj([cantos[k][0] * L / 2, -(n - 1) / 2 * gap, cantos[k][1] * L / 2]);
      linha(ctx, topo, base, 0.25, 0.6, true);
    }
    // transações subindo pelas camadas
    for (k = 0; k < 5; k++) {
      var f2 = (t * 0.00025 + k * 0.2) % 1;
      var px = Math.sin(k * 2.1) * L * 0.3, pz = Math.cos(k * 1.7) * L * 0.3;
      var p = proj([px, (0.5 - f2) * (n - 1) * gap, pz]);
      no(ctx, p.x, p.y, k === 0 ? 4.5 : 5, k === 0, 0.5 + (p.z + 1) / 4);
    }
  };

  // SERVIÇOS (desenvolvimento) — módulos de software se montando num bloco
  CENAS.modulos = function (ctx, v, t) {
    var s = v.R * 0.42, ay = 0.6 + t * 0.00009 + v.my * 0.4, ax = 0.5 + v.mx * 0.2;
    var abre = (Math.sin(t * 0.0006) + 1) / 2; // 0 = montado, 1 = afastado
    var arestas = [[0, 1], [1, 2], [2, 3], [3, 0], [4, 5], [5, 6], [6, 7], [7, 4], [0, 4], [1, 5], [2, 6], [3, 7]];
    var V = [[-1, -1, -1], [1, -1, -1], [1, 1, -1], [-1, 1, -1], [-1, -1, 1], [1, -1, 1], [1, 1, 1], [-1, 1, 1]];
    var cubos = [];
    for (var i = -1; i <= 1; i++) for (var j = -1; j <= 1; j++) for (var k = -1; k <= 1; k++) {
      if ((i + j + k + 3) % 2 && !(i === 0 && j === 0 && k === 0)) continue; // bloco vazado
      var esp = s * (1 + abre * 0.5);
      cubos.push({ c: [i * esp, j * esp, k * esp], destaque: i === 1 && j === -1 && k === 1 });
    }
    function proj(p) { var q = girar(p, ax, ay, 0); return { x: v.cx + q[0], y: v.cy + q[1], z: q[2] / (s * 3) }; }
    cubos.forEach(function (cb) {
      var P = V.map(function (d) { return proj([cb.c[0] + d[0] * s * 0.42, cb.c[1] + d[1] * s * 0.42, cb.c[2] + d[2] * s * 0.42]); });
      arestas.forEach(function (a) {
        var A = P[a[0]], B = P[a[1]];
        linha(ctx, A, B, 0.2 + ((A.z + B.z) / 2 + 1) / 2 * 0.65, 0.7);
      });
      if (cb.destaque) { var c = proj(cb.c); no(ctx, c.x, c.y, 5, true); }
    });
    var centro = proj([0, 0, 0]);
    no(ctx, centro.x, centro.y, 7.5, false);
  };

  // DEMAIS PÁGINAS — ondas de linhas
  CENAS.ondas = function (ctx, v, t) {
    var n = 16, amp = v.alt * 0.12;
    for (var i = 0; i < n; i++) {
      var base = v.alt * 0.2 + i * (v.alt * 0.6 / (n - 1));
      ctx.beginPath();
      for (var x = 0; x <= v.larg; x += 6) {
        var env = Math.sin(Math.PI * x / v.larg);
        var y = base + Math.sin(x * 0.008 + t * 0.0006 + i * 0.35) * amp * env * (0.6 + v.mx * 0.4);
        if (x === 0) ctx.moveTo(x, y); else ctx.lineTo(x, y);
      }
      ctx.strokeStyle = rgba(0.25 + (i / n) * 0.55);
      ctx.lineWidth = 0.7;
      if (i === Math.floor(n / 2)) ctx.setLineDash([4, 4]);
      ctx.stroke();
      ctx.setLineDash([]);
    }
    var px = (t * 0.05) % v.larg, mid = Math.floor(n / 2);
    var baseM = v.alt * 0.2 + mid * (v.alt * 0.6 / (n - 1));
    var yM = baseM + Math.sin(px * 0.008 + t * 0.0006 + mid * 0.35) * amp * Math.sin(Math.PI * px / v.larg) * (0.6 + v.mx * 0.4);
    no(ctx, px, yM, 7.5, false);
  };

  function escolherCena(hero) {
    if (hero.classList.contains('layout--fullpage')) return 'orbitas';
    var pag = location.pathname.replace(/\/+$/, '').split('/').pop();
    return {
      'solutions': 'rede',
      'process': 'camadas',
      'about-us': 'globoPontos',
      'contact': 'globoLinhas',
      'careers': 'grade',
      'whitelabel': 'processo',
      'custom': 'modulos',
      'development': 'modulos'
    }[pag] || 'ondas';
  }

  /* ---------- motor ---------- */

  function iniciar(hero) {
    if (hero.querySelector('canvas.hero-anim')) return;
    if (hero.classList.contains('layout--solid')) return; // termos e política: sem animação

    var nome = escolherCena(hero), desenhar = CENAS[nome];
    var canvas = document.createElement('canvas');
    canvas.className = 'hero-anim hero-anim--' + nome;
    canvas.setAttribute('aria-hidden', 'true');
    hero.insertBefore(canvas, hero.firstChild);

    var ctx = canvas.getContext('2d');
    var v = { larg: 0, alt: 0, cx: 0, cy: 0, R: 0, mx: 0, my: 0, px: -999, py: -999 };
    var alvoX = 0, alvoY = 0, visivel = true, inicio = performance.now();

    function medir() {
      var dpr = Math.min(window.devicePixelRatio || 1, 2), r = canvas.getBoundingClientRect();
      v.larg = r.width; v.alt = r.height;
      canvas.width = Math.round(v.larg * dpr); canvas.height = Math.round(v.alt * dpr);
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      v.cx = v.larg / 2; v.cy = v.alt / 2;
      v.R = Math.min(v.larg, v.alt) * 0.36;
    }

    function pintar(tempo) {
      ctx.clearRect(0, 0, v.larg, v.alt);
      desenhar(ctx, v, tempo);
    }

    function quadro(agora) {
      if (!canvas.isConnected) return; // página trocada pelo AJAX: encerra
      if (visivel) {
        v.mx += (alvoY - v.mx) * 0.04;
        v.my += (alvoX - v.my) * 0.04;
        pintar(agora - inicio);
      }
      requestAnimationFrame(quadro);
    }

    medir();
    window.addEventListener('resize', function () {
      if (!canvas.isConnected) return;
      medir();
      if (reduzir) pintar(6000);
    });

    if (reduzir) { pintar(6000); return; }

    hero.addEventListener('mousemove', function (e) {
      var r = hero.getBoundingClientRect(), c = canvas.getBoundingClientRect();
      alvoX = (e.clientX - r.left) / r.width - 0.5;
      alvoY = (e.clientY - r.top) / r.height - 0.5;
      v.px = e.clientX - c.left; v.py = e.clientY - c.top;
    });
    hero.addEventListener('mouseleave', function () { alvoX = 0; alvoY = 0; v.px = -999; v.py = -999; });

    if ('IntersectionObserver' in window) {
      new IntersectionObserver(function (en) { visivel = en[0].isIntersecting; }).observe(hero);
    }
    requestAnimationFrame(quadro);
  }

  function procurar() {
    var hero = document.querySelector('.section--hero');
    if (hero) iniciar(hero);
  }

  procurar();
  if ('MutationObserver' in window) {
    var espera;
    new MutationObserver(function () {
      clearTimeout(espera);
      espera = setTimeout(procurar, 150);
    }).observe(document.body, { childList: true, subtree: true });
  }
})();
