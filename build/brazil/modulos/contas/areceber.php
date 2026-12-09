<?php
declare(strict_types=1);

/* Contas a Receber (antigo modulos/contas/areceber.php). */

require dirname(__DIR__, 3) . '/app/bootstrap.php';

use Build\Db;
use Build\Recorrentes;
use Build\Report;
use Build\View;

Build\Auth::requireModule('modulos/contas/areceber.php');
[$from, $to] = View::period();
$mensalP = Db::columnExists('contas_pagamentos', 'fpa_mensal'); // migração 002
$mensalR = Db::columnExists('contas_recebimentos', 'fre_mensal');
$dias = business_days(date('Y-m-01'), date('Y-m-d')); // como no original: dias úteis do mês corrente

$rows = Db::all(
    'SELECT r.fre_codigo, r.fre_nome, r.fre_valor, r.fre_Data, r.fre_confirmar, ' . ($mensalR ? 'r.fre_mensal' : '0') . ' AS mensal, f.ffr_nome
       FROM contas_recebimentos r INNER JOIN contas_frentes f ON r.ffr_codigo = f.ffr_codigo
      WHERE r.fre_Data BETWEEN ? AND ? ORDER BY r.fre_Data ASC, r.fre_codigo ASC',
    [$from, $to]
);
$v = sql_money('fre_valor');
$total = (float) Db::value("SELECT COALESCE(SUM($v),0) FROM contas_recebimentos WHERE fre_Data BETWEEN ? AND ?", [$from, $to]);
$confirmados = (float) Db::value("SELECT COALESCE(SUM($v),0) FROM contas_recebimentos WHERE fre_Data BETWEEN ? AND ? AND fre_confirmar = 1", [$from, $to]);
$frentes = Db::all(
    "SELECT f.ffr_codigo, f.ffr_nome, f.ffr_valor,
            COALESCE((SELECT SUM($v) FROM contas_recebimentos r WHERE r.ffr_codigo = f.ffr_codigo AND r.fre_Data BETWEEN ? AND ?), 0) AS recebido
       FROM contas_frentes f ORDER BY f.ffr_nome ASC",
    [$from, $to]
);
$previstos = Recorrentes::previstos('receber', $from, $to); // mensais ainda não lançados
$totalPrevisto = Recorrentes::total($previstos);
$planejado = 0.0;
foreach ($frentes as $f) {
    $planejado += money_parse($f['ffr_valor']);
}

Report::moduleStart('modulos/contas/areceber.php', 'Contas a Receber', 'Contas');
?>
  <div class="page-head"><div><h1>Contas a Receber</h1><p class="muted"><?= e(date_br($from)) ?> a <?= e(date_br($to)) ?></p></div></div>
  <?php View::periodFilter(url('brazil/modulos/contas/areceber.php'), $from, $to); ?>

  <section class="card table-card">
    <div class="table-wrap"><table class="table">
      <thead><tr><th>Recebimentos</th><th class="num">Valor</th><th>Data</th><th>Fonte</th><th class="col-act"></th></tr></thead>
      <tbody>
      <?php foreach ($rows as $r): ?>
        <tr class="<?= (int) $r['fre_confirmar'] === 0 ? 'row-pending' : '' ?>">
          <td data-label="Recebimento"><?= e($r['fre_nome']) ?><?= (int) $r['mensal'] === 1 ? ' <span class="pill pill-info">mensal</span>' : '' ?><?= (int) $r['fre_confirmar'] === 0 ? ' <span class="pill pill-warn">a confirmar</span>' : '' ?></td>
          <td data-label="Valor" class="num">R$ <?= e($r['fre_valor']) ?></td>
          <td data-label="Data"><?= e(date_br($r['fre_Data'])) ?></td>
          <td data-label="Fonte"><?= e($r['ffr_nome']) ?></td>
          <td class="col-act"><a class="btn btn-sm btn-ghost" href="<?= e(Report::editUrl('contas_recebimentos', $r['fre_codigo'])) ?>">editar</a></td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$rows): ?><tr><td colspan="5" class="muted">Nenhum recebimento no período.</td></tr><?php endif; ?>
      </tbody>
      <tfoot><tr>
        <td>Total</td><td class="num"><strong>R$ <?= money_fmt($total) ?></strong></td>
        <td colspan="3">Resultado para <?= $dias ?> dias úteis: <strong>R$ <?= money_fmt($total / $dias) ?></strong></td>
      </tr>
      <?php if ($previstos): ?>
      <tr><td>+ mensais previstos (<?= count($previstos) ?>)</td><td class="num">R$ <?= money_fmt($totalPrevisto) ?></td><td colspan="3"></td></tr>
      <tr><td>Total previsto no período</td><td class="num"><strong>R$ <?= money_fmt($total + $totalPrevisto) ?></strong></td><td colspan="3"></td></tr>
      <?php endif; ?>
      </tfoot>
    </table></div>
  </section>

  <?= Recorrentes::section('receber', $previstos, (string) ($_SERVER['REQUEST_URI'] ?? ''), Build\Auth::permissions('contas_recebimentos')['insert']) ?>

  <section class="card table-card">
    <div class="table-wrap"><table class="table">
      <thead><tr><th>Negócio</th><th class="num">Total recebíveis</th><th class="num">Planejado meta</th><th>Resultado</th></tr></thead>
      <tbody>
      <?php foreach ($frentes as $f): $rec = (float) $f['recebido']; ?>
        <tr>
          <td data-label="Negócio"><?= e($f['ffr_nome']) ?></td>
          <td data-label="Recebíveis" class="num">R$ <?= money_fmt($rec) ?></td>
          <td data-label="Meta" class="num">R$ <?= e($f['ffr_valor']) ?></td>
          <td data-label="Resultado" class="cell-progress"><?= Report::progress($rec, money_parse($f['ffr_valor']), 'bar-green') ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
      <tfoot><tr>
        <td>R$ <?= money_fmt($planejado / 21) ?> faturamento diário</td>
        <td class="num">R$ <?= money_fmt($confirmados) ?> <span class="small muted">confirmados</span></td>
        <td class="num">R$ <?= money_fmt($planejado) ?></td><td></td>
      </tr></tfoot>
    </table></div>
  </section>
<?php
View::end();
