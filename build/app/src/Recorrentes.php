<?php
declare(strict_types=1);

namespace Build;

/**
 * Lançamentos mensais (flag Mensal, migração 002) ainda não lançados no período.
 *
 * Para cada conta/recebível marcado como mensal, o último lançamento serve de modelo. Em cada mês
 * do período posterior ao do modelo em que não existe lançamento com o mesmo nome e grupo, aparece
 * um "previsto" com o mesmo valor, grupo e dia do mês. "Lançar" cria o registro de verdade (a confirmar).
 */
final class Recorrentes
{
    private const KINDS = [
        'pagar' => ['table' => 'contas_pagamentos', 'p' => 'fpa', 'gtable' => 'contas_grupos', 'g' => 'fgr', 'arquivo' => true],
        'receber' => ['table' => 'contas_recebimentos', 'p' => 'fre', 'gtable' => 'contas_frentes', 'g' => 'ffr', 'arquivo' => false],
    ];

    public static function table(string $kind): string
    {
        return self::KINDS[$kind]['table'];
    }

    public static function enabled(string $kind): bool
    {
        $k = self::KINDS[$kind];
        return Db::columnExists($k['table'], $k['p'] . '_mensal');
    }

    /**
     * @return list<array{origem:int,nome:string,valor:string,data:string,grupo:int,grupo_nome:string}>
     */
    public static function previstos(string $kind, string $from, string $to): array
    {
        if (!isset(self::KINDS[$kind]) || !self::enabled($kind)) {
            return [];
        }
        $k = self::KINDS[$kind];
        [$t, $p, $gt, $g] = [$k['table'], $k['p'], $k['gtable'], $k['g']];

        // Modelos: o lançamento mensal mais recente (até o fim do período) de cada nome + grupo
        $rows = Db::all(
            "SELECT x.{$p}_codigo AS id, x.{$p}_nome AS nome, x.{$p}_valor AS valor, x.{$p}_Data AS data, x.{$g}_codigo AS grupo, gr.{$g}_nome AS grupo_nome
               FROM $t x LEFT JOIN $gt gr ON gr.{$g}_codigo = x.{$g}_codigo
              WHERE x.{$p}_mensal = 1 AND x.{$p}_Data <= ?
              ORDER BY x.{$p}_Data ASC, x.{$p}_codigo ASC",
            [$to]
        );
        $modelos = [];
        foreach ($rows as $r) {
            $modelos[self::key((string) $r['nome'], (int) $r['grupo'])] = $r; // fica o mais recente
        }
        if (!$modelos) {
            return [];
        }

        // O que já existe em cada mês do período (qualquer lançamento com o mesmo nome e grupo)
        $ini = substr($from, 0, 7) . '-01';
        $fim = date('Y-m-t', (int) strtotime($to));
        $existe = [];
        foreach (Db::all(
            "SELECT {$p}_nome AS nome, {$g}_codigo AS grupo, DATE_FORMAT({$p}_Data, '%Y-%m') AS ym FROM $t WHERE {$p}_Data BETWEEN ? AND ?",
            [$ini, $fim]
        ) as $r) {
            $existe[self::key((string) $r['nome'], (int) $r['grupo']) . '|' . $r['ym']] = true;
        }

        $out = [];
        foreach ($modelos as $key => $m) {
            $dia = (int) substr((string) $m['data'], 8, 2);
            $mesModelo = substr((string) $m['data'], 0, 7);
            for ($ym = substr($from, 0, 7); $ym <= substr($to, 0, 7); $ym = date('Y-m', (int) strtotime($ym . '-01 +1 month'))) {
                if ($ym <= $mesModelo || isset($existe[$key . '|' . $ym])) {
                    continue;
                }
                $data = $ym . '-' . sprintf('%02d', min(max(1, $dia), (int) date('t', (int) strtotime($ym . '-01'))));
                if ($data < $from || $data > $to) {
                    continue;
                }
                $out[] = [
                    'origem' => (int) $m['id'], 'nome' => (string) $m['nome'], 'valor' => (string) $m['valor'],
                    'data' => $data, 'grupo' => (int) $m['grupo'], 'grupo_nome' => (string) ($m['grupo_nome'] ?? ''),
                ];
            }
        }
        usort($out, static fn ($a, $b) => [$a['data'], $a['nome']] <=> [$b['data'], $b['nome']]);
        return $out;
    }

    public static function total(array $previstos): float
    {
        $s = 0.0;
        foreach ($previstos as $r) {
            $s += money_parse($r['valor']);
        }
        return $s;
    }

