<?php

declare(strict_types=1);

namespace HttpTests;

abstract class HttpTestCase
{
    protected string $baseUrl = 'http://localhost';

    protected function request(string $method, string $uri, array $data = []): array
    {
        $ch = curl_init($this->baseUrl . $uri);

        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
        ]);

        if ($data !== []) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        curl_close($ch);

        return [
            'status' => $httpCode,
            'body' => json_decode($response, true) ?? [],
        ];
    }

    protected function get(string $uri): array
    {
        return $this->request('GET', $uri);
    }

    protected function post(string $uri, array $data = []): array
    {
        return $this->request('POST', $uri, $data);
    }

    protected function put(string $uri, array $data = []): array
    {
        return $this->request('PUT', $uri, $data);
    }

    protected function delete(string $uri): array
    {
        return $this->request('DELETE', $uri);
    }
}
