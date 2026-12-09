<?php
declare(strict_types=1);

namespace Build;

final class View
{
    /**
     * Menu lateral: categorias e tabelas que o grupo pode ver (mesma consulta do menu.php antigo).
     * @return list<array{code:int,name:string,icon:string,items:list<array{title:string,url:string,table:string}>}>
     */
    public static function menu(): array
    {
        $group = (int) ($_SESSION['user']['group'] ?? 0);
        $rows = Db::all(
            'SELECT c.adc_codigo, c.adc_nome, c.adc_icone, c.adc_Ordem, t.adt_codigo, t.adt_nome, t.adt_retorno, t.adt_query, t.adt_inativo
               FROM admin_acesso a
               INNER JOIN admin_tabela t ON t.adt_codigo = a.adt_codigo
               INNER JOIN admin_categoria c ON c.adc_codigo = t.adc_codigo
              WHERE a.adg_codigo = ? AND a.ada_view = 1
              ORDER BY c.adc_Ordem ASC, c.adc_codigo ASC, t.adt_codigo ASC',
            [$group]
        );
        $cats = [];
        $seen = [];
        foreach ($rows as $r) {
            $cid = (int) $r['adc_codigo'];
            $tid = (int) $r['adt_codigo'];
            if (isset($seen[$tid])) {
                continue;
            }
            $seen[$tid] = true;
            if (!isset($cats[$cid])) {
                $cats[$cid] = ['code' => $cid, 'name' => (string) $r['adc_nome'], 'icon' => (string) $r['adc_icone'], 'items' => []];
            }
            if ((int) $r['adt_inativo'] === 1) {
                $path = ltrim(trim((string) $r['adt_query']), '/');
                if (!preg_match('#^modulos/[A-Za-z0-9_/.-]+\.php$#', $path) || strpos($path, '..') !== false) {
                    continue;
                }
                $href = url('brazil/' . $path, ['men' => $cid, 'f_tabela' => (string) $r['adt_nome']]);
            } else {
                $href = url('brazil/adm_padrao.php', ['men' => $cid, 'f_tabela' => (string) $r['adt_nome'], 'flag' => 8]);
            }
            $cats[$cid]['items'][] = ['title' => (string) $r['adt_retorno'], 'url' => $href, 'table' => (string) $r['adt_nome']];
        }
        return array_values($cats);
    }

    /** Ícones Font Awesome antigos (adc_icone) → símbolos SVG locais. */
    public static function icon(string $fa): string
    {
        $map = [
            'fa-gear' => 'gear', 'fa-folder' => 'folder', 'fa-globe' => 'globe', 'fa-book' => 'book',
            'fa-barcode' => 'barcode', 'fa-user' => 'user', 'fa-envelope' => 'mail', 'fa-certificate' => 'badge',
            'fa-group' => 'users', 'fa-heart' => 'heart', 'fa-info' => 'info', 'fa-handshake' => 'handshake',
            'fa-rss' => 'rss',
        ];
        $name = $map[trim($fa)] ?? 'folder';
        return '<svg class="ico" aria-hidden="true"><use href="' . e(url('assets/icons.svg')) . '#' . $name . '"></use></svg>';
    }

    public static function svg(string $name, string $class = 'ico'): string
    {
        return '<svg class="' . e($class) . '" aria-hidden="true"><use href="' . e(url('assets/icons.svg')) . '#' . e($name) . '"></use></svg>';
    }

