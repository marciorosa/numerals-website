<?php
declare(strict_types=1);

namespace Build;

final class Csrf
{
    public static function token(): string
    {
        if (empty($_SESSION['_csrf']) || !is_string($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf'];
    }

    public static function field(): string
    {
        return '<input type="hidden" name="_token" value="' . e(self::token()) . '">';
    }

    public static function valid(?string $token): bool
    {
        return is_string($token) && $token !== '' && isset($_SESSION['_csrf'])
            && hash_equals((string) $_SESSION['_csrf'], $token);
    }

    /** Interrompe a requisição se o token do formulário (ou do cabeçalho X-CSRF-Token) não conferir. */
    public static function verify(): void
    {
        $token = $_POST['_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null);
        if (!self::valid(is_string($token) ? $token : null)) {
            http_response_code(419);
            header('Content-Type: text/html; charset=UTF-8');
            echo '<!doctype html><meta charset="utf-8"><title>Sessão expirada</title>'
                . '<p style="font-family:system-ui;margin:15vh auto;max-width:520px">O formulário expirou ou é inválido. '
                . '<a href="javascript:history.back()">Volte</a>, recarregue a página e tente de novo.</p>';
            exit;
        }
    }
}
