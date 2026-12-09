<?php
declare(strict_types=1);

namespace Build;

/**
 * Metadados do CRUD genérico, lidos das tabelas admin_* (o mesmo modelo do sistema antigo):
 *  - admin_tabela: tabela, título (adt_retorno), abreviação (prefixo das colunas), consulta da listagem;
 *  - admin_nome:   rótulos dos campos (sem o prefixo);
 *  - admin_campo:  campos ocultos no formulário;
 *  - colunas:      INFORMATION_SCHEMA, na ordem da tabela (a 1ª coluna é a chave primária).
 */
final class Meta
{
    /** @var array<string,mixed> */
    public array $table;
    public string $name;
    public string $abbr;
    public string $title;
    public string $listQuery;
    public int $code;
    /** @var list<array<string,mixed>> */
    public array $columns = [];
    /** @var array<string,array<string,mixed>> */
    public array $byName = [];
    public string $pk;

    /** Colunas com tratamento especial de senha: coluna em texto => coluna de hash. */
    private const PASSWORD_FIELDS = [
        'admin_usuario' => ['adu_senha' => Auth::HASH_COLUMN],
        // Clientes do checkout: o hash fica na própria coluna (o login do checkout converte as senhas antigas)
        'crm_cliente' => ['cli_Senha' => 'cli_Senha'],
    ];

    private function __construct()
    {
    }

    public static function load(string $tableName): ?self
    {
        if (!preg_match('/^[A-Za-z0-9_]{1,64}$/', $tableName)) {
            return null;
        }
        $row = Db::one(
            'SELECT * FROM admin_tabela WHERE adt_nome = ? ORDER BY adt_inativo ASC, adt_codigo ASC LIMIT 1',
            [$tableName]
        );
        if (!$row || (int) $row['adt_inativo'] === 1 || !Db::tableExists($tableName)) {
            return null;
        }
        $m = new self();
        $m->table = $row;
        $m->name = $tableName;
        $m->abbr = (string) $row['adt_abreviacao'];
        $m->title = (string) $row['adt_retorno'];
        $m->listQuery = rtrim(trim((string) $row['adt_query']), ';');
        $m->code = (int) $row['adt_codigo'];

        $cols = Db::all(
            'SELECT COLUMN_NAME, DATA_TYPE, COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, CHARACTER_MAXIMUM_LENGTH, CHARACTER_SET_NAME, EXTRA
               FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? ORDER BY ORDINAL_POSITION',
            [$tableName]
        );
        $hidden = [];
        foreach (Db::all('SELECT adp_nome FROM admin_campo WHERE adt_codigo = ?', [$m->code]) as $h) {
            $hidden[strtolower(trim((string) $h['adp_nome']))] = true;
        }
        $hashCols = array_values(self::PASSWORD_FIELDS[$tableName] ?? []);

        foreach ($cols as $i => $c) {
            $name = (string) $c['COLUMN_NAME'];
            if (in_array($name, $hashCols, true) && !isset(self::PASSWORD_FIELDS[$tableName][$name])) {
                continue; // nunca aparece no formulário
            }
            $col = [
                'name' => $name,
                'index' => $i,
                'data_type' => strtolower((string) $c['DATA_TYPE']),
                'column_type' => strtolower((string) $c['COLUMN_TYPE']),
                'nullable' => $c['IS_NULLABLE'] === 'YES',
                'default' => $c['COLUMN_DEFAULT'],
                'maxlen' => $c['CHARACTER_MAXIMUM_LENGTH'] !== null ? (int) $c['CHARACTER_MAXIMUM_LENGTH'] : null,
                'charset' => strtolower((string) ($c['CHARACTER_SET_NAME'] ?? '')),
                'hidden' => isset($hidden[strtolower($name)]),
                'password' => isset(self::PASSWORD_FIELDS[$tableName][$name]),
            ];
            $col += self::classify($m, $col);
            $m->columns[] = $col;
            $m->byName[strtolower($name)] = $col;
        }
        $m->pk = (string) ($m->columns[0]['name'] ?? '');
        return $m->pk === '' ? null : $m;
    }