    /**
     * Cabeçalho + menu lateral.
     * @param list<array{0:string,1?:string}> $crumbs
     */
    public static function start(string $title, array $crumbs = [], string $activeTable = ''): void
    {
        $user = Auth::user();
        $menu = self::menu();
        $men = req_get('men') !== '' ? (int) req_get('men') : (int) ($_SESSION['men'] ?? 0);
        if (req_get('men') !== '') {
            $_SESSION['men'] = $men;
        }
        header('Content-Type: text/html; charset=UTF-8');
        ?>
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<meta name="csrf-token" content="<?= e(Csrf::token()) ?>">
<meta name="app-base" content="<?= e(base_path()) ?>">
<title><?= e($title) ?> · <?= e(Env::get('APP_NAME', 'Build')) ?></title>
<link rel="icon" href="<?= e(url('assets/favicon.png')) ?>">
<link rel="stylesheet" href="<?= e(asset('app.css')) ?>">
<script src="<?= e(asset('app.js')) ?>" defer></script>
</head>
<body class="app">
<a class="skip" href="#conteudo">Pular para o conteúdo</a>
<header class="topbar">
  <button class="icon-btn nav-toggle" type="button" data-nav-toggle aria-label="Abrir menu" aria-expanded="false"><?= self::svg('menu') ?></button>
  <a class="brand" href="<?= e(url('brazil/adm_menu.php')) ?>"><span class="brand-mark"><?= e(Env::get('APP_NAME', 'Build')) ?></span><span class="brand-name"><?= e(Env::get('APP_BRAND', 'Build')) ?></span></a>
  <div class="topbar-spacer"></div>
  <button class="icon-btn" type="button" data-theme-toggle aria-label="Alternar tema claro/escuro"><?= self::svg('contrast') ?></button>
  <details class="user-menu">
    <summary><span class="avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr((string) ($user['name'] ?? '?'), 0, 1))) ?></span><span class="user-name"><?= e($user['name'] ?? '') ?></span></summary>
    <div class="user-pop">
      <p class="muted small">Conectado como <strong><?= e($user['login'] ?? '') ?></strong></p>
      <form method="post" action="<?= e(url('logout.php')) ?>"><?= Csrf::field() ?><button class="btn btn-ghost w-100" type="submit"><?= self::svg('logout') ?> Sair</button></form>
    </div>
  </details>
</header>
<div class="shell">
<nav class="sidebar" id="sidebar" aria-label="Menu principal">
  <a class="nav-link<?= $activeTable === '__home' ? ' active' : '' ?>" href="<?= e(url('brazil/adm_menu.php')) ?>"><?= self::svg('home') ?><span>Painel</span></a>
  <?php foreach ($menu as $cat): $open = $cat['code'] === $men; ?>
  <details class="nav-group"<?= $open ? ' open' : '' ?>>
    <summary><?= self::icon($cat['icon']) ?><span><?= e($cat['name']) ?></span><?= self::svg('chevron', 'ico chev') ?></summary>
    <ul>
      <?php foreach ($cat['items'] as $it): ?>
      <li><a class="nav-sub<?= ($open && $it['table'] === $activeTable) ? ' active' : '' ?>" href="<?= e($it['url']) ?>"><?= e($it['title']) ?></a></li>
      <?php endforeach; ?>
    </ul>
  </details>
  <?php endforeach; ?>
</nav>
<div class="nav-backdrop" data-nav-close></div>
<main class="main" id="conteudo">
  <?php if ($crumbs): ?>
  <nav class="crumbs" aria-label="Você está em">
    <a href="<?= e(url('brazil/adm_menu.php')) ?>">Painel</a>
    <?php foreach ($crumbs as $c): ?>
      <span aria-hidden="true">/</span><?= isset($c[1]) ? '<a href="' . e($c[1]) . '">' . e($c[0]) . '</a>' : '<span>' . e($c[0]) . '</span>' ?>
    <?php endforeach; ?>
  </nav>
  <?php endif; ?>
  <?php foreach (Session::takeFlash() as $f): ?>
  <div class="alert alert-<?= e($f['type']) ?>" role="status"><?= e($f['msg']) ?><button type="button" class="alert-x" data-dismiss aria-label="Fechar">×</button></div>
  <?php endforeach; ?>
        <?php
    }

    public static function end(): void
    {
        ?>
</main>
</div>
</body>
</html>
        <?php
    }

