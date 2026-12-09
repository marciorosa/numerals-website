<?php
declare(strict_types=1);

namespace Build;

use RuntimeException;
use Throwable;

/**
 * Tradução automática (português → inglês e espanhol) com a API da Maritaca, para:
 *  - Blog › Insights          (tabela blog      → blog_en / blog_es)
 *  - Destaques da home        (tabela portfolio → portfolio_en / portfolio_es, seção Portfolio)
 *
 * - Ao incluir um registro no Build, a tradução roda logo depois que a página responde.
 * - Na tela de edição aparece o quadro "Traduções", com o botão "Traduzir de novo".
 * - A ligação entre o original e as versões traduzidas fica na tabela `traducao` (migração 006).
 */
final class Translator
{
    public const LINK_TABLE = 'traducao';

    private const LANGS = [
        'en' => ['label' => 'Inglês', 'target' => 'inglês dos Estados Unidos (en-US)'],
        'es' => ['label' => 'Espanhol', 'target' => 'espanhol neutro da América Latina (es-419)'],
    ];

    /**
     * O que traduzir em cada tabela.
     *  sameId  true = a versão traduzida usa o mesmo código do original (como os destaques já fazem);
     *          false = ganha código próprio (como o blog), guardado em `traducao`.
     *  short   campos curtos de texto (traduzidos juntos, em JSON), com a orientação para a tradução.
     *  html    campos de texto longo/HTML (traduzidos mantendo as tags).
     *  copy    campos copiados como estão.
     */
    private const ITEMS = [
        'blog' => [
            'noun' => 'post', 'pk' => 'blo_codigo', 'sameId' => false,
            'tables' => ['en' => 'blog_en', 'es' => 'blog_es'],
            'short' => [
                'blo_Nome' => 'o título de um artigo de blog, natural e atraente no idioma de destino, sem aspas extras',
                'blo_slug' => 'palavras-chave separadas por vírgula, na mesma quantidade e ordem, em minúsculas (se vier vazio, devolva vazio)',
            ],
            'html' => ['blo_Texto'],
            'copy' => ['blo_imagem', 'blo_Data', 'blo_conteudo'],
            'category' => ['from' => 'blc_codigo', 'en' => ['bln_codigo', 'blog_categorias_en'], 'es' => ['bls_codigo', 'blog_categorias_es']],
        ],
        'portfolio' => [
            'noun' => 'destaque', 'pk' => 'por_codigo', 'sameId' => true,
            'tables' => ['en' => 'portfolio_en', 'es' => 'portfolio_es'],
            'short' => [
                'por_Nome' => 'o nome curto do projeto ou do setor; se for nome de marca, empresa ou produto, mantenha igual',
                'por_Legenda' => 'uma frase de depoimento exibida como citação na página inicial; no máximo 255 caracteres',
            ],
            'html' => ['por_Texto'],
            'copy' => ['por_Site', 'por_imagem', 'por_Cliente', 'por_arquivo', 'por_Ordem', 'por_Ativo'],
            'langParam' => 'por_Site', // links com ?lng=pt passam a abrir no idioma da página
            'niceApostrophe' => true,  // nome e legenda não entram em endereços: o apóstrofo pode ser ’ (&rsquo;)
        ],
    ];

    private const CHUNK = 6000;
    private const STALE_SECONDS = 600;

    public static function applies(Meta $m): bool
    {
        return isset(self::ITEMS[$m->name]);
    }

    public static function noun(string $table): string
    {
        return self::ITEMS[$table]['noun'] ?? 'registro';
    }

    public static function autoEnabled(): bool
    {
        return Env::bool('TRADUCAO_AUTO', false);
    }

    /** Motivo pelo qual a tradução não pode rodar ('' = pode). */
    public static function blocker(): string
    {
        if (!Maritaca::configured()) {
            return 'Falta a chave da Maritaca (MARITACA_API_KEY) no arquivo .env.';
        }
        if (!Db::tableExists(self::LINK_TABLE)) {
            return 'Falta rodar a migração 006 (migrations/006_traducao_automatica.up.sql) no banco.';
        }
        return '';
    }

