<?php

declare(strict_types=1);

const API_BASE_URL = 'http://127.0.0.1:5000/alunos';

/**
 * Executa uma requisição HTTP server-side para a API REST em Flask.
 *
 * @param string $metodo GET, POST, PUT ou DELETE
 * @param string $url URL completa do endpoint
 * @param array|null $payload Dados a enviar no corpo JSON
 * @return array{ok: bool, status: int, dados: mixed, erro: string|null}
 */
function requisitar_api(string $metodo, string $url, ?array $payload = null): array
{
    $opcoes_http = [
        'method' => $metodo,
        'header' => "Accept: application/json\r\n",
        'timeout' => 5,
        'ignore_errors' => true,
    ];

    if ($payload !== null) {
        $json = json_encode($payload, JSON_UNESCAPED_UNICODE);
        $opcoes_http['header'] .= "Content-Type: application/json; charset=utf-8\r\n";
        $opcoes_http['content'] = $json;
    }

    $contexto = stream_context_create(['http' => $opcoes_http]);
    $resposta_bruta = @file_get_contents($url, false, $contexto);

    // Tratamento de indisponibilidade da camada de serviços (Risco 6.2)
    if ($resposta_bruta === false || empty($http_response_header)) {
        return [
            'ok' => false,
            'status' => 0,
            'dados' => null,
            'erro' => 'Não foi possível conectar à API REST (http://127.0.0.1:5000). Verifique se o servidor Flask está em execução.',
        ];
    }

    preg_match('{HTTP/\S*\s(\d{3})}', $http_response_header[0], $match);
    $status = isset($match[1]) ? (int) $match[1] : 500;

    $dados = json_decode($resposta_bruta, true);
    $sucesso = ($status >= 200 && $status < 300);

    return [
        'ok' => $sucesso,
        'status' => $status,
        'dados' => $dados,
        'erro' => $sucesso ? null : ($dados['erro'] ?? 'erro_desconhecido'),
    ];
}