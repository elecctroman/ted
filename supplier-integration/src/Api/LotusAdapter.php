<?php

declare(strict_types=1);

namespace SupplierIntegration\Api;

use SupplierIntegration\Data\Options;
use SupplierIntegration\Data\ProductDTO;
use SupplierIntegration\Data\OrderPayloadDTO;
use SupplierIntegration\Data\OperationResultDTO;
use SupplierIntegration\Data\TokenDTO;
use SupplierIntegration\Utils\Logger;

final class LotusAdapter implements ProviderInterface
{
    private string $apiKey = '';
    private string $authMode = 'header';

    public function __construct(private Client $client)
    {
        $this->apiKey = (string) Options::get('lotus_api_key', '');
        $this->authMode = (string) Options::get('lotus_auth_mode', 'header');
    }

    public function setApiKey(string $key, string $mode = 'query'): void
    {
        $this->apiKey = $key;
        $this->authMode = $mode;
    }

    public function authenticate(): TokenDTO
    {
        return new TokenDTO($this->apiKey, $this->apiKey, 24);
    }

    public function getUser(): array
    {
        $response = $this->request('GET', '/api/user');

        return $response['data'] ?? [];
    }

    public function listCategories(): array
    {
        return [];
    }

    public function listProducts(int $page = 1, int $pageSize = 100, array $filters = []): array
    {
        $response = $this->request('GET', '/api/products');
        if (! $response['success']) {
            Logger::log('Lotus products fetch failed', ['raw' => $response['raw'] ?? '']);
            return [];
        }

        $items = [];
        foreach ($response['data'] ?? [] as $item) {
            $items[] = new ProductDTO(
                (string) ($item['id'] ?? ''),
                (string) ($item['title'] ?? ''),
                (string) ($item['content'] ?? ''),
                (array) ($item['images'] ?? []),
                (float) ($item['amount'] ?? 0.0),
                (float) ($item['amount'] ?? 0.0),
                (float) ($item['amount'] ?? 0.0),
                (int) ($item['stock'] ?? 0),
                [],
                Options::get('currency_fallback', 'TRY'),
                'lotus'
            );
        }

        return $items;
    }

    public function createOrder(OrderPayloadDTO $payload): OperationResultDTO
    {
        $response = $this->request('POST', '/api/orders', [
            'body' => wp_json_encode($payload->data),
            'headers' => ['Content-Type' => 'application/json'],
        ]);

        if (! $response['success']) {
            return new OperationResultDTO(false, __('Lotus siparişi gönderilemedi.', 'supplier-integration'), $response);
        }

        return new OperationResultDTO(true, __('Lotus siparişi oluşturuldu.', 'supplier-integration'), $response['data'] ?? []);
    }

    public function getOrder(int $orderId): array
    {
        $response = $this->request('GET', '/api/orders/' . $orderId);
        return $response['data'] ?? [];
    }

    private function request(string $method, string $path, array $args = []): array
    {
        $base = Options::get('lotus_base_url', 'https://partner.lotuslisans.com.tr');
        $url = untrailingslashit($base) . $path;

        $headers = $args['headers'] ?? [];
        if ($this->authMode === 'header') {
            $headers['Authorization'] = 'Bearer ' . $this->apiKey;
        } else {
            $url = add_query_arg('apiKey', rawurlencode($this->apiKey), $url);
        }
        $args['headers'] = $headers;

        return $this->client->request($method, $url, $args);
    }
}
