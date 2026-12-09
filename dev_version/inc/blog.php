<?php
/**
 * Endereços amigáveis dos posts do blog.
 * numerals_slug('Tokenização abre novas portas, diz pesquisa') => 'tokenizacao-abre-novas-portas-diz-pesquisa'
 */
if (!function_exists('numerals_slug')) {
    function numerals_slug($s)
    {
        $s = (string) $s;
        if (function_exists('mb_check_encoding') && !mb_check_encoding($s, 'UTF-8')) {
            $s = mb_convert_encoding($s, 'UTF-8', 'ISO-8859-1');
        }
        $s = html_entity_decode($s, ENT_QUOTES, 'UTF-8');
        $s = strtr($s, array(
            'á' => 'a', 'à' => 'a', 'â' => 'a', 'ã' => 'a', 'ä' => 'a', 'Á' => 'a', 'À' => 'a', 'Â' => 'a', 'Ã' => 'a', 'Ä' => 'a',
            'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e', 'É' => 'e', 'È' => 'e', 'Ê' => 'e', 'Ë' => 'e',
            'í' => 'i', 'ì' => 'i', 'î' => 'i', 'ï' => 'i', 'Í' => 'i', 'Ì' => 'i', 'Î' => 'i', 'Ï' => 'i',
            'ó' => 'o', 'ò' => 'o', 'ô' => 'o', 'õ' => 'o', 'ö' => 'o', 'Ó' => 'o', 'Ò' => 'o', 'Ô' => 'o', 'Õ' => 'o', 'Ö' => 'o',
            'ú' => 'u', 'ù' => 'u', 'û' => 'u', 'ü' => 'u', 'Ú' => 'u', 'Ù' => 'u', 'Û' => 'u', 'Ü' => 'u',
            'ç' => 'c', 'Ç' => 'c', 'ñ' => 'n', 'Ñ' => 'n',
        ));
        $s = strtolower($s);
        $s = preg_replace('/[^a-z0-9]+/', '-', $s);
        return trim($s, '-');
    }

    /** Slug do post pedido, lido do próprio endereço (/blog/post/<slug>). */
    function numerals_request_slug()
    {
        $path = (string) parse_url(isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '', PHP_URL_PATH);
        return rawurldecode(basename(rtrim($path, '/')));
    }

    /**
     * Procura o post cujo título gera o mesmo slug do endereço.
     * Aceita os links antigos (com vírgula, acento etc.) e os novos.
     */
    function numerals_find_post($conexao, $slug)
    {
        $want = numerals_slug($slug);
        if ($want === '' || $want === 'post' || $want === 'index-php') {
            return null;
        }
        $res = $conexao->query('SELECT * FROM blog INNER JOIN blog_categorias ON blog.blc_codigo = blog_categorias.blc_codigo ORDER BY blo_codigo DESC');
        while ($row = $res->fetch_object()) {
            if (numerals_slug($row->blo_Nome) === $want) {
                return $row;
            }
        }
        return null;
    }
}
