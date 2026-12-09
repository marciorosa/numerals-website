<?php
declare(strict_types=1);

/* Contas a Pagar (antigo modulos/contas/apagar.php). */

require dirname(__DIR__, 3) . '/app/bootstrap.php';

use Build\Db;
use Build\Recorrentes;
use Build\Report;
use Build\View;

Build\Auth::requireModule('modulos/contas/apagar.php');
[$from, $to] = View::period();
$mensalP = Db::columnExists('contas_pagamentos', 'fpa_mensal'); // migração 002
$mensalR = Db::columnExists('contas_recebimentos', 'fre_mensal');

$rows = Db::all(
    'SELECT p.fpa_codigo, p.fpa_nome, p.fpa_valor, p.fpa_Data, p.fpa_confirmar, ' . ($mensalP ? 'p.fpa_mensal' : '0') . ' AS mensal, g.fgr_nome
       FROM contas_pagamentos p INNER JOIN contas_grupos g ON p.fgr_codigo = g.fgr_codigo
      WHERE p.fpa_Data BETWEEN ? AND ? ORDER BY p.fpa_Data ASC, p.fpa_codigo ASC',
    [$from, $to]
);
$v = sql_money('fpa_valor');
$aConfirmar = (float) Db::value("SELECT COALESCE(SUM($v),0) FROM contas_pagamentos WHERE fpa_Data BETWEEN ? AND ? AND fpa_confirmar = 0", [$from, $to]);
$confirmados = (float) Db::value("SELECT COALESCE(SUM($v),0) FROM contas_pagamentos WHERE fpa_Data BETWEEN ? AND ? AND fpa_confirmar = 1", [$from, $to]);
$grupos = Db::all(
    "SELECT g.fgr_codigo, g.fgr_nome, g.fgr_valor,
            COALESCE((SELECT SUM($v) FROM contas_pagamentos p WHERE p.fgr_codigo = g.fgr_codigo AND p.fpa_Data BETWEEN ? AND ?), 0) AS gasto
       FROM contas_grupos g ORDER BY g.fgr_nome ASC",
    [$from, $to]
);
$previstos = Recorrentes::previstos('pagar', $from, $to); // mensais ainda não lançados
$totalPrevisto = Recorrentes::total($previstos);
$planejado = 0.0;
foreach ($grupos as $g) {
    $planejado += money_parse($g['fgr_valor']);
}

Report::moduleStart('modulos/contas/apagar.php', 'Contas a Pagar', 'Contas');
?>
  <div class="page-head"><div><h1>Contas a Pagar</h1><p class="muted"><?= e(date_br($from)) ?> a <?= e(date_br($to)) ?></p></div></div>
  <?php View::periodFilter(url('brazil/modulos/contas/apagar.php'), $from, $to); ?>

  <section class="card table-card">
    <div class="table-wrap"><table class="table">
      <thead><tr><th>Pagamento</th><th class="num">Valor</th><th>Data</th><th>Contas</th><th class="col-act"></th></tr></thead>
      <tbody>
      <?php foreach ($rows as $r): ?>
        <tr class="<?= (int) $r['fpa_confirmar'] === 0 ? 'row-pending' : '' ?>">
          <td data-label="Pagamento"><?= e($r['fpa_nome']) ?><?= (int) $r['mensal'] === 1 ? ' <span class="pill pill-info">mensal</span>' : '' ?><?= (int) $r['fpa_confirmar'] === 0 ? ' <span class="pill pill-warn">a confirmar</span>' : '' ?></td>
          <td data-label="Valor" class="num">R$ <?= e($r['fpa_valor']) ?></td>
          <td data-label="Data"><?= e(date_br($r['fpa_Data'])) ?></td>
          <td data-label="Contas"><?= e($r['fgr_nome']) ?></td>
          <td class="col-act"><a class="btn btn-sm btn-ghost" href="<?= e(Report::editUrl('contas_pagamentos', $r['fpa_codigo'])) ?>">editar</a></td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$rows): ?><tr><td colspan="5" class="muted">Nenhum pagamento no período.</td></tr><?php endif; ?>
      </tbody>
      <tfoot>
        <tr><td>A confirmar</td><td class="num"><strong>R$ -<?= money_fmt($aConfirmar) ?></strong></td><td colspan="3"></td></tr>
        <?php if ($previstos): ?>
        <tr><td>+ mensais previstos (<?= count($previstos) ?>)</td><td class="num">R$ -<?= money_fmt($totalPrevisto) ?></td><td colspan="3"></td></tr>
        <tr><td>Total pendente</td><td class="num"><strong>R$ -<?= money_fmt($aConfirmar + $totalPrevisto) ?></strong></td><td colspan="3"></td></tr>
        <?php endif; ?>
      </tfoot>
    </table></div>
  </section>

  <?= Recorrentes::section('pagar', $previstos, (string) ($_SERVER['REQUEST_URI'] ?? ''), Build\Auth::permissions('contas_pagamentos')['insert']) ?>

  <section class="card table-card">
    <div class="table-wrap"><table class="table">
      <thead><tr><th>Negócio</th><th class="num">Total de despesas</th><th class="num">Total planejado</th><th>Resultado</th></tr></thead>
      <tbody>
      <?php foreach ($grupos as $g): $gasto = (float) $g['gasto']; $plan = money_parse($g['fgr_valor']); ?>
        <tr>
          <td data-label="Negócio"><?= e($g['fgr_nome']) ?></td>
          <td data-label="Despesas" class="num">R$ <?= money_fmt($gasto) ?></td>
          <td data-label="Planejado" class="num">R$ <?= e($g['fgr_valor']) ?></td>
          <td data-label="Resultado" class="cell-progress"><?= Report::progress($gasto, $plan, 'bar-red') ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
      <tfoot><tr>
        <td>R$ <?= money_fmt($planejado / 21) ?> gastos diários</td>
        <td class="num">R$ <?= money_fmt($confirmados) ?> <span class="small muted">confirmados</span></td>
        <td class="num">R$ <?= money_fmt($planejado) ?></td><td></td>
      </tr></tfoot>
    </table></div>
  </section>
<?php
View::end();
