<?php
declare(strict_types=1);

/*
 * Disparo de campanha (antigo modulos/news/envio.php).
 * Mesma regra: envia em lotes de 10 contatos do público (alv_codigo) do comunicado que ainda
 * não o receberam; sucesso marca new_codigo = comunicado; falha marca alv_codigo = 10 (removido).
 * A página continua sozinha até acabar (antes reenviava para sempre a cada 2,4 s).
 */

require dirname(__DIR__, 3) . '/app/bootstrap.php';

use Build\Csrf;
use Build\Db;
use Build\Env;
use Build\Mailer;
use Build\Report;
use Build\View;

Build\Auth::requireModule('modulos/news/envio.php');

$lote = 10;
$alvoRemovido = Env::int('DASH_ALVO_REMOVIDO', 10);
$newsletters = Db::all('SELECT new_codigo, new_Nome FROM news_newsletter WHERE new_default <> 1 ORDER BY new_codigo ASC');
$categoria = req_int('categoria', 0);
$results = [];
$error = '';
$pendentes = null;
$limiteAtingido = false;

/*
 * Limite diário de envios (padrão 1.000; mude com NEWS_LIMITE_DIARIO no .env).
 * Conta toda tentativa de envio (sucesso ou falha), por dia no fuso APP_TIMEZONE.
 * A tabela news_envio_diario é criada sozinha (ou pela migração 008).
 */
$limiteDiario = max(0, Env::int('NEWS_LIMITE_DIARIO', 1000));
$hoje = date('Y-m-d');
$contadorOk = true;
try {
    Db::run('CREATE TABLE IF NOT EXISTS news_envio_diario (
               ned_dia DATE NOT NULL PRIMARY KEY,
               ned_total INT UNSIGNED NOT NULL DEFAULT 0
             ) ENGINE=InnoDB');
    $enviadosHoje = (int) (Db::value('SELECT ned_total FROM news_envio_diario WHERE ned_dia = ?', [$hoje]) ?? 0);
} catch (Throwable $ex) {
    $contadorOk = false;
    $enviadosHoje = 0;
    error_log('[build-v2] newsletter: contador diário indisponível: ' . $ex->getMessage());
}

/** Reserva até $quer envios no dia de hoje sem passar do limite. Devolve quantos conseguiu. */
function news_reservar(string $dia, int $quer, int $limite): int
{
    $pdo = Db::pdo();
    $pdo->beginTransaction();
    try {
        Db::run('INSERT IGNORE INTO news_envio_diario (ned_dia, ned_total) VALUES (?, 0)', [$dia]);
        $total = (int) Db::value('SELECT ned_total FROM news_envio_diario WHERE ned_dia = ? FOR UPDATE', [$dia]);
        $ok = max(0, min($quer, $limite - $total));
        if ($ok > 0) {
            Db::run('UPDATE news_envio_diario SET ned_total = ned_total + ? WHERE ned_dia = ?', [$ok, $dia]);
        }
        $pdo->commit();
        return $ok;
    } catch (Throwable $ex) {
        $pdo->rollBack();
        throw $ex;
    }
}

