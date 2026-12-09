<?php
declare(strict_types=1);

namespace Build;

/** Campos do formulário do CRUD genérico, escolhidos pelo tipo da coluna (ver Meta::classify). */
final class Form
{
    private const UFS = ['AC', 'AL', 'AM', 'AP', 'BA', 'CE', 'DF', 'ES', 'GO', 'MA', 'MG', 'MS', 'MT', 'PA', 'PB', 'PE',
        'PI', 'PR', 'RJ', 'RN', 'RO', 'RR', 'RS', 'SC', 'SE', 'SP', 'TO'];

    /**
     * @param array<string,mixed> $col
     * @param array<string,mixed> $values todos os valores do registro (para cidade × estado)
     */
    public static function field(array $col, $value, array $values, ?string $error): string
    {
        $name = (string) $col['name'];
        $id = 'f_' . $name;
        $v = $value === null ? '' : (string) $value;

        if ($col['hidden']) {
            return '<input type="hidden" name="' . e($name) . '" value="' . e($v) . '">';
        }

        $label = (string) $col['label'];
        $req = !$col['nullable'] && !in_array($col['kind'], ['bool', 'password'], true) && !$col['password'];
        $errAttr = $error !== null ? ' aria-invalid="true" aria-describedby="' . e($id) . '_err"' : '';
        $maxAttr = $col['maxlen'] !== null && $col['maxlen'] <= 65535 ? ' maxlength="' . (int) $col['maxlen'] . '"' : '';
        $wide = in_array($col['kind'], ['html', 'textarea', 'image'], true);
        $control = '';

        if ($col['password']) {
            $control = '<input type="password" id="' . e($id) . '" name="' . e($name) . '" autocomplete="new-password" minlength="8"' . $errAttr . '>'
                . '<p class="hint">Deixe em branco para manter a senha atual. Mínimo de 8 caracteres.</p>';
            $label = 'Nova senha';
        } else {
            switch ($col['kind']) {
                case 'bool':
                    return '<div class="field field-switch">'
                        . '<label class="switch"><input type="hidden" name="' . e($name) . '" value="0">'
                        . '<input type="checkbox" id="' . e($id) . '" name="' . e($name) . '" value="1"' . ($v === '1' ? ' checked' : '') . '>'
                        . '<span class="switch-ui" aria-hidden="true"></span><span>' . e($label) . '</span></label>'
                        . self::error($id, $error) . '</div>';

                case 'number':
                    $control = '<input type="text" inputmode="numeric" pattern="-?[0-9]*" id="' . e($id) . '" name="' . e($name) . '" value="' . e($v) . '"' . $errAttr . '>';
                    break;

                case 'fk':
                    $control = self::fkSelect($col, $id, $v, $values, $errAttr);
                    break;

                case 'date':
                    $iso = ($v !== '' && strpos($v, '0000-00-00') !== 0) ? substr($v, 0, 10) : '';
                    $control = '<input type="date" id="' . e($id) . '" name="' . e($name) . '" value="' . e($iso) . '"' . $errAttr . '>';
                    break;

                case 'datetime':
                    $dt = ($v !== '' && strpos($v, '0000-00-00') !== 0) ? str_replace(' ', 'T', substr($v, 0, 16)) : '';
                    $control = '<input type="datetime-local" id="' . e($id) . '" name="' . e($name) . '" value="' . e($dt) . '"' . $errAttr . '>';
                    break;

                case 'time':
                    $control = '<input type="time" step="1" id="' . e($id) . '" name="' . e($name) . '" value="' . e($v) . '"' . $errAttr . '>';
                    break;

                case 'html':
                    $control = '<div class="editor" data-editor>'
                        . '<div class="editor-bar" role="toolbar" aria-label="Formatação">'
                        . self::edBtn('bold', 'Negrito', '<b>N</b>') . self::edBtn('italic', 'Itálico', '<i>I</i>')
                        . self::edBtn('underline', 'Sublinhado', '<u>S</u>')
                        . self::edBtn('h2', 'Título', 'T1') . self::edBtn('h3', 'Subtítulo', 'T2') . self::edBtn('p', 'Parágrafo', '¶')
                        . self::edBtn('insertUnorderedList', 'Lista', '•') . self::edBtn('insertOrderedList', 'Lista numerada', '1.')
                        . self::edBtn('createLink', 'Link', '🔗') . self::edBtn('removeFormat', 'Limpar formatação', '⌫')
                        . '<span class="editor-sep"></span>' . self::edBtn('source', 'Ver HTML', '&lt;/&gt;')
                        . '</div>'
                        . '<div class="editor-area" contenteditable="true" role="textbox" aria-multiline="true" aria-labelledby="' . e($id) . '_lbl"></div>'
                        . '<textarea class="editor-source" id="' . e($id) . '" name="' . e($name) . '" rows="14" spellcheck="false"' . $errAttr . '>' . htmlspecialchars($v, ENT_QUOTES | ENT_HTML5, 'UTF-8') . '</textarea>'
                        . '</div>';
                    break;

                case 'textarea':
                    $control = '<textarea id="' . e($id) . '" name="' . e($name) . '" rows="6"' . $maxAttr . $errAttr . '>' . e($v) . '</textarea>';
                    break;

                case 'money':
                    $control = '<div class="input-group"><span class="addon">R$</span><input type="text" inputmode="decimal" data-mask="money" id="' . e($id) . '" name="' . e($name) . '" value="' . e($v) . '"' . $maxAttr . $errAttr . ' placeholder="0,00"></div>';
                    break;

                case 'cpf':
                case 'cep':
                case 'phone':
                    $ph = ['cpf' => '000.000.000-00', 'cep' => '00000-000', 'phone' => '(00) 00000-0000'][$col['kind']];
                    $control = '<input type="text" inputmode="numeric" data-mask="' . e($col['kind']) . '" placeholder="' . e($ph) . '" id="' . e($id) . '" name="' . e($name) . '" value="' . e($v) . '"' . $maxAttr . $errAttr . '>';
                    break;

                case 'uf':
                    $control = '<select id="' . e($id) . '" name="' . e($name) . '"' . $errAttr . '><option value="">Selecione</option>';
                    foreach (self::UFS as $uf) {
                        $control .= '<option value="' . $uf . '"' . ($v === $uf ? ' selected' : '') . '>' . $uf . '</option>';
                    }
                    $control .= '</select>';
                    break;

                case 'file':
                case 'image':
                case 'audio':
                    $control = self::upload($col, $id, $v, $errAttr);
                    break;

                default:
                    $control = '<input type="text" id="' . e($id) . '" name="' . e($name) . '" value="' . e($v) . '"' . $maxAttr . $errAttr . '>';
            }
        }

        return '<div class="field' . ($wide ? ' field-wide' : '') . ($error !== null ? ' has-error' : '') . '">'
            . '<label for="' . e($id) . '" id="' . e($id) . '_lbl">' . e($label) . ($req ? ' <span class="req" aria-hidden="true">*</span>' : '') . '</label>'
            . $control . self::error($id, $error) . '</div>';
    }

