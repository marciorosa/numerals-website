<?php
declare(strict_types=1);

namespace Build;

/**
 * Operações do CRUD genérico (adm_padrao.php): listar, buscar, incluir, alterar, excluir
 * e atualizar campos sim/não direto na listagem. Tudo com prepared statements.
 */
final class Crud
{
    public const PER_PAGE = 25;

    private Meta $m;

    public function __construct(Meta $meta)
    {
        $this->m = $meta;
    }

    // ------------------------------------------------------------------ leitura

    /** @return array<string,mixed>|null */
    public function find(string $id): ?array
    {
        $t = Security::ident($this->m->name);
        $pk = Security::ident($this->m->pk);
        return Db::one("SELECT * FROM $t WHERE $pk = ? LIMIT 1", [$id]);
    }

    /** Valores iniciais de um novo registro (datas = hoje, como no original). */
    public function defaults(): array
    {
        $v = [];
        foreach ($this->m->columns as $c) {
            switch ($c['kind']) {
                case 'bool':
                    $v[$c['name']] = '0';
                    break;
                case 'date':
                    $v[$c['name']] = date('Y-m-d');
                    break;
                case 'datetime':
                    $v[$c['name']] = date('Y-m-d H:i:s');
                    break;
                case 'time':
                    $v[$c['name']] = date('H:i:s');
                    break;
                default:
                    $v[$c['name']] = '';
            }
        }
        return $v;
    }

    /**
     * Listagem paginada a partir da consulta configurada em admin_tabela.adt_query.
     *
     * @param array{campo?:string,valor?:string} $search
     * @return array{columns:list<string>,rows:list<array<string,mixed>>,total:int,page:int,pages:int,order:string,dir:string}
     */
    public function listing(int $page, string $order, string $dir, array $search = []): array
    {
        $base = $this->m->listQuery;
        $params = [];
        $searching = isset($search['campo']) && $search['campo'] !== '';
        if ($searching) {
            [$base, $params] = $this->searchQuery($search['campo'], (string) ($search['valor'] ?? ''));
        }

        // Nomes das colunas do resultado (consulta vazia, barata).
        $probe = Db::run('SELECT * FROM (' . $base . ') AS q LIMIT 0', $params);
        $columns = [];
        for ($i = 0; $i < $probe->columnCount(); $i++) {
            $meta = $probe->getColumnMeta($i);
            $columns[] = (string) ($meta['name'] ?? ('col' . $i));
        }
        $probe->closeCursor();

        $total = (int) Db::value('SELECT COUNT(*) FROM (' . $base . ') AS q', $params);
        $pages = max(1, (int) ceil($total / self::PER_PAGE));
        $page = min(max(1, $page), $pages);
        $offset = ($page - 1) * self::PER_PAGE;

        $dir = strtoupper($dir) === 'DESC' ? 'DESC' : 'ASC';
        $orderCol = '';
        foreach ($columns as $c) {
            if (strcasecmp($c, $order) === 0) {
                $orderCol = $c;
            }
        }

        $limitParams = array_merge($params, [self::PER_PAGE, $offset]);
        if ($orderCol !== '') {
            $sql = 'SELECT * FROM (' . $base . ') AS q ORDER BY ' . Security::ident($orderCol) . ' ' . $dir . ' LIMIT ? OFFSET ?';
            $rows = Db::all($sql, $limitParams);
        } elseif (!$searching && !preg_match('/\blimit\s+\d/i', $base)) {
            // Sem ordenação escolhida: mantém o ORDER BY da própria consulta configurada.
            $rows = Db::all($base . ' LIMIT ? OFFSET ?', $limitParams);
        } else {
            $rows = Db::all('SELECT * FROM (' . $base . ') AS q LIMIT ? OFFSET ?', $limitParams);
        }

        return compact('columns', 'rows', 'total', 'page', 'pages') + ['order' => $orderCol, 'dir' => $dir];
    }

