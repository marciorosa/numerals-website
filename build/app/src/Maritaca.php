<?php
declare(strict_types=1);

namespace Build;

use RuntimeException;

/**
 * Cliente mínimo da API da Maritaca (modelos Sabiá), compatível com o formato "chat/completions".
 * Configuração no .env: MARITACA_API_KEY, MARITACA_MODEL, MARITACA_URL.
 */
final class Maritaca
{
    public static function configured(): bool
    {
        return Env::get('MARITACA_API_KEY') !== '';
    }

    /**
     * Envia uma conversa e devolve o texto da resposta.
     * @param list<array{role:string,content:string}> $messages
     */
    public static function chat(array $messages, int $maxTokens = 8000, float $temperature = 0.2): string
    {
        $key = Env::get('MARITACA_API_KEY');
        if ($key === '') {
            throw new RuntimeException('Chave da Maritaca ausente: preencha MARITACA_API_KEY no .env.');
        }
        if (!function_exists('curl_init')) {
            throw new RuntimeException('A extensão cURL do PHP não está ativa.');
        }
        $payload = json_encode([
            'model' => Env::get('MARITACA_MODEL', 'sabia-4'),
            'messages' => $messages,
            'max_tokens' => $maxTokens,
            'temperature' => $temperature,
        ], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);

        $ch = curl_init(Env::get('MARITACA_URL', 'https://chat.maritaca.ai/api/chat/completions'));
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $key, 'Content-Type: application/json'],
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_CONNECTTIMEOUT => 15,
            CURLOPT_TIMEOUT => Env::int('MARITACA_TIMEOUT', 180),
        ]);
        $body = curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($body === false) {
            throw new RuntimeException('Sem resposta da Maritaca: ' . $curlError);
        }
        $data = json_decode((string) $body, true);
        if ($status !== 200) {
            $detail = is_array($data) ? (string) ($data['detail'] ?? $data['error']['message'] ?? $data['message'] ?? '') : '';
            $hint = [401 => ' (chave inválida)', 402 => ' (sem crédito)', 403 => ' (chave sem permissão)', 429 => ' (limite de uso; tente mais tarde)'][$status] ?? '';
            throw new RuntimeException('A Maritaca respondeu com erro ' . $status . $hint . ($detail !== '' ? ': ' . mb_substr($detail, 0, 200) : '.'));
        }
        $text = is_array($data) ? ($data['choices'][0]['message']['content'] ?? null) : null;
        if (!is_string($text) || trim($text) === '') {
            throw new RuntimeException('A Maritaca devolveu uma resposta vazia.');
        }
        return $text;
    }
}