    private static function error(string $id, ?string $error): string
    {
        return $error !== null ? '<p class="field-error" id="' . e($id) . '_err">' . e($error) . '</p>' : '';
    }

    private static function edBtn(string $cmd, string $title, string $html): string
    {
        return '<button type="button" class="ed-btn" data-cmd="' . e($cmd) . '" title="' . e($title) . '" aria-label="' . e($title) . '">' . $html . '</button>';
    }

    private static function fkSelect(array $col, string $id, string $v, array $values, string $errAttr): string
    {
        $fk = $col['fk'];
        $name = (string) $col['name'];
        $attrs = '';
        if (strcasecmp($name, 'est_codigo') === 0) {
            $attrs = ' data-estado="f_cid_codigo"';
        }
        if (strcasecmp($name, 'cid_codigo') === 0 && strcasecmp($fk['name'], 'admin_cidades') === 0) {
            // Cidades carregadas pelo estado (como o Cidades() antigo), já preenchidas na edição.
            $est = '';
            foreach ($values as $k => $val) {
                if (strcasecmp((string) $k, 'est_codigo') === 0) {
                    $est = (string) $val;
                }
            }
            $html = '<select id="' . e($id) . '" name="' . e($name) . '" data-cidades' . $errAttr . '><option value="">Selecione</option>'
                . ($v === '0' ? '<option value="0" selected>— nenhuma —</option>' : '');
            if ($est !== '' && ctype_digit($est)) {
                foreach (Db::all('SELECT cid_codigo, cid_Nome FROM admin_cidades WHERE est_codigo = ? ORDER BY cid_Ordem DESC, cid_Nome', [(int) $est]) as $c) {
                    $html .= '<option value="' . e($c['cid_codigo']) . '"' . ((string) $c['cid_codigo'] === $v ? ' selected' : '') . '>'
                        . e(self::cityName((string) $c['cid_Nome'])) . '</option>';
                }
            }
            return $html . '</select>';
        }
        $html = '<select id="' . e($id) . '" name="' . e($name) . '"' . $attrs . $errAttr . '><option value="">Selecione</option>';
        $found = false;
        foreach (Meta::fkOptions($fk) as $o) {
            $sel = $o['value'] === $v;
            $found = $found || $sel;
            $html .= '<option value="' . e($o['value']) . '"' . ($sel ? ' selected' : '') . '>' . e(Text::excerpt($o['label'], 90)) . '</option>';
        }
        if (!$found && $v === '0') {
            // Registros gravados com 0 = "sem vínculo" (ex.: compra sem plano) continuam salváveis
            $html .= '<option value="0" selected>— nenhum —</option>';
        } elseif (!$found && $v !== '') {
            $html .= '<option value="' . e($v) . '" selected>#' . e($v) . ' (não encontrado)</option>';
        }
        return $html . '</select>';
    }

