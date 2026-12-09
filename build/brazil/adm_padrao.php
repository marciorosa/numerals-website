<?php
declare(strict_types=1);

/*
 * CRUD genérico (substitui adm_padrao.php + inc/brazil.php + inc/global.php).
 * Mesmos parâmetros do original:
 *   f_tabela  tabela (fica guardada na sessão, como antes)
 *   flag      1 = formulário de inclusão   2 = gravar inclusão (POST)
 *             3 = formulário de alteração   4 = gravar alteração (POST)
 *             5 = atualizar listagem: excluir marcados / campos sim-não (POST)
 *             8 = listagem   9 = busca (busca_campo, busca_valor)
 *   codigo    registro;  ordem/direcao/pagina  ordenação e paginação
 */

require dirname(__DIR__) . '/app/bootstrap.php';

use Build\Auth;
use Build\Crud;
use Build\Csrf;
use Build\Form;
use Build\Meta;
use Build\Session;
use Build\Text;
use Build\View;

Auth::requireLogin();

$tableName = req_get('f_tabela') !== '' ? req_get('f_tabela') : (string) ($_SESSION['tabela'] ?? '');
$meta = $tableName !== '' ? Meta::load($tableName) : null;
if ($meta === null) {
    Session::flash('error', 'Tabela não encontrada.');
    redirect(url('brazil/adm_menu.php'));
}
$perm = Auth::permissions($meta->name);
if (!$perm['view']) {
    Session::flash('error', 'Você não tem permissão para acessar ' . $meta->title . '.');
    redirect(url('brazil/adm_menu.php'));
}
$_SESSION['tabela'] = $meta->name;

$crud = new Crud($meta);
$flag = req_int('flag', 8);
$codigo = req_get('codigo');
$self = 'brazil/adm_padrao.php';
$listUrl = url($self, ['f_tabela' => $meta->name, 'flag' => 8]);

$category = (string) (Build\Db::value('SELECT adc_nome FROM admin_categoria WHERE adc_codigo = ?', [(int) $meta->table['adc_codigo']]) ?? '');

/** @param array<string,mixed> $q */
$link = static function (array $q) use ($self, $meta): string {
    return url($self, ['f_tabela' => $meta->name] + array_filter($q, static fn ($v) => $v !== '' && $v !== null));
};

// ------------------------------------------------------------------ ações (POST)

if (is_post()) {
    Csrf::verify();

    if ($flag === 2 || $flag === 4) {
        $isInsert = $flag === 2;
        if (($isInsert && !$perm['insert']) || (!$isInsert && !$perm['update'])) {
            Session::flash('error', 'Você não tem permissão para esta operação.');
            redirect($listUrl);
        }
        if (!$isInsert && ($codigo === '' || $crud->find($codigo) === null)) {
            Session::flash('error', 'Registro não encontrado.');
            redirect($listUrl);
        }
        [$values, $errors] = $crud->validate($_POST, $isInsert);
        if ($errors) {
            $formErrors = $errors;
            $formValues = $_POST;
            $flag = $isInsert ? 1 : 3;
        } else {
            if ($isInsert) {
                $newId = $crud->insert($values);
                Session::flash('success', 'Inclusão concluída! Registro #' . $newId . ' salvo com sucesso.');
                // Post do Insights ou destaque da home: traduz para inglês e espanhol depois de responder (migração 006).
                if (Build\Translator::applies($meta) && Build\Translator::autoEnabled()) {
                    $blocker = Build\Translator::blocker();
                    if ($blocker === '') {
                        Build\Translator::runAfterResponse($meta->name, (int) $newId);
                        Session::flash('info', 'Tradução para inglês e espanhol iniciada. Fica pronta em 1 a 3 minutos; acompanhe em "editar" no registro #' . $newId . '.');
                    } else {
                        Session::flash('error', 'Registro salvo, mas não traduzido. ' . $blocker);
                    }
                }
            } else {
                $crud->update($codigo, $values);
                Session::flash('success', 'Alteração concluída! Registro #' . $codigo . ' salvo com sucesso.');
            }
            redirect($listUrl);
        }
    } elseif ($flag === 5) {
        $back = $link([
            'flag' => req_post('busca_campo') !== '' ? 9 : 8,
            'pagina' => req_post('pagina'), 'ordem' => req_post('ordem'), 'direcao' => req_post('direcao'),
            'busca_campo' => req_post('busca_campo'), 'busca_valor' => req_post('busca_valor'),
        ]);
        $ids = array_values(array_filter(array_map('strval', (array) ($_POST['ids'] ?? [])), static fn ($s) => $s !== '' && strlen($s) <= 64));
        $del = array_values(array_intersect(array_map('strval', (array) ($_POST['del'] ?? [])), $ids));
        $msgs = [];
        if ($del) {
            if (!$perm['delete']) {
                Session::flash('error', 'Você não tem permissão para excluir.');
                redirect($back);
            }
            $msgs[] = $crud->delete($del) . ' registro(s) excluído(s)';
        }
        $flagCols = array_values(array_filter(array_map('strval', (array) ($_POST['flagcols'] ?? []))));
        if ($flagCols && $perm['update']) {
            $checked = is_array($_POST['chk'] ?? null) ? $_POST['chk'] : [];
            $keep = array_values(array_diff($ids, $del));
            $crud->updateFlags($keep, $checked, $flagCols);
            $msgs[] = 'campos atualizados';
        }
        Session::flash('success', $msgs ? 'Operação concluída: ' . implode(' e ', $msgs) . '.' : 'Nada para atualizar.');
        redirect($back);
    }
}

