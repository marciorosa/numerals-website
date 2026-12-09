<?php
declare(strict_types=1);

namespace Build;

/**
 * Login, migração transparente de senhas e permissões por grupo (admin_acesso).
 *
 * Senhas: o sistema antigo guardava a senha em texto puro em admin_usuario.adu_senha (CHAR 20).
 * A migração 001 cria a coluna adu_senha_hash (VARCHAR 255). No primeiro login bem-sucedido
 * com a senha antiga, o hash é gravado e, por padrão, a senha em texto puro é apagada.
 */
final class Auth
{
    public const HASH_COLUMN = 'adu_senha_hash';
    private const MAX_FAILS = 5;
    private const LOCK_SECONDS = 900;

    public static function check(): bool
    {
        return !empty($_SESSION['user']['id']);
    }

    /** @return array{id:int,name:string,login:string,group:int,admin:bool}|null */
    public static function user(): ?array
    {
        return self::check() ? $_SESSION['user'] : null;
    }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            redirect(url('login.php'));
        }
        // Usuário desativado ou removido depois do login perde o acesso.
        $row = Db::one('SELECT adu_ativo FROM admin_usuario WHERE adu_codigo = ?', [(int) $_SESSION['user']['id']]);
        if (!$row || (int) $row['adu_ativo'] !== 1) {
            Session::destroy();
            redirect(url('login.php'));
        }
    }

    public static function hashColumnExists(): bool
    {
        static $exists = null;
        return $exists ??= Db::columnExists('admin_usuario', self::HASH_COLUMN);
    }

    /** @return true|string true em caso de sucesso, ou a mensagem de erro */
    public static function attempt(string $login, string $password)
    {
        $login = trim($login);
        if ($login === '' || $password === '') {
            return 'Informe login e senha.';
        }
        if (strlen($login) > 64 || strlen($password) > 200) {
            return 'Login ou senha inválidos.';
        }
        if (self::isLocked($login)) {
            return 'Muitas tentativas. Aguarde alguns minutos e tente de novo.';
        }

        $hashCol = self::hashColumnExists();
        $cols = 'adu_codigo, adg_codigo, adu_nome, adu_login' . ($hashCol ? ', ' . self::HASH_COLUMN : '');
        // A comparação do login é feita pelo MySQL (mesma colação do sistema antigo: sem diferenciar maiúsculas).
        $user = Db::one("SELECT $cols FROM admin_usuario WHERE adu_login = ? AND adu_ativo = 1 LIMIT 1", [$login]);

        $ok = false;
        if ($user) {
            $hash = $hashCol ? (string) ($user[self::HASH_COLUMN] ?? '') : '';
            if ($hash !== '') {
                $ok = password_verify($password, $hash);
                if ($ok && password_needs_rehash($hash, PASSWORD_DEFAULT)) {
                    self::storeHash((int) $user['adu_codigo'], $password);
                }
            } else {
                // Senha antiga em texto puro: compara no próprio MySQL, como o login.php antigo
                // (mesmas regras de colação), mas com prepared statement.
                $ok = (bool) Db::value(
                    'SELECT 1 FROM admin_usuario WHERE adu_codigo = ? AND adu_senha IS NOT NULL AND adu_senha <> \'\' AND adu_senha = ?',
                    [(int) $user['adu_codigo'], $password]
                );
                if ($ok && $hashCol) {
                    self::storeHash((int) $user['adu_codigo'], $password);
                }
            }
        } else {
            // Custo de tempo semelhante quando o usuário não existe.
            password_verify($password, '$2y$10$abcdefghijklmnopqrstuuJ6S4b0PvuR0q7sHkWGmlj6b6n1y2wZW');
        }

        if (!$ok) {
            self::registerFail($login);
            return 'Login ou senha inválidos.';
        }

        self::clearFails($login);
        $group = (int) $user['adg_codigo'];
        $isAdmin = (bool) Db::value('SELECT 1 FROM admin_grupo WHERE adg_codigo = ? AND adg_admin = 1', [$group]);

        Session::regenerate();
        $_SESSION['user'] = [
            'id' => (int) $user['adu_codigo'],
            'name' => (string) $user['adu_nome'],
            'login' => (string) $user['adu_login'],
            'group' => $group,
            'admin' => $isAdmin,
        ];
        Csrf::token();
        return true;
    }

    /** Grava o hash e (por padrão) apaga a senha em texto puro. */
    public static function storeHash(int $userId, string $password): void
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        if (Env::bool('LEGACY_KEEP_PLAINTEXT', false)) {
            Db::run('UPDATE admin_usuario SET ' . self::HASH_COLUMN . ' = ? WHERE adu_codigo = ?', [$hash, $userId]);
        } else {
            Db::run('UPDATE admin_usuario SET ' . self::HASH_COLUMN . ' = ?, adu_senha = NULL WHERE adu_codigo = ?', [$hash, $userId]);
        }
    }

    public static function logout(): void
    {
        Session::destroy();
    }

    // ---------------------------------------------------------------- permissões

    /**
     * Permissões do grupo do usuário para uma tabela (pelo nome em admin_tabela.adt_nome).
     * Igual ao original: vale a soma das linhas de admin_acesso do grupo para aquele nome.
     *
     * @return array{view:bool,insert:bool,update:bool,delete:bool}
     */
    public static function permissions(string $tableName): array
    {
        $group = (int) ($_SESSION['user']['group'] ?? 0);
        $key = $group . '|' . $tableName;
        static $cache = [];
        if (isset($cache[$key])) {
            return $cache[$key];
        }
        $row = Db::one(
            'SELECT MAX(a.ada_view) v, MAX(a.ada_insert) i, MAX(a.ada_update) u, MAX(a.ada_delete) d
               FROM admin_acesso a INNER JOIN admin_tabela t ON t.adt_codigo = a.adt_codigo
              WHERE a.adg_codigo = ? AND t.adt_nome = ?',
            [$group, $tableName]
        );
        return $cache[$key] = [
            'view' => (int) ($row['v'] ?? 0) === 1,
            'insert' => (int) ($row['i'] ?? 0) === 1,
            'update' => (int) ($row['u'] ?? 0) === 1,
            'delete' => (int) ($row['d'] ?? 0) === 1,
        ];
    }

    /** Acesso a um módulo personalizado (admin_tabela.adt_query = caminho do módulo, adt_inativo = 1). */
    public static function canViewModule(string $modulePath): bool
    {
        $group = (int) ($_SESSION['user']['group'] ?? 0);
        return (bool) Db::value(
            'SELECT 1 FROM admin_acesso a INNER JOIN admin_tabela t ON t.adt_codigo = a.adt_codigo
              WHERE a.adg_codigo = ? AND a.ada_view = 1 AND t.adt_inativo = 1 AND TRIM(t.adt_query) = ? LIMIT 1',
            [$group, $modulePath]
        );
    }

    public static function requireModule(string $modulePath): void
    {
        self::requireLogin();
        if (!self::canViewModule($modulePath)) {
            Session::flash('error', 'Você não tem permissão para acessar esta página.');
            redirect(url('brazil/adm_menu.php'));
        }
    }

    // ---------------------------------------------------------------- limite de tentativas

    private static function throttleFile(string $login): string
    {
        $dir = Env::get('STORAGE_DIR', '') ?: sys_get_temp_dir();
        return rtrim($dir, '/') . '/build-login-' . hash('sha256', strtolower($login) . '|' . Security::clientIp()) . '.json';
    }

    private static function isLocked(string $login): bool
    {
        $f = self::throttleFile($login);
        if (!is_file($f)) {
            return false;
        }
        $data = json_decode((string) @file_get_contents($f), true);
        if (!is_array($data)) {
            return false;
        }
        if (($data['until'] ?? 0) > time()) {
            return true;
        }
        return false;
    }

    private static function registerFail(string $login): void
    {
        $f = self::throttleFile($login);
        $data = is_file($f) ? json_decode((string) @file_get_contents($f), true) : null;
        if (!is_array($data) || ($data['until'] ?? 0) && $data['until'] < time()) {
            $data = ['fails' => 0, 'until' => 0];
        }
        $data['fails'] = (int) ($data['fails'] ?? 0) + 1;
        if ($data['fails'] >= self::MAX_FAILS) {
            $data['until'] = time() + self::LOCK_SECONDS;
            $data['fails'] = 0;
        }
        @file_put_contents($f, json_encode($data), LOCK_EX);
        usleep(300000);
    }

    private static function clearFails(string $login): void
    {
        $f = self::throttleFile($login);
        if (is_file($f)) {
            @unlink($f);
        }
    }
}