    public static function cityName(string $n): string
    {
        $n = mb_strtolower($n, 'UTF-8');
        return mb_strtoupper(mb_substr($n, 0, 1, 'UTF-8'), 'UTF-8') . mb_substr($n, 1, null, 'UTF-8');
    }

    private static function upload(array $col, string $id, string $v, string $errAttr): string
    {
        $kind = (string) $col['kind'];
        $accept = ['image' => 'image/*', 'audio' => 'audio/*', 'file' => ''][$kind];
        $base = rtrim(Env::get('UPLOAD_URL', '') ?: url('upload/'), '/') . '/';
        $preview = '';
        if ($kind === 'image') {
            $preview = '<div class="upload-preview" data-preview="' . e($id) . '">'
                . ($v !== '' && $v !== 'alpha.png' ? '<img src="' . e($base . rawurlencode($v)) . '" alt="">' : '<span class="muted small">Sem imagem</span>')
                . '</div>';
        }
        return '<div class="upload" data-upload="' . e($kind) . '">'
            . $preview
            . '<div class="upload-row">'
            . '<input type="text" class="upload-name" id="' . e($id) . '" name="' . e($col['name']) . '" value="' . e($v) . '"' . ($col['maxlen'] ? ' maxlength="' . (int) $col['maxlen'] . '"' : '') . $errAttr . ' placeholder="nome-do-arquivo.ext">'
            . '<label class="btn btn-ghost"><input type="file" class="sr-only" data-upload-input="' . e($id) . '" data-kind="' . e($kind) . '"' . ($accept ? ' accept="' . $accept . '"' : '') . '>Enviar arquivo…</label>'
            . '</div><p class="hint" data-upload-status="' . e($id) . '"></p></div>';
    }
}