// ------------------------------------------------------------------ telas

$crumbs = [[$category], [$meta->title, $listUrl]];

if ($flag === 1 || $flag === 3) {
    $isInsert = $flag === 1;
    if (($isInsert && !$perm['insert']) || (!$isInsert && !$perm['update'])) {
        Session::flash('error', 'Você não tem permissão para esta operação.');
        redirect($listUrl);
    }
    if ($isInsert) {
        $record = $formValues ?? $crud->defaults();
    } else {
        $found = $codigo !== '' ? $crud->find($codigo) : null;
        if ($found === null) {
            Session::flash('error', 'Registro não encontrado.');
            redirect($listUrl);
        }
        $record = isset($formValues) ? array_merge($found, $formValues) : $found;
    }
    $errors = $formErrors ?? [];
    $crumbs[] = [$isInsert ? 'Inclusão' : 'Alteração #' . $codigo];
    View::start(($isInsert ? 'Nova inclusão' : 'Alteração') . ' · ' . $meta->title, $crumbs, $meta->name);
    ?>
  <div class="page-head">
    <div><h1><?= e($meta->title) ?></h1><p class="muted"><?= $isInsert ? 'Novo registro' : 'Editando o registro #' . e($codigo) ?></p></div>
    <a class="btn btn-ghost" href="<?= e($listUrl) ?>"><?= View::svg('arrow-left') ?> Voltar à lista</a>
  </div>
  <?php if ($errors): ?>
  <div class="alert alert-error" role="alert">Corrija os campos destacados (<?= count($errors) ?>).</div>
  <?php endif; ?>
  <?php if (!$isInsert && Build\CheckoutLinks::applies($meta)): ?><?= Build\CheckoutLinks::panel((int) $codigo) ?><?php endif; ?>
  <?php if (!$isInsert && Build\Translator::applies($meta)): ?><?= Build\Translator::panel($meta->name, (int) $codigo, $perm['update']) ?><?php endif; ?>
  <?php if ($isInsert && Build\Translator::applies($meta) && Build\Translator::autoEnabled() && Build\Translator::blocker() === ''): ?>
  <div class="alert alert-info" role="note">Ao incluir, este <?= e(Build\Translator::noun($meta->name)) ?> é traduzido sozinho para inglês e espanhol (Maritaca) e publicado nas versões /en e /es do site.</div>
  <?php endif; ?>
  <form class="card form-grid" method="post" action="<?= e($link(['flag' => $isInsert ? 2 : 4, 'codigo' => $isInsert ? '' : $codigo])) ?>" data-dirty-guard>
    <?= Csrf::field() ?>
    <?php foreach ($meta->columns as $col): if ($col['index'] === 0) { continue; } ?>
      <?= Form::field($col, $record[$col['name']] ?? null, $record, $errors[$col['name']] ?? null) ?>
    <?php endforeach; ?>
    <div class="form-actions">
      <button class="btn btn-primary" type="submit"><?= View::svg('check') ?> <?= $isInsert ? 'Incluir' : 'Salvar alterações' ?></button>
      <a class="btn btn-ghost" href="<?= e($listUrl) ?>">Cancelar</a>
    </div>
  </form>
    <?php
    View::end();
    exit;
}

// Listagem / busca (flags 8, 9 e também 6/7 do original)
$search = [];
if ($flag === 9) {
    $search = ['campo' => req_get('busca_campo') !== '' ? req_get('busca_campo') : req_post('busca_campo'),
        'valor' => req_get('busca_valor') !== '' ? req_get('busca_valor') : req_post('busca_valor')];
}
$page = max(1, req_int('pagina', 1));
$order = req_get('ordem');
$dir = req_get('direcao') === 'DESC' ? 'DESC' : 'ASC';
$data = $crud->listing($page, $order, $dir, $search);

