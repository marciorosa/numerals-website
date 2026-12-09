<?php
declare(strict_types=1);

namespace Build;

/** Links prontos do checkout (<CHECKOUT_URL>?pro=…&pla=…) na tela de Produtos. Sem CHECKOUT_URL, não aparecem. */
final class CheckoutLinks
{
    public static function applies(Meta $m): bool
    {
        return $m->name === 'commerce_produtos' && trim(Env::get('CHECKOUT_URL', '')) !== '';
    }

    public static function base(): string
    {
        return rtrim(Env::get('CHECKOUT_URL', ''), '/') . '/';
    }

    /**
     * Venda única (migração 005): um link só, sem plano. Senão, um link por plano.
     * @return list<array{label:string,url:string}>
     */
    public static function forProduct(int $id): array
    {
        static $hasCol = null, $plans = null;
        $hasCol ??= Db::columnExists('commerce_produtos', 'com_VendaUnica');
        $unica = $hasCol
            ? (int) Db::value('SELECT com_VendaUnica FROM commerce_produtos WHERE com_codigo = ?', [$id]) === 1
            : $id === 10; // sem a migração 005, o checkout trata só o produto 10 como venda única
        $plans ??= Db::all('SELECT pla_codigo, pla_Nome FROM commerce_planos ORDER BY pla_codigo');
        if ($unica || !$plans) {
            return [['label' => 'Venda única', 'url' => self::base() . '?pro=' . $id]];
        }
        $out = [];
        foreach ($plans as $p) {
            $out[] = ['label' => (string) $p['pla_Nome'], 'url' => self::base() . '?pro=' . $id . '&pla=' . (int) $p['pla_codigo']];
        }
        return $out;
    }

    public static function buttons(string $url, bool $small = true): string
    {
        $cls = $small ? 'btn btn-sm btn-ghost' : 'btn btn-ghost';
        return '<button type="button" class="' . $cls . '" data-copy="' . e($url) . '">' . View::svg('copy') . ' Copiar link</button>'
            . '<a class="' . $cls . '" href="' . e($url) . '" target="_blank" rel="noopener">' . View::svg('external') . ' Abrir</a>';
    }

    /** Quadro com os links do produto, mostrado acima do formulário de edição. */
    public static function panel(int $id): string
    {
        $html = '<section class="card links-card" aria-labelledby="h-links"><h2 id="h-links" class="card-title">Links do checkout</h2>'
            . '<p class="muted small">Use nos botões do site. '
            . (strpos(self::forProduct($id)[0]['url'], '&pla=') === false ? 'Produto de venda única: um link só, sem plano.' : 'Um link por plano.')
            . '</p><ul class="link-list">';
        foreach (self::forProduct($id) as $l) {
            $html .= '<li><span class="link-label">' . e($l['label']) . '</span><code class="link-url">' . e($l['url']) . '</code>'
                . '<span class="btn-row">' . self::buttons($l['url']) . '</span></li>';
        }
        return $html . '</ul></section>';
    }
}