    /** Cria o lançamento previsto (a confirmar, mensal). Devolve false se já existir no mês ou o modelo for inválido. */
    public static function lancar(string $kind, int $origem, string $data): bool
    {
        if (!isset(self::KINDS[$kind]) || !self::enabled($kind) || date_parse_input($data) !== $data) {
            return false;
        }
        $k = self::KINDS[$kind];
        [$t, $p, $g] = [$k['table'], $k['p'], $k['g']];
        $m = Db::one("SELECT {$p}_nome AS nome, {$p}_valor AS valor, {$p}_Data AS data, {$g}_codigo AS grupo FROM $t WHERE {$p}_codigo = ? AND {$p}_mensal = 1", [$origem]);
        if (!$m || substr($data, 0, 7) <= substr((string) $m['data'], 0, 7)) {
            return false;
        }
        $ja = Db::value(
            "SELECT 1 FROM $t WHERE LOWER(TRIM({$p}_nome)) = LOWER(TRIM(?)) AND {$g}_codigo = ? AND {$p}_Data BETWEEN ? AND ? LIMIT 1",
            [$m['nome'], (int) $m['grupo'], substr($data, 0, 7) . '-01', date('Y-m-t', (int) strtotime($data))]
        );
        if ($ja) {
            return false;
        }
        $cols = "{$p}_nome, {$p}_valor, {$p}_Data, {$g}_codigo, {$p}_confirmar, {$p}_mensal" . ($k['arquivo'] ? ", {$p}_arquivo" : '');
        $vals = '?, ?, ?, ?, 0, 1' . ($k['arquivo'] ? ", ''" : '');
        Db::run("INSERT INTO $t ($cols) VALUES ($vals)", [$m['nome'], $m['valor'], $data, (int) $m['grupo']]);
        return true;
    }

    private static function key(string $nome, int $grupo): string
    {
        return mb_strtolower(trim($nome), 'UTF-8') . '|' . $grupo;
    }

    /** Tabela de previstos com botões Lançar / Lançar todos (formulário para lancar.php). */
    public static function section(string $kind, array $previstos, string $voltar, bool $podeLancar): string
    {
        if (!$previstos) {
            return '';
        }
        $titulo = $kind === 'pagar' ? 'Pagamentos mensais ainda não lançados' : 'Recebimentos mensais ainda não lançados';
        $grupoLbl = $kind === 'pagar' ? 'Contas' : 'Fonte';
        $sinal = $kind === 'pagar' ? '-' : '';
        $html = '<section class="card table-card" aria-labelledby="h-prev-' . $kind . '">'
            . '<h2 class="card-title" id="h-prev-' . $kind . '">' . e($titulo) . ' <span class="pill pill-warn">previstos</span></h2>'
            . '<p class="muted small" style="padding:0 18px">Marcados como Mensal e ainda sem lançamento no mês. Valor, grupo e dia repetem o último lançamento.</p>'
            . '<form method="post" action="' . e(url('brazil/modulos/contas/lancar.php')) . '">' . Csrf::field()
            . '<input type="hidden" name="tipo" value="' . e($kind) . '"><input type="hidden" name="voltar" value="' . e($voltar) . '">'
            . '<div class="table-wrap"><table class="table"><thead><tr><th>Lançamento</th><th class="num">Valor</th><th>Data prevista</th><th>' . e($grupoLbl) . '</th>'
            . ($podeLancar ? '<th class="col-act"></th>' : '') . '</tr></thead><tbody>';
        foreach ($previstos as $r) {
            $item = $r['origem'] . '|' . $r['data'];
            $html .= '<tr class="row-pending"><td data-label="Lançamento">' . e($r['nome']) . ' <span class="pill pill-info">mensal</span> <span class="pill pill-warn">previsto</span></td>'
                . '<td data-label="Valor" class="num">R$ ' . e($r['valor']) . '</td>'
                . '<td data-label="Data">' . e(date_br($r['data'])) . '</td>'
                . '<td data-label="' . e($grupoLbl) . '">' . e($r['grupo_nome']) . '</td>'
                . ($podeLancar ? '<td class="col-act"><input type="hidden" name="todos[]" value="' . e($item) . '">'
                    . '<button class="btn btn-sm btn-ghost" type="submit" name="itens[]" value="' . e($item) . '">Lançar</button></td>' : '')
                . '</tr>';
        }
        $html .= '</tbody><tfoot><tr><td>Total previsto</td><td class="num"><strong>R$ ' . $sinal . money_fmt(self::total($previstos)) . '</strong></td><td colspan="' . ($podeLancar ? 3 : 2) . '">'
            . ($podeLancar ? '<button class="btn btn-sm btn-primary" type="submit" name="lancar_todos" value="1">Lançar todos (' . count($previstos) . ')</button>' : '')
            . '</td></tr></tfoot></table></div></form></section>';
        return $html;
    }
}
