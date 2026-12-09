<?php
// PHP 8.1+ lança exceção em erro de mysqli por padrão (gera erro 500); volta ao comportamento antigo.
mysqli_report(MYSQLI_REPORT_OFF);

if (!class_exists('NumeralsDb', false)) {
    /** Resultado vazio devolvido quando uma consulta falha (ex.: tabela ainda não importada). */
    class NumeralsEmptyResult
    {
        public $num_rows = 0;
        public $field_count = 0;
        public function fetch_object() { return null; }
        public function fetch_assoc() { return null; }
        public function fetch_array() { return null; }
        public function fetch_row() { return null; }
        public function fetch_all() { return array(); }
        public function free() {}
        public function close() {}
    }

    /**
     * mysqli que não derruba a página: se a consulta falhar, registra no error_log
     * e devolve um resultado vazio em vez de false (no PHP 8, false->fetch_object() é erro fatal).
     */
    class NumeralsDb extends mysqli
    {
        #[\ReturnTypeWillChange]
        public function query($query, $result_mode = MYSQLI_STORE_RESULT)
        {
            $r = parent::query($query, $result_mode);
            if ($r === false) {
                error_log('[Numerals] Falha na consulta: ' . $this->error . ' | SQL: ' . substr((string) $query, 0, 300));
                return new NumeralsEmptyResult();
            }
            return $r;
        }
    }
}

$conexao = @new NumeralsDb($host, $user, $pswd, $db, isset($port) ? $port : null);

if (mysqli_connect_errno()) {
    error_log('[Numerals] Falha na conexão com o banco: ' . mysqli_connect_error());
    printf("Connect failed: %s\n", mysqli_connect_error());
    exit();
}

?>