    /**
     * Busca (flag=9 do original): filtra a consulta da listagem por um campo da tabela.
     * Chave estrangeira: procura pelo nome do registro relacionado.
     *
     * @return array{0:string,1:list<mixed>}
     */
    private function searchQuery(string $field, string $value): array
    {
        $col = $this->m->column($field);
        if ($col === null || $col['index'] === 0 || $col['kind'] === 'bool' || $col['password']) {
            return [$this->m->listQuery, []];
        }
        $t = Security::ident($this->m->name);
        $pk = Security::ident($this->m->pk);
        $c = Security::ident($col['name']);
        $joinKey = $this->resultKeyColumn();
        $sql = 'SELECT q.* FROM (' . $this->m->listQuery . ') AS q INNER JOIN ' . $t . ' AS t ON q.' . Security::ident($joinKey) . ' = t.' . $pk;
        $params = [];
        $like = '%' . addcslashes($value, '%_\\') . '%';

        if ($col['kind'] === 'fk' && $col['fk']['name_col'] !== null) {
            $sql .= ' INNER JOIN ' . Security::ident($col['fk']['name']) . ' AS f ON f.' . Security::ident($col['fk']['code_col']) . ' = t.' . $c
                . ' WHERE f.' . Security::ident($col['fk']['name_col']) . ' LIKE ?';
            $params[] = $like;
        } elseif (in_array($col['kind'], ['number', 'fk'], true)) {
            $num = str_replace(',', '.', trim($value));
            if (!is_numeric($num)) {
                $sql .= ' WHERE 1 = 0';
            } else {
                $sql .= ' WHERE t.' . $c . ' = ?';
                $params[] = $num;
            }
        } elseif ($col['kind'] === 'date') {
            $iso = date_parse_input($value);
            $sql .= $iso ? ' WHERE t.' . $c . ' = ?' : ' WHERE 1 = 0';
            if ($iso) {
                $params[] = $iso;
            }
        } else {
            $sql .= ' WHERE t.' . $c . ' LIKE ?';
            $params[] = $like;
        }
        return [$sql, $params];
    }

    /** Coluna do resultado da listagem que contém a chave primária (o original usava <abrev>_codigo). */
    private function resultKeyColumn(): string
    {
        static $cache = [];
        if (isset($cache[$this->m->name])) {
            return $cache[$this->m->name];
        }
        $probe = Db::run('SELECT * FROM (' . $this->m->listQuery . ') AS q LIMIT 0');
        $first = null;
        $found = null;
        for ($i = 0; $i < $probe->columnCount(); $i++) {
            $n = (string) ($probe->getColumnMeta($i)['name'] ?? '');
            $first ??= $n;
            if (strcasecmp($n, $this->m->pk) === 0) {
                $found = $n;
            }
        }
        return $cache[$this->m->name] = $found ?? (string) $first;
    }

    // ------------------------------------------------------------------ gravação

