/*
 * WebMCP (08/12/2026): ferramentas para agentes de IA que rodam dentro do navegador.
 * Quando o navegador oferece navigator.modelContext, registra as mesmas ferramentas somente leitura
 * do servidor MCP do site (/mcp/): get_business_info e get_page.
 */
(function () {
  'use strict';
  var mc = navigator.modelContext;
  if (!mc) return;
  var seq = 0;

  function chamar(nome) {
    return fetch('/mcp/', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
      body: JSON.stringify({ jsonrpc: '2.0', id: ++seq, method: 'tools/call', params: { name: nome, arguments: {} } })
    }).then(function (r) { return r.json(); }).then(function (j) {
      if (j && j.result) return j.result;
      return { content: [{ type: 'text', text: (j && j.error && j.error.message) || 'Erro ao consultar o site.' }], isError: true };
    }).catch(function () {
      return { content: [{ type: 'text', text: 'Não foi possível consultar o site agora.' }], isError: true };
    });
  }

  var ferramentas = [
    {
      name: 'get_business_info',
      description: 'What Numerals is (startup investments, Web3/blockchain, Numerals Token), company data, contact details and key links.',
      inputSchema: { type: 'object', properties: {} },
      annotations: { readOnlyHint: true },
      execute: function () { return chamar('get_business_info'); }
    },
    {
      name: 'get_page',
      description: 'Read the numerals.com.br page as Markdown.',
      inputSchema: { type: 'object', properties: {} },
      annotations: { readOnlyHint: true },
      execute: function () { return chamar('get_page'); }
    }
  ];

  try {
    if (typeof mc.registerTool === 'function') {
      ferramentas.forEach(function (t) { mc.registerTool(t); });
    } else if (typeof mc.provideContext === 'function') {
      mc.provideContext({ tools: ferramentas });
    }
  } catch (e) { /* navegador sem suporte completo: o site segue normal */ }
})();
