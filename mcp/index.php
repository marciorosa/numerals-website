<?php
/*
 * Servidor MCP do numerals.com.br (08/12/2026), somente leitura.
 * Transporte "Streamable HTTP" sem sessão: cada POST traz uma mensagem JSON-RPC e recebe a resposta em JSON.
 * Ferramentas: get_business_info (quem é a Numerals e contatos) e get_page (a página do site em Markdown).
 * Cartão público: /.well-known/mcp/server-card.json
 */

const MCP_VERSAO_SERVIDOR = '1.0.0';
const MCP_PROTOCOLOS = ['2025-06-18', '2025-03-26', '2024-11-05'];
const MCP_BASE = 'https://numerals.com.br';

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Accept, Mcp-Protocol-Version, Mcp-Session-Id');
header('X-Robots-Tag: noindex');

$metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if ($metodo === 'OPTIONS') { http_response_code(204); exit; }
if ($metodo !== 'POST') {
    // Sem fluxo SSE: só POST. Quem abrir no navegador vê esta explicação.
    http_response_code(405);
    header('Allow: POST, OPTIONS');
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['name' => 'numerals-mcp', 'transport' => 'streamable-http', 'endpoint' => MCP_BASE . '/mcp/',
                      'card' => MCP_BASE . '/.well-known/mcp/server-card.json', 'message' => 'Use POST com JSON-RPC 2.0.'],
                     JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

function mcp_saida($dados, $codigo = 200)
{
    http_response_code($codigo);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($dados, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

function mcp_erro($id, $codigo, $mensagem)
{
    return ['jsonrpc' => '2.0', 'id' => $id, 'error' => ['code' => $codigo, 'message' => $mensagem]];
}

function mcp_ferramentas()
{
    return [
        [
            'name' => 'get_business_info',
            'title' => 'Informações da Numerals',
            'description' => 'Returns what Numerals is (investments in startups, Web3/blockchain, programmable biology, computation & engineering, knowledge & data, and the Numerals Token), its company data, contact details and key links. Use it first to learn about the business.',
            'inputSchema' => ['type' => 'object', 'properties' => new stdClass()],
            'annotations' => ['readOnlyHint' => true, 'openWorldHint' => false],
        ],
        [
            'name' => 'get_page',
            'title' => 'Ler a página do site',
            'description' => 'Returns the numerals.com.br home page (the only page of the site) as Markdown.',
            'inputSchema' => ['type' => 'object', 'properties' => new stdClass()],
            'annotations' => ['readOnlyHint' => true, 'openWorldHint' => false],
        ],
    ];
}

function mcp_info()
{
    return implode("\n", [
        '# Numerals Token',
        '',
        'A Numerals investe em startups e iniciativas de tecnologia criteriosamente selecionadas (Web3 e blockchain, biologia programável, computação e engenharia, conhecimento e dados), desenvolve software financeiro e emite o Numerals Token.',
        '',
        '- Empresa: M&C LTDA, CNPJ 68.716.930/0001-80',
        '- Chairman: Marcio Rosa',
        '- Endereço: Rua Gustavo Ambrust, 36 - Cambuí, Campinas - SP, Brasil',
        '- E-mail: contato@numerals.com.br',
        '- Telefone e WhatsApp: +55 11 94492-0944',
        '- Site: ' . MCP_BASE . '/',
        '',
        '## Links',
        '- [Whitepaper](https://token.numerals.com.br/white-paper)',
        '- [Cadastro de investidor](https://token.numerals.com.br/register)',
        '- [Termos de Uso](https://token.numerals.com.br/terms-and-condition)',
        '- [Política de Privacidade](https://token.numerals.com.br/privacy-policy)',
    ]);
}

function mcp_pagina()
{
    $md = @file_get_contents(dirname(__DIR__) . '/index.md');
    return $md === false ? ['Página indisponível.', true] : [$md, false];
}

function mcp_tratar($msg)
{
    if (!is_array($msg) || !isset($msg['method']) || !is_string($msg['method'])) {
        return mcp_erro($msg['id'] ?? null, -32600, 'Invalid Request');
    }
    if (!array_key_exists('id', $msg)) return null; // notificações (ex.: notifications/initialized) não têm resposta
    $id = $msg['id'];
    $params = isset($msg['params']) && is_array($msg['params']) ? $msg['params'] : [];

    switch ($msg['method']) {
        case 'initialize':
            $pedido = $params['protocolVersion'] ?? '';
            return ['jsonrpc' => '2.0', 'id' => $id, 'result' => [
                'protocolVersion' => in_array($pedido, MCP_PROTOCOLOS, true) ? $pedido : MCP_PROTOCOLOS[0],
                'capabilities' => ['tools' => ['listChanged' => false]],
                'serverInfo' => ['name' => 'numerals-mcp', 'title' => 'Numerals Token', 'version' => MCP_VERSAO_SERVIDOR],
                'instructions' => 'Read-only access to numerals.com.br: business info and the site page as Markdown.',
            ]];
        case 'ping':
            return ['jsonrpc' => '2.0', 'id' => $id, 'result' => new stdClass()];
        case 'tools/list':
            return ['jsonrpc' => '2.0', 'id' => $id, 'result' => ['tools' => mcp_ferramentas()]];
        case 'tools/call':
            $nome = $params['name'] ?? '';
            if ($nome === 'get_business_info') $r = [mcp_info(), false];
            elseif ($nome === 'get_page') $r = mcp_pagina();
            else return mcp_erro($id, -32602, 'Unknown tool: ' . (is_string($nome) ? $nome : ''));
            return ['jsonrpc' => '2.0', 'id' => $id, 'result' => [
                'content' => [['type' => 'text', 'text' => $r[0]]],
                'isError' => $r[1],
            ]];
        case 'resources/list':
            return ['jsonrpc' => '2.0', 'id' => $id, 'result' => ['resources' => []]];
        case 'prompts/list':
            return ['jsonrpc' => '2.0', 'id' => $id, 'result' => ['prompts' => []]];
        default:
            return mcp_erro($id, -32601, 'Method not found');
    }
}

$msg = json_decode((string) file_get_contents('php://input'), true);
if (!is_array($msg)) mcp_saida(mcp_erro(null, -32700, 'Parse error'), 400);

// Lote (versões antigas do protocolo) ou mensagem única
if (isset($msg[0]) && is_array($msg[0])) {
    $respostas = [];
    foreach ($msg as $m) { $r = mcp_tratar($m); if ($r !== null) $respostas[] = $r; }
    if (!$respostas) { http_response_code(202); exit; }
    mcp_saida($respostas);
}
$r = mcp_tratar($msg);
if ($r === null) { http_response_code(202); exit; }
mcp_saida($r);