if (is_post() && $categoria > 0) {
    Csrf::verify();
    $news = Db::one('SELECT * FROM news_newsletter WHERE new_codigo = ?', [$categoria]);
    $cfg = Db::one('SELECT * FROM news_configuracao ORDER BY nco_codigo LIMIT 1');
    $reservados = 0;
    if ($news === null) {
        $error = 'Comunicado não encontrado.';
    } elseif ($cfg === null || trim((string) $cfg['nco_Host']) === '') {
        $error = 'Configure o servidor de e-mail em Lista › Configuração.';
    } elseif (!$contadorOk) {
        $error = 'Não foi possível verificar o limite diário de envios. Nenhum e-mail foi enviado.';
    } elseif (($reservados = news_reservar($hoje, $lote, $limiteDiario)) === 0) {
        $limiteAtingido = true;
        $alvo = (int) $news['alv_codigo'];
        $pendentes = (int) Db::value('SELECT COUNT(*) FROM news_contatos WHERE new_codigo <> ? AND alv_codigo = ?', [$categoria, $alvo]);
    } else {
        $alvo = (int) $news['alv_codigo'];
        $contatos = Db::all(
            'SELECT con_codigo, con_Nome, con_Titulo, con_Assunto FROM news_contatos
              WHERE new_codigo <> ? AND alv_codigo = ? ORDER BY con_codigo LIMIT ' . $reservados,
            [$categoria, $alvo]
        );
        // Devolve as vagas reservadas que não serão usadas (menos contatos que o lote).
        if (count($contatos) < $reservados) {
            Db::run('UPDATE news_envio_diario SET ned_total = GREATEST(0, CAST(ned_total AS SIGNED) - ?) WHERE ned_dia = ?',
                [$reservados - count($contatos), $hoje]);
        }
        $mailer = new Mailer(
            trim((string) $cfg['nco_Host']),
            Env::int('SMTP_PORT', 465),
            Env::get('SMTP_SECURE', 'ssl'),
            (string) $cfg['nco_Login'],
            (string) $cfg['nco_Senha']
        );
        $removeUrl = Env::get('NEWS_REMOVE_URL', '') ?: absolute_url('newsletter.php');
        $eventos = Db::tableExists('news_eventos'); // migração 007: histórico por comunicado
        foreach ($contatos as $c) {
            $email = trim((string) $c['con_Nome']);
            $assunto = trim((string) $c['con_Assunto']) !== ''
                ? (string) $c['con_Assunto']
                : ltrim((string) strtok((string) $c['con_Titulo'], ' ') . ', ' . $news['new_Assunto'], ', ');
            $rodape = "<div style='border-top:1px solid #ececec;text-align:center;margin-top:40px;padding-top:15px;max-width:550px;margin-left:auto;margin-right:auto;line-height:130%'>"
                . "<p style='color:#586069;font-size:12px'>Este endereço de e-mail e todos os anexos são confidenciais. Se você não for o destinatário, qualquer uso, divulgação ou reprodução é estritamente proibida. Se este e-mail foi recebido por engano, "
                . "<a style='color:#24292e!important;text-decoration:none!important' href='" . e($removeUrl . '?email=' . urlencode($email) . '&n=' . $categoria) . "'>clique aqui para solicitar a exclusão permanente de nosso sistema</a>.</p></div>";
            $pixel = "<img src='" . e($removeUrl . '?emaill=' . urlencode($email) . '&n=' . $categoria) . "' width='1' height='1' style='display:none;' alt=''>";
            $corpo = str_replace('%NOME%', (string) $cfg['nco_Nome'], (string) $news['new_Html']) . $rodape . $pixel;

            if ($mailer->send((string) $cfg['nco_Email'], (string) $cfg['nco_Nome'], $email, $assunto, $corpo)) {
                Db::run('UPDATE news_contatos SET new_codigo = ? WHERE con_codigo = ?', [$categoria, (int) $c['con_codigo']]);
                if ($eventos) {
                    Db::run("INSERT IGNORE INTO news_eventos (new_codigo, con_codigo, nev_tipo, nev_data) VALUES (?, ?, 'enviado', NOW())", [$categoria, (int) $c['con_codigo']]);
                }
                $results[] = ['email' => $email, 'ok' => true, 'msg' => 'Enviado'];
            } else {
                Db::run('UPDATE news_contatos SET alv_codigo = ? WHERE con_codigo = ?', [$alvoRemovido, (int) $c['con_codigo']]);
                $results[] = ['email' => $email, 'ok' => false, 'msg' => $mailer->lastError];
                error_log('[build-v2] newsletter: falha para contato ' . $c['con_codigo'] . ': ' . $mailer->lastError);
            }
        }
        $mailer->close();
        $pendentes = (int) Db::value('SELECT COUNT(*) FROM news_contatos WHERE new_codigo <> ? AND alv_codigo = ?', [$categoria, $alvo]);
    }
    if ($contadorOk) {
        $enviadosHoje = (int) (Db::value('SELECT ned_total FROM news_envio_diario WHERE ned_dia = ?', [$hoje]) ?? 0);
        if ($pendentes !== null && $pendentes > 0 && $enviadosHoje >= $limiteDiario) {
            $limiteAtingido = true;
        }
    }
}

