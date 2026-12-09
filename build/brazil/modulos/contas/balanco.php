<?php
declare(strict_types=1);

/*
 * Balanço (antigo modulos/contas/balanco.php).
 * Como antes, ao abrir a página grava/atualiza a linha de hoje em contas_balanco
 * (crédito = recebimentos confirmados no período, débito = pagamentos confirmados),
 * que alimenta o gráfico "Radar financeiro".
 */

require dirname(__DIR__, 3) . '/app/bootstrap.php';

use Build\Chart;
use Build\Db;
use Build\Recorrentes;
use Build\Report;
use Build\View;

Build\Auth::requireModule('modulos/contas/balanco.php');
[$from, $to] = View::period();
$mensalP = Db::columnExists('contas_pagamentos', 'fpa_mensal'); // migração 002
$mensalR = Db::columnExists('contas_recebimentos', 'fre_mensal');

$rec = Db::all(
    'SELECT r.fre_codigo, r.fre_nome, r.fre_valor, r.fre_Data, r.fre_confirmar, ' . ($mensalR ? 'r.fre_mensal' : '0') . ' AS mensal, f.ffr_nome
       FROM contas_recebimentos r INNER JOIN contas_frentes f ON r.ffr_codigo = f.ffr_codigo
      WHERE r.fre_Data BETWEEN ? AND ? ORDER BY r.fre_Data ASC, r.fre_codigo ASC',
    [$from, $to]
);
$pag = Db::all(
    'SELECT p.fpa_codigo, p.fpa_nome, p.fpa_valor, p.fpa_Data, p.fpa_confirmar, ' . ($mensalP ? 'p.fpa_mensal' : '0') . ' AS mensal, g.fgr_nome
       FROM contas_pagamentos p INNER JOIN contas_grupos g ON p.fgr_codigo = g.fgr_codigo
      WHERE p.fpa_Data BETWEEN ? AND ? ORDER BY p.fpa_Data ASC, p.fpa_codigo ASC',
    [$from, $to]
);
$credito = (float) Db::value('SELECT COALESCE(SUM(' . sql_money('fre_valor') . '),0) FROM contas_recebimentos WHERE fre_Data BETWEEN ? AND ? AND fre_confirmar = 1', [$from, $to]);
$debito = (float) Db::value('SELECT COALESCE(SUM(' . sql_money('fpa_valor') . '),0) FROM contas_pagamentos WHERE fpa_Data BETWEEN ? AND ? AND fpa_confirmar = 1', [$from, $to]);

$hoje = date('Y-m-d');
$fmt = static fn (float $n): string => number_format($n, 2, '.', '');
if (Db::value('SELECT cba_codigo FROM contas_balanco WHERE cba_data = ? LIMIT 1', [$hoje]) !== null) {
    Db::run('UPDATE contas_balanco SET cba_credito = ?, cba_debito = ? WHERE cba_data = ?', [$fmt($credito), $fmt($debito), $hoje]);
} else {
    Db::run('INSERT INTO contas_balanco (cba_data, cba_credito, cba_debito) VALUES (?, ?, ?)', [$hoje, $fmt($credito), $fmt($debito)]);
}
$grafico = Db::all('SELECT cba_data, cba_credito, cba_debito FROM contas_balanco WHERE cba_data BETWEEN ? AND ? ORDER BY cba_data ASC', [$from, $to]);

// Pendências: lançamentos a confirmar + mensais ainda não lançados (não entram no balanço gravado nem no gráfico)
$prevPagar = Recorrentes::previstos('pagar', $from, $to);
$prevReceber = Recorrentes::previstos('receber', $from, $to);
$aPagar = (float) Db::value('SELECT COALESCE(SUM(' . sql_money('fpa_valor') . '),0) FROM contas_pagamentos WHERE fpa_Data BETWEEN ? AND ? AND fpa_confirmar = 0', [$from, $to]) + Recorrentes::total($prevPagar);
$aReceber = (float) Db::value('SELECT COALESCE(SUM(' . sql_money('fre_valor') . '),0) FROM contas_recebimentos WHERE fre_Data BETWEEN ? AND ? AND fre_confirmar = 0', [$from, $to]) + Recorrentes::total($prevReceber);
$voltar = (string) ($_SERVER['REQUEST_URI'] ?? '');

