<?php
declare(strict_types=1);

namespace Build;

final class Session
{
    private const IDLE_LIMIT_DEFAULT = 7200; // 2 horas

    public static function start(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }
        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');
        ini_set('session.use_trans_sid', '0');
        ini_set('session.sid_length', '48');
        ini_set('session.sid_bits_per_character', '6');
        $savePath = Env::get('SESSION_SAVE_PATH', '');
        if ($savePath !== '' && is_dir($savePath) && is_writable($savePath)) {
            session_save_path($savePath);
        }
        session_name('BUILDSESSID');
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => base_path(),
            'secure' => Security::isHttps(),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();

        $idle = Env::int('SESSION_IDLE_SECONDS', self::IDLE_LIMIT_DEFAULT);
        $now = time();
        if (isset($_SESSION['_last']) && ($now - (int) $_SESSION['_last']) > $idle) {
            $_SESSION = [];
            session_regenerate_id(true);
            $_SESSION['_flash'] = [['type' => 'info', 'msg' => 'Sua sessão expirou por inatividade. Entre novamente.']];
        }
        $_SESSION['_last'] = $now;
    }

    /** Novo ID de sessão (após login), evitando fixação de sessão. */
    public static function regenerate(): void
    {
        session_regenerate_id(true);
    }

    public static function destroy(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $p['path'],
                'secure' => $p['secure'],
                'httponly' => $p['httponly'],
                'samesite' => $p['samesite'] ?? 'Lax',
            ]);
        }
        session_destroy();
    }

    public static function flash(string $type, string $msg): void
    {
        $_SESSION['_flash'][] = ['type' => $type, 'msg' => $msg];
    }

    /** @return list<array{type:string,msg:string}> */
    public static function takeFlash(): array
    {
        $f = $_SESSION['_flash'] ?? [];
        unset($_SESSION['_flash']);
        return is_array($f) ? $f : [];
    }
}