$searchable = array_values(array_filter($meta->columns, static fn ($c) => $c['index'] > 0 && $c['kind'] !== 'bool' && !$c['password']));
$flagCols = [];
foreach ($data['columns'] as $c) {
    $mc = $meta->column($c);
    if ($mc !== null && $mc['kind'] === 'bool') {
        $flagCols[] = $mc['name'];
    }
}
$keyCol = $data['columns'][0] ?? $meta->pk;
foreach ($data['columns'] as $c) {
    if (strcasecmp($c, $meta->pk) === 0) {
        $keyCol = $c;
    }
}
$canBulk = ($perm['delete']) || ($perm['update'] && $flagCols);
$state = ['pagina' => $data['page'], 'ordem' => $data['order'], 'direcao' => $data['order'] !== '' ? $data['dir'] : '',
    'busca_campo' => $search['campo'] ?? '', 'busca_valor' => $search['valor'] ?? '', 'flag' => $search ? 9 : 8];

$crumbs[] = [$search ? 'Busca' : 'Visualização'];
View::start($meta->title, $crumbs, $meta->name);
?>
  <div class="page-head">
    <div><h1><?= e($meta->title) ?></h1><p class="muted"><?= number_format($data['total'], 0, ',', '.') ?> registro(s)<?= $search ? ' encontrados' : '' ?></p></div>
    <?php if ($perm['insert']): ?>
    <a class="btn btn-primary" href="<?= e($link(['flag' => 1])) ?>"><?= View::svg('plus') ?> Incluir</a>
    <?php endif; ?>
  </div>

  <form class="card search" method="get" action="<?= e(url($self)) ?>" role="search">
    <input type="hidden" name="f_tabela" value="<?= e($meta->name) ?>">
    <input type="hidden" name="flag" value="9">
    <div class="field"><label for="busca_campo">Buscar em</label>
      <select id="busca_campo" name="busca_campo">
        <?php foreach ($searchable as $c): ?>
        <option value="<?= e($c['name']) ?>"<?= strcasecmp($c['name'], (string) ($search['campo'] ?? '')) === 0 ? ' selected' : '' ?>><?= e($c['label']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="field grow"><label for="busca_valor">Termo</label><input type="search" id="busca_valor" name="busca_valor" value="<?= e($search['valor'] ?? '') ?>" placeholder="Digite para buscar…"></div>
    <div class="field field-btn"><button class="btn btn-primary" type="submit"><?= View::svg('search') ?> Buscar</button>
      <?php if ($search): ?><a class="btn btn-ghost" href="<?= e($listUrl) ?>">Limpar</a><?php endif; ?></div>
  </form>

<?php if (!$data['rows']): ?>
  <div class="empty card"><p><strong>Ops!</strong> Nenhum resultado encontrado<?= $search ? ' em sua busca' : '' ?>.</p></div>
<?php else: ?>
  <form method="post" action="<?= e($link(['flag' => 5])) ?>" class="card table-card" data-bulk>
    <?= Csrf::field() ?>
    <?php foreach (['pagina', 'ordem', 'direcao', 'busca_campo', 'busca_valor'] as $k): ?>
      <input type="hidden" name="<?= $k ?>" value="<?= e($state[$k]) ?>">
    <?php endforeach; ?>
    <?php foreach ($flagCols as $fc): ?><input type="hidden" name="flagcols[]" value="<?= e($fc) ?>"><?php endforeach; ?>
    <div class="table-wrap">
    <table class="table">
      <thead><tr>
        <?php foreach ($data['columns'] as $c):
            $active = strcasecmp($c, $data['order']) === 0;
            $nextDir = ($active && $data['dir'] === 'ASC') ? 'DESC' : 'ASC';
            $href = $link(array_merge($state, ['ordem' => $c, 'direcao' => $nextDir, 'pagina' => 1]));
            $lbl = strcasecmp($c, $meta->pk) === 0 ? 'Código' : Meta::label($meta, $c);
        ?>
        <th scope="col"<?= $active ? ' aria-sort="' . ($data['dir'] === 'ASC' ? 'ascending' : 'descending') . '"' : '' ?>><a href="<?= e($href) ?>"><?= e($lbl) ?><?= $active ? ($data['dir'] === 'ASC' ? ' ▲' : ' ▼') : '' ?></a></th>
        <?php endforeach; ?>
        <?php if ($perm['delete']): ?><th scope="col" class="col-act">Excluir?</th><?php endif; ?>
        <?php if ($perm['update']): ?><th scope="col" class="col-act">Editar</th><?php endif; ?>
        <?php if (Build\CheckoutLinks::applies($meta)): ?><th scope="col" class="col-act">Checkout</th><?php endif; ?>
      </tr></thead>
      <tbody>
      <?php foreach ($data['rows'] as $row):
          $id = (string) ($row[$keyCol] ?? '');
      ?>
        <tr>
          <?php foreach ($data['columns'] as $ci => $c):
              $val = $row[$c] ?? null;
              $mc = $meta->column($c);
              $kind = $mc['kind'] ?? '';
          ?>
          <td data-label="<?= e(strcasecmp($c, $meta->pk) === 0 ? 'Código' : Meta::label($meta, $c)) ?>">
            <?php if ($ci === 0): ?><input type="hidden" name="ids[]" value="<?= e($id) ?>"><?php endif; ?>
            <?php if ($kind === 'bool'): ?>
              <?php if ($perm['update']): ?>
                <label class="switch sm"><input type="checkbox" name="chk[<?= e($mc['name']) ?>][<?= e($id) ?>]" value="1"<?= (string) $val === '1' ? ' checked' : '' ?> aria-label="<?= e($mc['label']) ?>"><span class="switch-ui"></span></label>
              <?php else: ?>
                <span class="pill <?= (string) $val === '1' ? 'pill-on' : 'pill-off' ?>"><?= (string) $val === '1' ? 'Sim' : 'Não' ?></span>
              <?php endif; ?>
            <?php elseif ($kind === 'date' || ($kind === '' && is_string($val) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $val))): ?>
              <?= e(date_br($val)) ?>
            <?php elseif ($kind === 'datetime'): ?>
              <?= e(date_br($val, true)) ?>
            <?php else: ?>
              <?= e(Text::excerpt((string) $val)) ?>
            <?php endif; ?>
          </td>
          <?php endforeach; ?>
          <?php if ($perm['delete']): ?>
          <td class="col-act" data-label="Excluir?"><label class="del-check"><input type="checkbox" name="del[]" value="<?= e($id) ?>" aria-label="Excluir registro <?= e($id) ?>"><?= View::svg('trash') ?></label></td>
          <?php endif; ?>
          <?php if ($perm['update']): ?>
          <td class="col-act" data-label="Editar"><a class="btn btn-sm btn-ghost" href="<?= e($link(['flag' => 3, 'codigo' => $id])) ?>"><?= View::svg('edit') ?> editar</a></td>
          <?php endif; ?>
          <?php if (Build\CheckoutLinks::applies($meta)): $cl = Build\CheckoutLinks::forProduct((int) $id); ?>
          <td class="col-act" data-label="Checkout"><span class="btn-row nowrap"><?= Build\CheckoutLinks::buttons($cl[0]['url']) ?></span></td>
          <?php endif; ?>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    </div>
    <div class="table-foot">
      <?php if ($canBulk): ?>
      <div class="btn-row">
        <button class="btn btn-primary" type="submit" data-confirm-delete>Atualizar</button>
        <button class="btn btn-ghost" type="reset">Limpar</button>
      </div>
      <?php else: ?><span></span><?php endif; ?>
      <?php if ($data['pages'] > 1): ?>
      <nav class="pager" aria-label="Páginas">
        <?php
        $p = $data['page'];
        $show = array_unique(array_filter([1, $p - 2, $p - 1, $p, $p + 1, $p + 2, $data['pages']], static fn ($x) => $x >= 1 && $x <= $data['pages']));
        sort($show);
        $prev = 0;
        if ($p > 1): ?><a href="<?= e($link(array_merge($state, ['pagina' => $p - 1]))) ?>" aria-label="Anterior">‹</a><?php endif;
        foreach ($show as $n):
            if ($prev && $n - $prev > 1): ?><span class="gap">…</span><?php endif; ?>
          <a href="<?= e($link(array_merge($state, ['pagina' => $n]))) ?>"<?= $n === $p ? ' aria-current="page" class="active"' : '' ?>><?= $n ?></a>
        <?php $prev = $n; endforeach;
        if ($p < $data['pages']): ?><a href="<?= e($link(array_merge($state, ['pagina' => $p + 1]))) ?>" aria-label="Próxima">›</a><?php endif; ?>
      </nav>
      <?php endif; ?>
    </div>
  </form>
<?php endif; ?>
<?php
View::end();
