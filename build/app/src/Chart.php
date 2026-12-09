<?php
declare(strict_types=1);

namespace Build;

/** Gráfico de área crédito × débito (contas_balanco), desenhado em SVG no servidor. */
final class Chart
{
    /** @param list<array{label:string,credito:float,debito:float}> $points */
    public static function area(array $points): string
    {
        if (count($points) < 2) {
            return '<p class="muted">Ainda não há dados suficientes no balanço para o gráfico.</p>';
        }
        $w = 720;
        $h = 240;
        $padL = 56;
        $padR = 12;
        $padT = 12;
        $padB = 28;
        $max = 0.0;
        foreach ($points as $p) {
            $max = max($max, $p['credito'], $p['debito']);
        }
        $max = $max <= 0 ? 1 : $max * 1.1;
        $n = count($points);
        $x = static fn (int $i): float => $padL + ($w - $padL - $padR) * ($i / ($n - 1));
        $y = static fn (float $v): float => $padT + ($h - $padT - $padB) * (1 - $v / $max);

        $series = ['credito' => 'Crédito', 'debito' => 'Débito'];
        $svg = '<svg class="chart" viewBox="0 0 ' . $w . ' ' . $h . '" role="img" aria-label="Crédito e débito por dia">';
        for ($g = 0; $g <= 4; $g++) {
            $gv = $max * $g / 4;
            $gy = $y($gv);
            $svg .= '<line class="grid" x1="' . $padL . '" x2="' . ($w - $padR) . '" y1="' . round($gy, 1) . '" y2="' . round($gy, 1) . '"/>';
            $svg .= '<text class="axis" x="' . ($padL - 6) . '" y="' . round($gy + 4, 1) . '" text-anchor="end">' . e(self::short($gv)) . '</text>';
        }
        foreach ($series as $key => $label) {
            $line = '';
            foreach ($points as $i => $p) {
                $line .= ($i ? ' L' : 'M') . round($x($i), 1) . ' ' . round($y($p[$key]), 1);
            }
            $area = $line . ' L' . round($x($n - 1), 1) . ' ' . ($h - $padB) . ' L' . $padL . ' ' . ($h - $padB) . ' Z';
            $svg .= '<path class="area area-' . $key . '" d="' . $area . '"/><path class="line line-' . $key . '" d="' . $line . '"/>';
        }
        $step = max(1, (int) ceil($n / 6));
        foreach ($points as $i => $p) {
            if ($i % $step === 0 || $i === $n - 1) {
                $svg .= '<text class="axis" x="' . round($x($i), 1) . '" y="' . ($h - 8) . '" text-anchor="middle">' . e($p['label']) . '</text>';
            }
            $svg .= '<g class="pt"><title>' . e($p['label'] . ' — Crédito R$ ' . money_fmt($p['credito']) . ' · Débito R$ ' . money_fmt($p['debito'])) . '</title>'
                . '<rect x="' . round($x($i) - 6, 1) . '" y="' . $padT . '" width="12" height="' . ($h - $padT - $padB) . '" fill="transparent"/></g>';
        }
        $svg .= '</svg>';
        $legend = '<div class="legend"><span class="key key-credito"></span>Crédito<span class="key key-debito"></span>Débito</div>';
        return $legend . $svg;
    }

    private static function short(float $v): string
    {
        if ($v >= 1000000) {
            return number_format($v / 1000000, 1, ',', '.') . ' mi';
        }
        if ($v >= 1000) {
            return number_format($v / 1000, 1, ',', '.') . ' mil';
        }
        return number_format($v, 0, ',', '.');
    }

    /** Pontos a partir de linhas de contas_balanco. */
    public static function fromBalanco(array $rows): array
    {
        $pts = [];
        foreach ($rows as $r) {
            $pts[] = [
                'label' => date_br((string) $r['cba_data']) !== '' ? substr(date_br((string) $r['cba_data']), 0, 5) : (string) $r['cba_data'],
                'credito' => (float) str_replace(',', '.', trim((string) $r['cba_credito'])),
                'debito' => (float) str_replace(',', '.', trim((string) $r['cba_debito'])),
            ];
        }
        return $pts;
    }
}