    /**
     * Converte e valida o POST do formulário.
     *
     * @param array<string,mixed> $input
     * @return array{0:array<string,mixed>,1:array<string,string>} [valores, erros]
     */
    public function validate(array $input, bool $isInsert): array
    {
        $values = [];
        $errors = [];
        foreach ($this->m->columns as $c) {
            if ($c['index'] === 0) {
                continue; // chave primária (auto incremento)
            }
            $name = $c['name'];
            $label = $c['label'];
            $raw = $input[$name] ?? null;
            if (is_array($raw)) {
                $raw = '';
            }
            $raw = $raw === null ? null : (string) $raw;

            if ($c['password']) {
                $pwd = (string) ($raw ?? '');
                if ($pwd === '') {
                    if ($isInsert) {
                        $errors[$name] = 'Informe a senha.';
                    }
                    continue; // em branco na alteração = manter a atual
                }
                if (strlen($pwd) < 8) {
                    $errors[$name] = 'A senha deve ter pelo menos 8 caracteres.';
                    continue;
                }
                $values['__password'][$name] = $pwd;
                continue;
            }

            switch ($c['kind']) {
                case 'bool':
                    $values[$name] = ($raw === '1') ? 1 : 0;
                    break;

                case 'number':
                case 'fk':
                    $s = str_replace(',', '.', trim((string) $raw));
                    if ($s === '') {
                        if ($c['nullable']) {
                            $values[$name] = null;
                        } else {
                            $errors[$name] = $c['kind'] === 'fk' ? 'Selecione ' . $label . '.' : 'Informe ' . $label . '.';
                        }
                    } elseif (!preg_match('/^-?\d{1,18}$/', $s)) {
                        $errors[$name] = $label . ' deve ser um número inteiro.';
                    } else {
                        $values[$name] = $s;
                    }
                    break;

                case 'date':
                case 'datetime':
                    $s = trim((string) $raw);
                    if ($s === '') {
                        if ($c['nullable']) {
                            $values[$name] = null;
                        } else {
                            $errors[$name] = 'Informe ' . $label . '.';
                        }
                        break;
                    }
                    if ($c['kind'] === 'date') {
                        $iso = date_parse_input($s);
                    } else {
                        $s = str_replace('T', ' ', $s);
                        $ts = preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}(:\d{2})?$/', $s) ? strtotime($s) : false;
                        $iso = $ts ? date('Y-m-d H:i:s', $ts) : null;
                    }
                    if ($iso === null) {
                        $errors[$name] = $label . ': data inválida.';
                    } else {
                        $values[$name] = $iso;
                    }
                    break;

                case 'time':
                    $s = trim((string) $raw);
                    if ($s === '' && $c['nullable']) {
                        $values[$name] = null;
                    } elseif (!preg_match('/^([01]\d|2[0-3]):[0-5]\d(:[0-5]\d)?$/', $s)) {
                        $errors[$name] = $label . ': hora inválida (use HH:MM).';
                    } else {
                        $values[$name] = strlen($s) === 5 ? $s . ':00' : $s;
                    }
                    break;

                default:
                    $s = Text::clean((string) ($raw ?? ''));
                    if ($c['kind'] === 'html') {
                        $s = Text::htmlEntities($s);
                    } elseif ($c['charset'] === 'latin1') {
                        $s = Text::forLatin1($s);
                    }
                    if (!in_array($c['kind'], ['html', 'textarea'], true)) {
                        $s = trim($s);
                    }
                    if (Env::bool('LEGACY_APOSTROPHE', true)) {
                        // O sistema antigo trocava ' por ´ em todo texto; o site público conta com isso.
                        $s = str_replace("'", "\u{00B4}", $s);
                    }
                    if ($c['kind'] === 'money' && $s !== '' && money_parse($s) === 0.0 && !preg_match('/^[0,.]+$/', $s)) {
                        $errors[$name] = $label . ': valor inválido (ex.: 1.234,56).';
                    }
                    if ($c['maxlen'] !== null && Text::length($s) > $c['maxlen']) {
                        $errors[$name] = $label . ': máximo de ' . $c['maxlen'] . ' caracteres.';
                    }
                    $values[$name] = $s;
            }
        }
        return [$values, $errors];
    }

    /** @param array<string,mixed> $values */
    public function insert(array $values): string
    {
        $passwords = $values['__password'] ?? [];
        unset($values['__password']);
        foreach ($passwords as $col => $pwd) {
            $this->applyPassword($values, $col, $pwd);
        }
        $cols = array_keys($values);
        $sql = 'INSERT INTO ' . Security::ident($this->m->name) . ' (' . implode(', ', array_map([Security::class, 'ident'], $cols))
            . ') VALUES (' . implode(', ', array_fill(0, count($cols), '?')) . ')';
        Db::run($sql, array_values($values));
        return (string) Db::pdo()->lastInsertId();
    }

    /** @param array<string,mixed> $values */
    public function update(string $id, array $values): void
    {
        $passwords = $values['__password'] ?? [];
        unset($values['__password']);
        foreach ($passwords as $col => $pwd) {
            $this->applyPassword($values, $col, $pwd);
        }
        if (!$values) {
            return;
        }
        $set = implode(', ', array_map(static fn ($c) => Security::ident($c) . ' = ?', array_keys($values)));
        $params = array_values($values);
        $params[] = $id;
        Db::run('UPDATE ' . Security::ident($this->m->name) . ' SET ' . $set . ' WHERE ' . Security::ident($this->m->pk) . ' = ?', $params);
    }

    /** Senha nova: grava só o hash; o campo de texto puro fica vazio. */
    private function applyPassword(array &$values, string $col, string $pwd): void
    {
        $hashCol = $this->m->passwordHashColumn($col);
        if ($hashCol === $col) {
            $values[$col] = password_hash($pwd, PASSWORD_DEFAULT); // hash na própria coluna
        } elseif ($hashCol !== null && Auth::hashColumnExists()) {
            $values[$hashCol] = password_hash($pwd, PASSWORD_DEFAULT);
            $values[$col] = null;
        } else {
            // Migração 001 ainda não aplicada: mantém o formato antigo para não travar o login.
            $values[$col] = $pwd;
        }
    }

    /** @param list<string> $ids */
    public function delete(array $ids): int
    {
        $n = 0;
        $sql = 'DELETE FROM ' . Security::ident($this->m->name) . ' WHERE ' . Security::ident($this->m->pk) . ' = ?';
        foreach ($ids as $id) {
            $n += Db::run($sql, [$id])->rowCount();
        }
        return $n;
    }

    /**
     * Campos sim/não editados na listagem (botão "Atualizar" do original).
     *
     * @param list<string> $ids registros exibidos na página
     * @param array<string,array<string,string>> $checked [coluna][id] => '1'
     * @param list<string> $columns colunas booleanas exibidas
     */
    public function updateFlags(array $ids, array $checked, array $columns): int
    {
        $n = 0;
        foreach ($columns as $colName) {
            $col = $this->m->column($colName);
            if ($col === null || $col['kind'] !== 'bool') {
                continue;
            }
            $sql = 'UPDATE ' . Security::ident($this->m->name) . ' SET ' . Security::ident($col['name']) . ' = ? WHERE '
                . Security::ident($this->m->pk) . ' = ?';
            foreach ($ids as $id) {
                $on = isset($checked[$colName][$id]) ? 1 : 0;
                $n += Db::run($sql, [$on, $id])->rowCount();
            }
        }
        return $n;
    }
}