    /** @return array<string,mixed>|null */
    public static function link(string $table, int $id): ?array
    {
        return Db::one('SELECT * FROM ' . self::LINK_TABLE . ' WHERE tra_tabela = ? AND tra_codigo = ?', [$table, $id]);
    }

    public static function isRunning(?array $link): bool
    {
        return $link !== null && ($link['tra_status'] ?? '') === 'traduzindo'
            && (time() - (int) strtotime((string) ($link['tra_atualizado'] ?? ''))) < self::STALE_SECONDS;
    }

    /**
     * Marca como "traduzindo" e agenda a tradução para depois que a resposta for enviada.
     * Em servidores sem esse recurso (ex.: servidor de teste do PHP), roda antes de responder.
     */
    public static function runAfterResponse(string $table, int $id, bool $adoptLegacy = false): void
    {
        self::save($table, $id, ['tra_status' => 'traduzindo', 'tra_erro' => null]);
        register_shutdown_function(static function () use ($table, $id, $adoptLegacy): void {
            if (session_status() === PHP_SESSION_ACTIVE) {
                session_write_close();
            }
            ignore_user_abort(true);
            @set_time_limit(900);
            if (function_exists('fastcgi_finish_request')) {
                fastcgi_finish_request();
            } elseif (function_exists('litespeed_finish_request')) {
                litespeed_finish_request();
            }
            try {
                self::translate($table, $id, $adoptLegacy);
            } catch (Throwable $e) {
                error_log('[build-v2] tradução de ' . $table . ' #' . $id . ': ' . $e->getMessage());
            }
        });
    }

    /**
     * Traduz o registro para todos os idiomas e grava/atualiza as versões traduzidas.
     * $adoptLegacy (só no botão da edição, blog): reaproveita versões antigas feitas à mão com o mesmo código.
     * @return array<string,string> idioma => '' (ok) ou mensagem de erro
     */
    public static function translate(string $table, int $id, bool $adoptLegacy = false): array
    {
        $cfg = self::ITEMS[$table] ?? null;
        if ($cfg === null) {
            throw new RuntimeException('Tabela sem tradução automática: ' . $table);
        }
        $src = Db::one('SELECT * FROM ' . Security::ident($table) . ' WHERE ' . Security::ident($cfg['pk']) . ' = ?', [$id]);
        if ($src === null) {
            throw new RuntimeException(ucfirst($cfg['noun']) . ' #' . $id . ' não encontrado.');
        }
        self::save($table, $id, ['tra_status' => 'traduzindo', 'tra_erro' => null]);
        $link = self::link($table, $id) ?? [];
        $results = [];
        $updates = [];
        foreach (self::LANGS as $code => $lang) {
            try {
                $prev = isset($link['tra_' . $code]) ? (int) $link['tra_' . $code] : null;
                $updates['tra_' . $code] = self::translateInto($cfg, $src, $code, $lang['target'], $prev, $adoptLegacy);
                $results[$code] = '';
            } catch (Throwable $e) {
                $results[$code] = $e->getMessage();
                error_log('[build-v2] tradução de ' . $table . ' #' . $id . ' (' . $code . '): ' . $e->getMessage());
            }
        }
        $errors = array_filter($results);
        $msg = [];
        foreach ($errors as $code => $err) {
            $msg[] = self::LANGS[$code]['label'] . ': ' . $err;
        }
        $updates['tra_status'] = !$errors ? 'ok' : (count($errors) === count(self::LANGS) ? 'erro' : 'parcial');
        $updates['tra_erro'] = $msg ? implode("\n", $msg) : null;
        self::save($table, $id, $updates);
        return $results;
    }