    /**
     * Mesmas regras do brazil.php antigo para decidir o tipo de campo.
     * @return array<string,mixed>
     */
    private static function classify(self $m, array $col): array
    {
        $name = $col['name'];
        $prefix = substr($name, 0, 3);
        $rest = substr($name, 4);
        $dt = $col['data_type'];
        $out = ['kind' => 'text', 'fk' => null, 'label' => self::label($m, $name)];

        $isInt = in_array($dt, ['tinyint', 'smallint', 'mediumint', 'int', 'integer', 'bigint'], true);
        if ($isInt) {
            // int(4)/tinyint(4) era tratado como booleano (mysql_field_len == 4).
            if (preg_match('/^(tiny|small|medium|big)?int\(4\)/', $col['column_type'])) {
                $out['kind'] = 'bool';
            } elseif (strcasecmp($prefix, $m->abbr) === 0) {
                $out['kind'] = 'number';
            } else {
                $fk = self::foreignTable($prefix);
                if ($fk) {
                    $out['kind'] = 'fk';
                    $out['fk'] = $fk;
                } else {
                    $out['kind'] = 'number';
                }
            }
            return $out;
        }
        if ($dt === 'date') {
            $out['kind'] = 'date';
            return $out;
        }
        if ($dt === 'datetime') {
            $out['kind'] = 'datetime';
            return $out;
        }
        if ($dt === 'time') {
            $out['kind'] = 'time';
            return $out;
        }
        if (in_array($dt, ['text', 'tinytext', 'mediumtext', 'longtext', 'blob', 'mediumblob', 'longblob'], true)) {
            $out['kind'] = 'html';
            return $out;
        }

        $label = $out['label'];
        if ($label === 'Valor') {
            $out['kind'] = 'money';
        } elseif ($label === 'CPF') {
            $out['kind'] = 'cpf';
        } elseif ($label === 'CEP') {
            $out['kind'] = 'cep';
        } elseif ($label === 'Telefone') {
            $out['kind'] = 'phone';
        } elseif ($label === 'hora') {
            $out['kind'] = 'time';
        } elseif (substr($rest, 0, 6) === 'estado') {
            $out['kind'] = 'uf';
        } elseif (substr($rest, 0, 9) === 'documento' || substr($rest, 0, 7) === 'arquivo') {
            $out['kind'] = 'file';
        } elseif (substr($rest, 0, 6) === 'imagem') {
            $out['kind'] = 'image';
        } elseif (substr($rest, 0, 5) === 'audio') {
            $out['kind'] = 'audio';
        } elseif ($col['maxlen'] !== null && $col['maxlen'] > 1000) {
            $out['kind'] = 'textarea'; // ex.: varchar(30000) das propostas
        }
        return $out;
    }

    /** @return array{name:string,abbr:string,title:string,code_col:string,name_col:?string}|null */
    public static function foreignTable(string $prefix): ?array
    {
        static $cache = [];
        $k = strtolower($prefix);
        if (array_key_exists($k, $cache)) {
            return $cache[$k];
        }
        $row = Db::one(
            'SELECT adt_nome, adt_abreviacao, adt_retorno FROM admin_tabela WHERE adt_abreviacao = ? ORDER BY adt_inativo ASC, adt_codigo ASC LIMIT 1',
            [$prefix]
        );
        if (!$row || !preg_match('/^[A-Za-z0-9_]{1,64}$/', (string) $row['adt_nome']) || !Db::tableExists((string) $row['adt_nome'])) {
            return $cache[$k] = null;
        }
        $abbr = (string) $row['adt_abreviacao'];
        $codeCol = $abbr . '_codigo';
        if (!Db::columnExists((string) $row['adt_nome'], $codeCol)) {
            return $cache[$k] = null;
        }
        $nameCol = Db::columnExists((string) $row['adt_nome'], $abbr . '_nome') ? $abbr . '_nome' : null;
        return $cache[$k] = [
            'name' => (string) $row['adt_nome'],
            'abbr' => $abbr,
            'title' => (string) $row['adt_retorno'],
            'code_col' => $codeCol,
            'name_col' => $nameCol,
        ];
    }

    /** Rótulo do campo: tabela relacionada (chave estrangeira) ou admin_nome, como no original. */
    public static function label(?self $m, string $column): string
    {
        $prefix = substr($column, 0, 3);
        $rest = substr($column, 4);
        if ($m !== null && strcasecmp($prefix, $m->abbr) !== 0) {
            $fk = self::foreignTable($prefix);
            if ($fk) {
                return $fk['title'];
            }
        }
        static $names = null;
        if ($names === null) {
            $names = [];
            foreach (Db::all('SELECT adn_nome, adn_retorno FROM admin_nome') as $r) {
                $names[strtolower(trim((string) $r['adn_nome']))] = trim((string) $r['adn_retorno']);
            }
        }
        $key = strtolower($rest);
        if (isset($names[$key]) && $names[$key] !== '') {
            return $names[$key];
        }
        return $rest !== '' ? $rest : $column;
    }

    /** @return array<string,mixed>|null */
    public function column(string $name): ?array
    {
        return $this->byName[strtolower($name)] ?? null;
    }

    public function passwordHashColumn(string $col): ?string
    {
        return self::PASSWORD_FIELDS[$this->name][$col] ?? null;
    }

    /** @return list<array{value:string,label:string}> */
    public static function fkOptions(array $fk): array
    {
        $t = Security::ident($fk['name']);
        $c = Security::ident($fk['code_col']);
        $n = $fk['name_col'] !== null ? Security::ident($fk['name_col']) : $c;
        $rows = Db::all("SELECT $c AS v, $n AS l FROM $t ORDER BY $n LIMIT 5000");
        return array_map(static fn ($r) => ['value' => (string) $r['v'], 'label' => (string) $r['l']], $rows);
    }
}
