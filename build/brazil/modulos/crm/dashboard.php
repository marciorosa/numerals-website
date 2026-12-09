<?php
declare(strict_types=1);

/* Relatório de propostas / Gerar contrato (antigo modulos/crm/dashboard.php). */

require dirname(__DIR__, 3) . '/app/bootstrap.php';

use Build\Db;
use Build\Report;
use Build\View;

Build\Auth::requireModule('modulos/crm/dashboard.php');
[$from, $to] = View::period();
$dias = business_days(date('Y-m-01'), date('Y-m-d'));

$rows = Db::all(
    'SELECT p.cco_codigo, p.cco_Nome, p.cco_valor, p.cco_Fechamento, c.cli_Nome
       FROM crm_propostas p INNER JOIN crm_cliente c ON p.cli_codigo = c.cli_codigo
      WHERE p.cco_Fechamento BETWEEN ? AND ? ORDER BY p.cco_Fechamento ASC, p.cco_codigo ASC',
    [$from, $to]
);
$total = (float) Db::value('SELECT COALESCE(SUM(' . sql_money('cco_valor') . '),0) FROM crm_propostas WHERE cco_Fechamento BETWEEN ? AND ?', [$from, $to]);

Report::moduleStart('modulos/crm/dashboard.php', 'Propostas', 'Relacionamento');
?>
  <div class="page-head"><div><h1>Propostas</h1><p class="muted"><?= e(date_br($from)) ?> a <?= e(date_br($to)) ?></p></div></div>
  <?php View::periodFilter(url('brazil/modulos/crm/dashboard.php'), $from, $to); ?>

  <section class="card table-card">
    <div class="table-wrap"><table class="table">
      <thead><tr><th>Proposta</th><th class="num">Valor</th><th>Data</th><th>Cliente</th><th class="col-act">Gerar proposta</th></tr></thead>
      <tbody>
      <?php foreach ($rows as $r): $edit = Report::editUrl('crm_propostas', $r['cco_codigo']); ?>
        <tr>
          <td data-label="Proposta"><a href="<?= e($edit) ?>"><?= e($r['cco_Nome']) ?></a></td>
          <td data-label="Valor" class="num">R$ <?= e($r['cco_valor']) ?></td>
          <td data-label="Data"><?= e(date_br($r['cco_Fechamento'])) ?></td>
          <td data-label="Cliente"><?= e($r['cli_Nome']) ?></td>
          <td class="col-act"><a class="btn btn-sm btn-primary" href="<?= e(url('brazil/modulos/crm/proposal.php', ['pro' => $r['cco_codigo']])) ?>"><?= View::svg('download') ?> Download</a></td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$rows): ?><tr><td colspan="5" class="muted">Nenhuma proposta no período.</td></tr><?php endif; ?>
      </tbody>
      <tfoot><tr>
        <td>Total</td><td class="num"><strong>R$ <?= money_fmt($total) ?></strong></td>
        <td colspan="3">Resultado para <?= $dias ?> dias: <strong>R$ <?= money_fmt($total / $dias) ?></strong></td>
      </tr></tfoot>
    </table></div>
  </section>
<?php
View::end();