    /** @param array<string,mixed> $cfg @param array<string,mixed> $src */
    private static function translateInto(array $cfg, array $src, string $code, string $target, ?int $existingId, bool $adoptLegacy): int
    {
        $row = [];

        // 1) Campos curtos, juntos
        $short = [];
        foreach (array_keys($cfg['short']) as $col) {
            $short[$col] = trim(str_replace("\u{00B4}", "'", self::decodeLetters((string) $src[$col])));
        }
        $translated = self::translateShort($short, $cfg['short'], $target);
        foreach ($short as $col => $original) {
            $row[$col] = self::forTextColumn($original === '' ? '' : $translated[$col], 255, !empty($cfg['niceApostrophe']));
        }

        // 2) Textos longos/HTML (em pedaços)
        foreach ($cfg['html'] as $col) {
            $html = self::decodeLetters((string) $src[$col]);
            $out = '';
            foreach (self::chunks($html) as $chunk) {
                $out .= self::translateHtml($chunk, $target) . "\n\n";
            }
            $out = trim($out);
            $plainIn = mb_strlen(trim(strip_tags($html)));
            if ($plainIn > 0 && mb_strlen(trim(strip_tags($out))) < $plainIn * 0.4) {
                throw new RuntimeException('a tradução do texto veio incompleta; tente de novo.');
            }
            $row[$col] = self::forHtmlColumn($out);
        }

        // 3) Campos copiados
        foreach ($cfg['copy'] as $col) {
            $row[$col] = $src[$col];
        }
        if (isset($cfg['langParam']) && is_string($row[$cfg['langParam']] ?? null)) {
            $row[$cfg['langParam']] = (string) preg_replace('/([?&]lng=)pt\b/', '${1}' . $code, $row[$cfg['langParam']]);
        }
        if (isset($cfg['category'])) {
            [$catCol, $catTable] = $cfg['category'][$code];
            $row[$catCol] = self::category((int) $src[$cfg['category']['from']], $catTable, $catCol);
        }

        $pk = $cfg['pk'];
        $table = Security::ident($cfg['tables'][$code]);
        $sourceId = (int) $src[$pk];
        if ($cfg['sameId']) {
            $existingId = $sourceId;
        } elseif ($existingId === null && $adoptLegacy) {
            // Versões antigas feitas à mão com o mesmo código e a mesma imagem (ex.: Termos de Uso, #19).
            $same = Db::value('SELECT ' . Security::ident($pk) . ' FROM ' . $table . ' WHERE ' . Security::ident($pk) . ' = ? AND blo_imagem = ?',
                [$sourceId, (string) $src['blo_imagem']]);
            $existingId = $same !== null ? (int) $same : null;
        }

        if ($existingId !== null && Db::value('SELECT 1 FROM ' . $table . ' WHERE ' . Security::ident($pk) . ' = ?', [$existingId])) {
            $set = implode(', ', array_map(static fn ($c) => Security::ident($c) . ' = ?', array_keys($row)));
            Db::run('UPDATE ' . $table . ' SET ' . $set . ' WHERE ' . Security::ident($pk) . ' = ?', array_merge(array_values($row), [$existingId]));
            return $existingId;
        }
        if ($cfg['sameId']) {
            $row = [$pk => $sourceId] + $row;
        }
        $cols = array_map([Security::class, 'ident'], array_keys($row));
        Db::run('INSERT INTO ' . $table . ' (' . implode(', ', $cols) . ') VALUES (' . implode(', ', array_fill(0, count($cols), '?')) . ')', array_values($row));
        return $cfg['sameId'] ? $sourceId : (int) Db::pdo()->lastInsertId();
    }