Report::moduleStart('modulos/news/envio.php', 'Envio de campanha', 'Lista');
$continuar = $pendentes !== null && $pendentes > 0 && $results && !$limiteAtingido;
$fmt = static fn (int $n): string => number_format($n, 0, ',', '.');
?>
  <div class="page-head"><div><h1>Envio de campanha</h1><p class="muted">Lotes de <?= $lote ?> e-mails por vez · limite de <?= $fmt($limiteDiario) ?> por dia · hoje: <?= $fmt(min($enviadosHoje, $limiteDiario)) ?> enviado(s).</p></div></div>
  <?php if ($limiteAtingido): ?><div class="alert alert-error" role="alert">Limite diário de <?= $fmt($limiteDiario) ?> e-mails atingido. Faltam <?= $fmt((int) $pendentes) ?> contato(s); dispare de novo amanhã para continuar de onde parou.</div><?php endif; ?>
  <?php if ($error !== ''): ?><div class="alert alert-error" role="alert"><?= e($error) ?></div><?php endif; ?>

  <form class="card filter" method="post" action="<?= e(url('brazil/modulos/news/envio.php')) ?>" id="campanha"<?= $continuar ? ' data-autosubmit="2400"' : '' ?>>
    <?= Csrf::field() ?>
    <div class="field grow"><label for="categoria">Comunicado</label>
      <select name="categoria" id="categoria" required>
        <?php foreach ($newsletters as $n): ?>
        <option value="<?= e($n['new_codigo']) ?>"<?= (int) $n['new_codigo'] === $categoria ? ' selected' : '' ?>><?= e($n['new_Nome']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="field field-btn">
      <button type="submit" class="btn btn-primary" data-confirm="Disparar esta campanha para todos os contatos do público?"><?= View::svg('send') ?> Disparar campanha</button>
      <?php if ($continuar): ?><button type="button" class="btn btn-ghost" data-autosubmit-stop>Pausar</button><?php endif; ?>
    </div>
  </form>

  <?php if ($pendentes !== null): ?>
  <section class="card">
    <h2 class="card-title">Status de envio</h2>
    <p class="<?= $continuar ? '' : 'muted' ?>" data-autosubmit-status>
      <?php if ($continuar): ?>Faltam <?= number_format($pendentes, 0, ',', '.') ?> contato(s). Próximo lote em instantes…
      <?php elseif ($limiteAtingido): ?>Envio pausado pelo limite diário. Faltam <?= $fmt((int) $pendentes) ?> contato(s).
      <?php elseif ($pendentes === 0): ?>Campanha concluída: todos os contatos do público foram processados.
      <?php else: ?>Nenhum contato processado neste lote.<?php endif; ?>
    </p>
    <?php if ($results): ?>
    <div class="table-wrap"><table class="table">
      <thead><tr><th>Envio</th><th>E-mail</th></tr></thead>
      <tbody>
      <?php foreach ($results as $r): ?>
        <tr><td><span class="pill <?= $r['ok'] ? 'pill-on' : 'pill-off' ?>"><?= $r['ok'] ? 'Enviado' : 'Falhou' ?></span></td>
            <td><?= e($r['email']) ?><?= $r['ok'] ? '' : ' <span class="small muted">— ' . e($r['msg']) . '</span>' ?></td></tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
    <?php endif; ?>
  </section>
  <?php endif; ?>
<?php
View::end();
