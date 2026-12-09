<?php
declare(strict_types=1);

namespace Build;

/** Peças de interface comuns aos relatórios dos módulos. */
final class Report
{
    public static function editUrl(string $table, $id): string
    {
        return url('brazil/adm_padrao.php', ['flag' => 3, 'codigo' => (string) $id, 'f_tabela' => $table]);
    }

    public static function progress(float $done, float $planned, string $tone): string
    {
        $pct = $planned > 0 ? ($done / $planned) * 100 : 0;
        $w = max(0, min(100, $pct));
        return '<div class="progress" role="progressbar" aria-valuenow="' . (int) round($pct) . '" aria-valuemin="0" aria-valuemax="100">'
            . '<span class="progress-bar ' . e($tone) . '" style="width:' . number_format($w, 1, '.', '') . '%"></span></div>'
            . '<span class="small muted">' . number_format($pct, 0, ',', '.') . '%</span>';
    }

    public static function moduleStart(string $modulePath, string $title, string $category): void
    {
        Auth::requireModule($modulePath);
        View::start($title, [[$category], [$title]], req_get('f_tabela'));
    }
}