Report::moduleStart('modulos/contas/balanco.php', 'Balanço', 'Contas');
?>
  <div class="page-head"><div><h1>Balanço</h1><p class="muted"><?= e(date_br($from)) ?> a <?= e(date_br($to)) ?></p></div></div>
  <?php View::periodFilter(url('brazil/modulos/contas/balanco.php'), $from, $to); ?>

  <div class="stats">
    <div class="stat tone-green"><div><p class="stat-label">Recebimentos confirmados</p><p class="stat-value">R$ <?= money_fmt($credito) ?></p></div></div>
    <div class="stat tone-red"><div><p class="stat-label">Pagamentos confirmados</p><p class="stat-value">R$ <?= money_fmt($debito) ?></p></div></div>
    <div class="stat <?= $credito - $debito >= 0 ? 'tone-blue' : 'tone-red' ?>"><div><p class="stat-label">Resultado final no período</p><p class="stat-value">R$ <?= money_fmt($credito - $debito) ?></p></div></div>
  </div>
  <div class="stats">
    <div class="stat tone-amber"><div><p class="stat-label">A receber (a confirmar + mensais previstos)</p><p class="stat-value">R$ <?= money_fmt($aReceber) ?></p></div></div>
    <div class="stat tone-amber"><div><p class="stat-label">A pagar (a confirmar + mensais previstos)</p><p class="stat-value">R$ <?= money_fmt($aPagar) ?></p></div></div>
    <div class="stat <?= ($credito + $aReceber) - ($debito + $aPagar) >= 0 ? 'tone-blue' : 'tone-red' ?>"><div><p class="stat-label">Resultado previsto (confirmado + pendente)</p><p class="stat-value">R$ <?= money_fmt(($credito + $aReceber) - ($debito + $aPagar)) ?></p></div></div>
  </div>

  <div class="grid-2">
  <section class="card table-card">
    <h2 class="card-title">Recebimentos</h2>
    <div class="table-wrap"><table class="table">
      <thead><tr><th>Recebimento</th><th class="num">Valor</th><th>Data</th><th>Negócio</th></tr></thead>
      <tbody>
      <?php foreach ($rec as $r): ?>
        <tr class="<?= (int) $r['fre_confirmar'] === 0 ? 'row-pending' : '' ?>">
          <td data-label="Recebimento"><a href="<?= e(Report::editUrl('contas_recebimentos', $r['fre_codigo'])) ?>"><?= e($r['fre_nome']) ?></a><?= (int) $r['mensal'] === 1 ? ' <span class="pill pill-info">mensal</span>' : '' ?></td>
          <td data-label="Valor" class="num">R$ <?= e($r['fre_valor']) ?></td>
          <td data-label="Data"><?= e(date_br($r['fre_Data'])) ?></td>
          <td data-label="Negócio"><?= e($r['ffr_nome']) ?></td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$rec): ?><tr><td colspan="4" class="muted">Nenhum recebimento no período.</td></tr><?php endif; ?>
      </tbody>
    </table></div>
  </section>

  <section class="card table-card">
    <h2 class="card-title">Pagamentos</h2>
    <div class="table-wrap"><table class="table">
      <thead><tr><th>Pagamento</th><th class="num">Valor</th><th>Data</th><th>Grupo</th></tr></thead>
      <tbody>
      <?php foreach ($pag as $r): ?>
        <tr class="<?= (int) $r['fpa_confirmar'] === 0 ? 'row-pending' : '' ?>">
          <td data-label="Pagamento"><a href="<?= e(Report::editUrl('contas_pagamentos', $r['fpa_codigo'])) ?>"><?= e($r['fpa_nome']) ?></a><?= (int) $r['mensal'] === 1 ? ' <span class="pill pill-info">mensal</span>' : '' ?></td>
          <td data-label="Valor" class="num">R$ <?= e($r['fpa_valor']) ?></td>
          <td data-label="Data"><?= e(date_br($r['fpa_Data'])) ?></td>
          <td data-label="Grupo"><?= e($r['fgr_nome']) ?></td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$pag): ?><tr><td colspan="4" class="muted">Nenhum pagamento no período.</td></tr><?php endif; ?>
      </tbody>
    </table></div>
  </section>
  </div>

  <?= Recorrentes::section('receber', $prevReceber, $voltar, Build\Auth::permissions('contas_recebimentos')['insert']) ?>
  <?= Recorrentes::section('pagar', $prevPagar, $voltar, Build\Auth::permissions('contas_pagamentos')['insert']) ?>

  <section class="card">
    <h2 class="card-title">Radar financeiro</h2>
    <?= Chart::area(Chart::fromBalanco($grafico)) ?>
  </section>
<?php
View::end();