    /**
     * @param array<string,string> $values coluna => texto em português
     * @param array<string,string> $hints  coluna => orientação
     * @return array<string,string>
     */
    private static function translateShort(array $values, array $hints, string $target): array
    {
        if (!array_filter($values)) {
            return array_map(static fn () => '', $values);
        }
        $rules = '';
        foreach ($hints as $col => $hint) {
            $rules .= '- "' . $col . '": ' . $hint . ".\n";
        }
        $answer = Maritaca::chat([
            ['role' => 'system', 'content' => 'Você é um tradutor profissional de conteúdo de marketing, inovação e tecnologia. '
                . 'Responda somente com um objeto JSON válido, com as mesmas chaves recebidas, sem texto antes ou depois e sem blocos de código.'],
            ['role' => 'user', 'content' => 'Traduza do português do Brasil para o ' . $target . ' os valores deste JSON.' . "\n"
                . $rules . "- Mantenha nomes de marcas e produtos (ex.: Adcraft, M&C, Inovai, Lucia, Coca-Cola) como estão.\n\n"
                . json_encode($values, JSON_UNESCAPED_UNICODE)],
        ], 1000);
        $answer = self::stripFences($answer);
        if (preg_match('/\{.*\}/s', $answer, $m)) {
            $answer = $m[0];
        }
        $data = json_decode($answer, true);
        $out = [];
        foreach ($values as $col => $original) {
            $v = is_array($data) && is_string($data[$col] ?? null) ? trim($data[$col], " \t\n\"“”") : '';
            if ($original !== '' && $v === '') {
                throw new RuntimeException('não consegui ler a tradução dos campos curtos; tente de novo.');
            }
            $out[$col] = $v;
        }
        return $out;
    }

    private static function translateHtml(string $html, string $target): string
    {
        $answer = Maritaca::chat([
            ['role' => 'system', 'content' => 'Você é um tradutor profissional de conteúdo de sites sobre inovação, negócios e tecnologia. '
                . 'Você recebe um trecho de texto ou HTML em português do Brasil e devolve o MESMO conteúdo com o texto traduzido.'],
            ['role' => 'user', 'content' => 'Traduza para o ' . $target . ".\nRegras:\n"
                . "- Se houver HTML, mantenha todas as tags, na mesma ordem, e todos os atributos exatamente como estão (href, src, class, style, data-*). Se for texto simples, devolva texto simples.\n"
                . "- Traduza só o texto visível e os atributos alt e title.\n"
                . "- Não traduza URLs, códigos nem nomes de marcas e produtos (ex.: Adcraft, M&C, Inovai, Lucia).\n"
                . "- Não resuma, não acrescente nada, não comente e não use blocos de código.\n"
                . "- Responda apenas com o conteúdo traduzido.\n\n"
                . $html],
        ], 8000);
        $out = self::stripFences($answer);
        if ($out === '') {
            throw new RuntimeException('a Maritaca devolveu o texto vazio.');
        }
        return $out;
    }

    /** Divide o HTML em pedaços de até CHUNK caracteres, sempre no fim de um bloco (parágrafo, título, lista…). */
    private static function chunks(string $html): array
    {
        $parts = preg_split('#(?<=</p>|</h1>|</h2>|</h3>|</h4>|</h5>|</h6>|</ul>|</ol>|</blockquote>|</table>|</figure>|</div>|<br>|<br/>|<br />)#i', $html) ?: [$html];
        $chunks = [];
        $cur = '';
        foreach ($parts as $p) {
            if ($cur !== '' && mb_strlen($cur) + mb_strlen($p) > self::CHUNK) {
                $chunks[] = $cur;
                $cur = '';
            }
            $cur .= $p;
        }
        if (trim($cur) !== '') {
            $chunks[] = $cur;
        }
        return array_values(array_filter($chunks, static fn ($c) => trim(strip_tags($c, '<img><iframe><video>')) !== ''));
    }

    /** Converte entidades de letras (&ccedil;, &#128640;…) em caracteres, mantendo &amp; &lt; &gt; &quot; &nbsp;. */
    private static function decodeLetters(string $html): string
    {
        $keep = ['&amp;', '&lt;', '&gt;', '&quot;', '&#39;', '&#039;', '&apos;', '&nbsp;', '&#160;'];
        return (string) preg_replace_callback('/&(?:[a-zA-Z][a-zA-Z0-9]{1,31}|#\d{1,7}|#x[0-9a-fA-F]{1,6});/', static function (array $m) use ($keep): string {
            return in_array(strtolower($m[0]), $keep, true) ? $m[0] : html_entity_decode($m[0], ENT_QUOTES | ENT_HTML5, 'UTF-8');
        }, $html);
    }