    /** Filtro de período (data1/data2) usado nos relatórios, com atalhos por ano e por mês. */
    public static function periodFilter(string $action, string $from, string $to): void
    {
        $year = (int) substr($from, 0, 4);
        $current = (int) date('Y');
        $first = min(2014, $year);
        // Atalho selecionado: ano inteiro, um mês inteiro ou período personalizado
        $sel = '';
        if ($from === $year . '-01-01' && $to === $year . '-12-31') {
            $sel = 'ano';
        } elseif (substr($from, 0, 7) === substr($to, 0, 7) && substr($from, 8) === '01' && $to === date('Y-m-t', (int) strtotime($from))) {
            $sel = (string) (int) substr($from, 5, 2);
        }
        ?>
<form class="card filter" method="get" action="<?= e($action) ?>" data-period>
  <div class="field"><label for="ano">Ano</label>
    <select id="ano" name="ano" data-period-year>
      <?php for ($y = max($current + 1, $year); $y >= $first; $y--): ?><option value="<?= $y ?>"<?= $y === $year ? ' selected' : '' ?>><?= $y ?></option><?php endfor; ?>
    </select>
  </div>
  <div class="field"><label for="mes">Período</label>
    <select id="mes" name="mes" data-period-month>
      <option value=""<?= $sel === '' ? ' selected' : '' ?>>Personalizado (datas abaixo)</option>
      <option value="ano"<?= $sel === 'ano' ? ' selected' : '' ?>>Ano inteiro</option>
      <?php for ($mo = 1; $mo <= 12; $mo++): ?><option value="<?= $mo ?>"<?= $sel === (string) $mo ? ' selected' : '' ?>><?= e(ucfirst(month_name_pt($mo))) ?></option><?php endfor; ?>
    </select>
  </div>
  <div class="field"><label for="data1">De</label><input type="date" id="data1" name="data1" value="<?= e($from) ?>" required></div>
  <div class="field"><label for="data2">Até</label><input type="date" id="data2" name="data2" value="<?= e($to) ?>" required></div>
  <div class="field field-btn"><button class="btn btn-primary" type="submit"><?= self::svg('filter') ?> Filtrar</button></div>
</form>
        <?php
    }

    /**
     * Período do relatório. Prioridade: ano + mês ("ano" = ano inteiro, 1–12 = mês); depois data1/data2;
     * padrão do dia 1º do mês até hoje, como no original.
     * @return array{0:string,1:string}
     */
    public static function period(): array
    {
        $ano = (string) ($_POST['ano'] ?? $_GET['ano'] ?? '');
        $mes = (string) ($_POST['mes'] ?? $_GET['mes'] ?? '');
        if (preg_match('/^(19|20)\d{2}$/', $ano)) {
            $y = (int) $ano;
            if ($mes === 'ano' || ($mes === '' && !isset($_POST['data1']) && !isset($_GET['data1']))) {
                return [$y . '-01-01', $y . '-12-31'];
            }
            if (preg_match('/^(0?[1-9]|1[0-2])$/', $mes)) {
                $start = sprintf('%04d-%02d-01', $y, (int) $mes);
                return [$start, date('Y-m-t', (int) strtotime($start))];
            }
        }
        // O filtro antigo enviava datas como "2026-02-31": ajusta para o último dia do mês.
        $clamp = static function ($v): ?string {
            $v = is_string($v) ? trim($v) : '';
            if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $v, $m) && (int) $m[2] >= 1 && (int) $m[2] <= 12) {
                $last = (int) date('t', mktime(0, 0, 0, (int) $m[2], 1, (int) $m[1]));
                return sprintf('%04d-%02d-%02d', (int) $m[1], (int) $m[2], min(max(1, (int) $m[3]), $last));
            }
            return date_parse_input($v);
        };
        $from = $clamp($_POST['data1'] ?? $_GET['data1'] ?? '');
        $to = $clamp($_POST['data2'] ?? $_GET['data2'] ?? '');
        if ($from === null || $to === null) {
            return [date('Y-m-01'), date('Y-m-d')];
        }
        if ($from > $to) {
            [$from, $to] = [$to, $from];
        }
        return [$from, $to];
    }
}
