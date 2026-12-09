<?php
declare(strict_types=1);

/* Painel inicial (substitui adm_menu.php + inc/atividades.php). */

require dirname(__DIR__) . '/app/bootstrap.php';

use Build\Auth;
use Build\Chart;
use Build\Db;
use Build\Env;
use Build\View;

Auth::requireLogin();

$today = date('Y-m-d');
[$from, $to] = View::period();

$sum = static function (string $table, string $valueCol, string $dateCol, string $from, string $to, string $extra = ''): float {
    return (float) (Db::value(
        'SELECT COALESCE(SUM(' . sql_money($valueCol) . '), 0) FROM ' . $table . ' WHERE ' . $dateCol . ' BETWEEN ? AND ?' . $extra,
        [$from, $to]
    ) ?? 0);
};

// Indicadores do dia (como no atividades.php antigo)
$contratosDia = $sum('crm_propostas', 'cco_valor', 'cco_Fechamento', $today, $today);
$despesasDia = $sum('contas_pagamentos', 'fpa_valor', 'fpa_Data', $today, $today);
$recebiveisDia = $sum('contas_recebimentos', 'fre_valor', 'fre_Data', $today, $today);

// Período (padrão: mês corrente). O original calculava, mas não exibia.
$pagamentosMes = $sum('contas_pagamentos', 'fpa_valor', 'fpa_Data', $from, $to, ' AND fpa_confirmar = 0');
$recebimentosMes = $sum('contas_recebimentos', 'fre_valor', 'fre_Data', $from, $to);
$comercialMes = $sum('crm_propostas', 'cco_valor', 'cco_Fechamento', $from, $to);
$dias = business_days($from, $to);
$metaMensal = (float) Env::get('DASH_META_MENSAL', '0');

// Newsletter: mesmos códigos fixos do painel antigo (configuráveis no .env).
$newCod = Env::int('DASH_NEWS_CODIGO', 0);
if ($newCod === 0 && Db::tableExists('news_eventos')) {
    // Sem código fixo: o último comunicado disparado.
    $newCod = (int) (Db::value("SELECT new_codigo FROM news_eventos WHERE nev_tipo = 'enviado' ORDER BY nev_codigo DESC LIMIT 1") ?? 0);
}
if (Db::tableExists('news_eventos')) {
    // Migração 007: histórico por comunicado, não muda quando o contato recebe o comunicado seguinte.
    $ev = static fn (string $tipo): int => (int) Db::value('SELECT COUNT(*) FROM news_eventos WHERE new_codigo = ? AND nev_tipo = ?', [$newCod, $tipo]);
    $enviados = $ev('enviado');
    $lidos = $ev('lido');
    $removidos = $ev('removido');
} else {
    $lidos = (int) Db::value('SELECT COUNT(*) FROM news_contatos WHERE alv_codigo = ? AND new_codigo = ?', [Env::int('DASH_ALVO_LIDO', 11), $newCod]);
    $enviados = (int) Db::value('SELECT COUNT(*) FROM news_contatos WHERE new_codigo = ?', [$newCod]);
    $removidos = (int) Db::value('SELECT COUNT(*) FROM news_contatos WHERE alv_codigo = ? AND new_codigo = ?', [Env::int('DASH_ALVO_REMOVIDO', 10), $newCod]);
}

$balanco = array_reverse(Db::all('SELECT cba_data, cba_credito, cba_debito FROM contas_balanco ORDER BY cba_codigo DESC LIMIT 30'));

View::start('Painel', [], '__home');
$tile = static function (string $icon, string $label, string $value, string $tone = ''): void {
    echo '<div class="stat ' . e($tone) . '"><span class="stat-ico">' . View::svg($icon) . '</span><div><p class="stat-label">' . e($label)
        . '</p><p class="stat-value">' . e($value) . '</p></div></div>';
};
?>
  <div class="page-head">
    <div><h1>Olá, <?= e(explode(' ', (string) (Auth::user()['name'] ?? ''))[0]) ?></h1><p class="muted">Resumo financeiro de hoje, <?= e(date('d/m/Y')) ?>.</p></div>
  </div>

  <section aria-labelledby="h-hoje">
    <h2 id="h-hoje" class="section-title">Hoje</h2>
    <div class="stats">
      <?php
      $tile('gavel', 'Contratos', 'R$ ' . money_fmt($contratosDia), 'tone-amber');
      $tile('tag', 'Despesas', 'R$ ' . money_fmt($despesasDia), 'tone-red');
      $tile('money', 'Recebíveis', 'R$ ' . money_fmt($recebiveisDia), 'tone-green');
      ?>
    </div>
  </section>

  <section aria-labelledby="h-news">
    <h2 id="h-news" class="section-title">Newsletter <span class="muted small"><?= $newCod > 0 ? '(comunicado #' . $newCod . ')' : '(nenhum disparo ainda)' ?></span></h2>
    <div class="stats">
      <?php
      $tile('mail', 'Enviados', number_format($enviados, 0, ',', '.'), 'tone-blue');
      $tile('eye', 'Lidos', number_format($lidos, 0, ',', '.'), 'tone-green');
      $tile('user-x', 'Removidos', number_format($removidos, 0, ',', '.'), 'tone-red');
      ?>
    </div>
  </section>

  <section aria-labelledby="h-periodo">
    <h2 id="h-periodo" class="section-title">Período <span class="muted small"><?= e(date_br($from)) ?> a <?= e(date_br($to)) ?> · <?= $dias ?> dia(s) útil(eis)</span></h2>
    <?php View::periodFilter(url('brazil/adm_menu.php'), $from, $to); ?>
    <div class="stats">
      <?php
      $tile('gavel', 'Contratos fechados', 'R$ ' . money_fmt($comercialMes), 'tone-amber');
      $tile('money', 'Recebimentos', 'R$ ' . money_fmt($recebimentosMes), 'tone-green');
      $tile('tag', 'Pagamentos a confirmar', 'R$ ' . money_fmt($pagamentosMes), 'tone-red');
      $tile('target', 'Média diária × meta', 'R$ ' . money_fmt($recebimentosMes / $dias) . ' / R$ ' . money_fmt($metaMensal / $dias), 'tone-blue');
      ?>
    </div>
  </section>

  <section class="card" aria-labelledby="h-radar">
    <h2 id="h-radar" class="card-title">Radar financeiro · últimos 30 lançamentos do balanço</h2>
    <?= Chart::area(Chart::fromBalanco($balanco)) ?>
  </section>
<?php
View::end();
