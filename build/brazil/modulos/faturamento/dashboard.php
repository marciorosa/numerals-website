<?php
declare(strict_types=1);

/* Faturar (antigo modulos/faturamento/dashboard.php): compras não confirmadas no período. */

require dirname(__DIR__, 3) . '/app/bootstrap.php';

use Build\Db;
use Build\Report;
use Build\View;

Build\Auth::requireModule('modulos/faturamento/dashboard.php');
[$from, $to] = View::period();
$dias = business_days(date('Y-m-01'), date('Y-m-d'));

$base = ' FROM commerce_compras cc
          INNER JOIN crm_cliente c ON cc.cli_codigo = c.cli_codigo
          INNER JOIN commerce_produtos p ON cc.com_codigo = p.com_codigo
         WHERE cc.ccc_data BETWEEN ? AND ? AND cc.ccc_Confirmado = 0';
$rows = Db::all('SELECT cc.ccc_codigo, cc.ccc_Valor, cc.ccc_data, cc.ccc_Status, cc.fap_codigo, p.com_Nome, c.cli_Nome' . $base . ' ORDER BY cc.ccc_data ASC, cc.ccc_codigo ASC', [$from, $to]);
$total = (float) Db::value('SELECT COALESCE(SUM(' . sql_money('cc.ccc_Valor') . '),0)' . $base, [$from, $to]);

Report::moduleStart('modulos/faturamento/dashboard.php', 'Faturar', 'Faturamento');
?>
  <div class="page-head"><div><h1>Faturar</h1><p class="muted">Compras não confirmadas · <?= e(date_br($from)) ?> a <?= e(date_br($to)) ?></p></div></div>
  <?php View::periodFilter(url('brazil/modulos/faturamento/dashboard.php'), $from, $to); ?>

  <section class="card table-card">
    <div class="table-wrap"><table class="table">
      <thead><tr><th>Produto</th><th class="num">Valor</th><th>Data</th><th>Cliente</th><th>Forma de pagamento</th><th>Status</th></tr></thead>
      <tbody>
      <?php foreach ($rows as $r): $edit = Report::editUrl('commerce_compras', $r['ccc_codigo']); ?>
        <tr class="<?= strtoupper((string) $r['ccc_Status']) === 'PENDENTE' ? 'row-pending' : '' ?>">
          <td data-label="Produto"><a href="<?= e($edit) ?>"><?= e($r['com_Nome']) ?></a></td>
          <td data-label="Valor" class="num">R$ <?= e($r['ccc_Valor']) ?></td>
          <td data-label="Data"><?= e(date_br($r['ccc_data'])) ?></td>
          <td data-label="Cliente"><?= e($r['cli_Nome']) ?></td>
          <td data-label="Pagamento"><?= (int) $r['fap_codigo'] === 2 ? 'Cartão de Crédito' : 'PIX' ?></td>
          <td data-label="Status"><?= e($r['ccc_Status']) ?></td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$rows): ?><tr><td colspan="6" class="muted">Nenhuma compra a faturar no período.</td></tr><?php endif; ?>
      </tbody>
      <tfoot><tr>
        <td>Total</td><td class="num"><strong>R$ <?= money_fmt($total) ?></strong></td>
        <td colspan="4">Resultado para <?= $dias ?> dias úteis: <strong>R$ <?= money_fmt($total / $dias) ?></strong></td>
      </tr></tfoot>
    </table></div>
  </section>
<?php
View::end();
