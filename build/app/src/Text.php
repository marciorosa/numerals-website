<?php
declare(strict_types=1);

namespace Build;

/** Normaliza o texto antes de gravar, preservando a codificação usada nas tabelas antigas (latin1). */
final class Text
{
    /** Caracteres comuns fora do latin1 que viram '?' no banco: troca por equivalentes. */
    private const TRANSLIT = [
        "\u{2018}" => "'", "\u{2019}" => "'", "\u{201A}" => "'", "\u{201C}" => '"', "\u{201D}" => '"',
        "\u{201E}" => '"', "\u{2013}" => '-', "\u{2014}" => '-', "\u{2026}" => '...', "\u{2022}" => '-',
        "\u{20AC}" => 'EUR', "\u{2122}" => '(TM)', "\u{00A0}" => ' ',
    ];

    public static function clean(string $value): string
    {
        if (!mb_check_encoding($value, 'UTF-8')) {
            $value = mb_convert_encoding($value, 'UTF-8', 'Windows-1252');
        }
        return str_replace("\0", '', $value);
    }

    /**
     * HTML de editor rico: converte caracteres não-ASCII em entidades (&ccedil;, &atilde;…),
     * como o CKEditor do sistema antigo fazia — por isso o blog está gravado assim.
     * Também evita perda de caracteres (emojis etc.) nas colunas latin1.
     */
    public static function htmlEntities(string $html): string
    {
        static $map = null;
        if ($map === null) {
            $map = [];
            foreach (get_html_translation_table(HTML_ENTITIES, ENT_QUOTES | ENT_HTML401, 'UTF-8') as $char => $entity) {
                if (strlen($char) > 1) {
                    $map[$char] = $entity;
                }
            }
        }
        $html = self::clean($html);
        return (string) preg_replace_callback('/[^\x00-\x7F]/u', static function (array $m) use ($map): string {
            return $map[$m[0]] ?? '&#' . mb_ord($m[0], 'UTF-8') . ';';
        }, $html);
    }

    /** Texto simples para coluna latin1: troca o que o latin1 não representa. */
    public static function forLatin1(string $value): string
    {
        $value = strtr(self::clean($value), self::TRANSLIT);
        return (string) preg_replace_callback('/[^\x00-\x{FF}]/u', static fn () => '?', $value);
    }

    public static function length(string $value): int
    {
        return mb_strlen($value, 'UTF-8');
    }

    /** Resumo de texto/HTML para a listagem. */
    public static function excerpt(string $value, int $max = 120): string
    {
        $plain = trim((string) preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($value), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
        return mb_strlen($plain) > $max ? mb_substr($plain, 0, $max - 1) . '…' : $plain;
    }
}
