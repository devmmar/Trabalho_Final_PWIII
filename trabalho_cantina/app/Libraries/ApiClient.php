<?php

namespace App\Libraries;

class ApiClient
{
    private string $baseUrl;
    private string $apiKey;

    public function __construct()
    {
        $this->baseUrl = rtrim((string) env('API_BASE_URL', 'http://localhost/trabalho_final_api/'), '/') . '/';
        $this->apiKey = (string) env('API_KEY', 'totem123');
    }

    public function get(string $endpoint): array
    {
        return $this->request('get', $endpoint);
    }

    public function post(string $endpoint, array $dados = []): array
    {
        return $this->request('post', $endpoint, $dados);
    }

    public function delete(string $endpoint): array
    {
        return $this->request('delete', $endpoint);
    }

    private function request(string $metodo, string $endpoint, array $dados = []): array
    {
        $client = service('curlrequest', [
            'baseURI' => $this->baseUrl,
            'timeout' => 10,
            'http_errors' => false,
        ]);

        $opcoes = [
            'headers' => [
                'apiKey' => $this->apiKey,
                'Accept' => 'application/json',
            ],
        ];

        if ($dados !== []) {
            $opcoes['json'] = $dados;
        }

        $response = $client->{$metodo}(ltrim($endpoint, '/'), $opcoes);
        $body = (string) $response->getBody();
        $json = json_decode($body, true);

        return [
            'ok' => $response->getStatusCode() >= 200 && $response->getStatusCode() < 300,
            'status' => $response->getStatusCode(),
            'data' => is_array($json) ? $json : [],
            'body' => $body,
        ];
    }
}