    private static function stripFences(string $text): string
    {
        $text = trim($text);
        if (preg_match('/^```[a-zA-Z]*\s*\n(.*?)\n?```$/s', $text, $m)) {
            $text = trim($m[1]);
        }
        return $text;
    }

    /**
     * Mesmas regras do formulário do Build para colunas de texto latin1 (o site não aceita ': vira ´).
     * $nice: usa o apóstrofo tipográfico (&rsquo;) — só em campos que não viram endereço (URL).
     */
    private static function forTextColumn(string $value, int $max, bool $nice = false): string
    {
        $value = trim(Text::forLatin1(strip_tags(html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8'))));
        if (Env::bool('LEGACY_APOSTROPHE', true)) {
            $value = str_replace("'", $nice ? '&rsquo;' : "\u{00B4}", $value);
        }
        return mb_substr($value, 0, $max);
    }

    /**
     * Mesmas regras do editor HTML do Build (entidades). Como o site não aceita ' no texto (LEGACY_APOSTROPHE),
     * o apóstrofo vira o tipográfico (’, &rsquo;), que fica certo em inglês ("It’s"); só no texto, fora das tags.
     */
    private static function forHtmlColumn(string $html): string
    {
        $html = Text::htmlEntities($html);
        if (Env::bool('LEGACY_APOSTROPHE', true)) {
            $html = (string) preg_replace_callback('/(^|>)([^<]*)/', static fn (array $m) => $m[1] . str_replace("'", '&rsquo;', $m[2]), $html);
        }
        return $html;
    }

    /** Mesma categoria (mesmo código) no idioma de destino; se não existir, a primeira cadastrada. */
    private static function category(int $code, string $catTable, string $catCol): int
    {
        $t = Security::ident($catTable);
        $c = Security::ident($catCol);
        if (Db::value('SELECT 1 FROM ' . $t . ' WHERE ' . $c . ' = ?', [$code])) {
            return $code;
        }
        return (int) (Db::value('SELECT MIN(' . $c . ') FROM ' . $t) ?? 0);
    }

    /** @param array<string,mixed> $fields */
    private static function save(string $table, int $id, array $fields): void
    {
        $fields['tra_atualizado'] = date('Y-m-d H:i:s');
        if (!self::link($table, $id)) {
            Db::run('INSERT INTO ' . self::LINK_TABLE . ' (tra_tabela, tra_codigo) VALUES (?, ?)', [$table, $id]);
        }
        $set = implode(', ', array_map(static fn ($c) => Security::ident($c) . ' = ?', array_keys($fields)));
        Db::run('UPDATE ' . self::LINK_TABLE . ' SET ' . $set . ' WHERE tra_tabela = ? AND tra_codigo = ?', array_merge(array_values($fields), [$table, $id]));
    }

    /** Onde ver a versão traduzida no site. @return array{0:string,1:string}|null [url, rótulo] */
    public static function publicLink(string $table, string $code, int $translatedId): ?array
    {
        $site = rtrim(Env::get('SITE_URL', ''), '/');
        if ($table === 'portfolio') {
            return Db::value('SELECT 1 FROM ' . Security::ident(self::ITEMS[$table]['tables'][$code]) . ' WHERE por_codigo = ?', [$translatedId])
                ? [$site . '/' . $code . '/', 'Página inicial'] : null;
        }
        $title = Db::value('SELECT blo_Nome FROM ' . Security::ident(self::ITEMS['blog']['tables'][$code]) . ' WHERE blo_codigo = ?', [$translatedId]);
        if ($title === null) {
            return null;
        }
        $slug = (string) iconv('UTF-8', 'ASCII//TRANSLIT', html_entity_decode((string) $title, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        $slug = strtolower(trim((string) preg_replace('/[^a-zA-Z0-9\/_|+ -]/', '', $slug), '-'));
        $slug = (string) preg_replace('/[\/_|+ -]+/', '-', $slug);
        return [$site . '/' . $code . '/insights/' . $slug, 'Post'];
    }

    /** Quadro "Traduções" mostrado acima do formulário de edição. */
    public static function panel(string $table, int $id, bool $canUpdate): string
    {
        $noun = self::noun($table);
        $html = '<section class="card links-card" aria-labelledby="h-trad"><h2 id="h-trad" class="card-title">Traduções (inglês e espanhol)</h2>';
        $blocker = self::blocker();
        if ($blocker !== '') {
            return $html . '<p class="muted small">A tradução automática está desligada. ' . e($blocker) . '</p></section>';
        }
        $link = self::link($table, $id);
        $running = self::isRunning($link);
        $status = (string) ($link['tra_status'] ?? '');
        if ($status === '') {
            $html .= '<p class="muted small">Este ' . e($noun) . ' ainda não foi traduzido pelo Build.</p>';
        } elseif ($running) {
            $html .= '<p class="small"><span class="pill pill-info">Traduzindo…</span> Leva de 1 a 3 minutos. '
                . '<a href="' . e(url('brazil/adm_padrao.php', ['f_tabela' => $table, 'flag' => 3, 'codigo' => $id])) . '">Atualizar esta página</a> para ver o resultado.</p>';
        } else {
            $pill = ['ok' => ['pill-on', 'Traduzido'], 'parcial' => ['pill-warn', 'Traduzido em parte'], 'erro' => ['pill-off', 'Erro na tradução'],
                'traduzindo' => ['pill-warn', 'Tradução interrompida']][$status] ?? ['pill-off', $status];
            $html .= '<p class="small"><span class="pill ' . $pill[0] . '">' . e($pill[1]) . '</span> em '
                . e(date_br((string) $link['tra_atualizado'], true)) . '</p>';
        }
        if ($link !== null && !$running) {
            $items = '';
            foreach (self::LANGS as $code => $lang) {
                $tid = isset($link['tra_' . $code]) ? (int) $link['tra_' . $code] : 0;
                $pub = $tid > 0 ? self::publicLink($table, $code, $tid) : null;
                if ($pub !== null) {
                    $items .= '<li><span class="link-label">' . e($lang['label']) . '</span><code class="link-url">' . e($pub[0]) . '</code>'
                        . '<span class="btn-row"><a class="btn btn-sm btn-ghost" href="' . e($pub[0]) . '" target="_blank" rel="noopener">'
                        . View::svg('external') . ' Abrir</a></span></li>';
                }
            }
            if ($items !== '') {
                $html .= '<ul class="link-list">' . $items . '</ul>';
            }
            if (!empty($link['tra_erro'])) {
                $html .= '<div class="alert alert-error small" role="alert">' . nl2br(e((string) $link['tra_erro'])) . '</div>';
            }
        }
        if ($canUpdate && !$running) {
            $html .= '<form method="post" action="' . e(url('brazil/modulos/traducao/traduzir.php')) . '" class="btn-row" style="margin-top:12px">'
                . Csrf::field() . '<input type="hidden" name="f_tabela" value="' . e($table) . '"><input type="hidden" name="codigo" value="' . $id . '">'
                . '<button class="btn btn-ghost" type="submit" data-confirm="Traduzir este ' . e($noun) . ' de novo? As versões em inglês e espanhol serão substituídas pela nova tradução.">'
                . View::svg('globe') . ' ' . ($status === '' ? 'Traduzir agora' : 'Traduzir de novo') . '</button>'
                . '<span class="muted small">Salve as alterações antes de traduzir.</span></form>';
        }
        return $html . '</section>';
    }
}
