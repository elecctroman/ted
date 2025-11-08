<?php

declare(strict_types=1);

namespace SupplierIntegration\Api;

use SupplierIntegration\Data\Options;
use SupplierIntegration\Data\TokenDTO;
use SupplierIntegration\Data\ProductDTO;
use SupplierIntegration\Data\OrderPayloadDTO;
use SupplierIntegration\Data\OperationResultDTO;
use SupplierIntegration\Utils\Logger;

final class InovapinAdapter implements ProviderInterface
{
    public function __construct(private Client $client)
    {
    }

    public function authenticate(): TokenDTO
    {
        $url = 'https://api.inovapin.com/Login';
        $payload = [
            'body' => wp_json_encode([
                'email' => Options::get('inovapin_email'),
                'password' => Options::get('inovapin_password'),
            ]),
            'headers' => [
                'Content-Type' => 'application/json',
            ],
        ];

        $response = $this->client->request('POST', $url, $payload);

        if (! $response['success']) {
            throw new \RuntimeException(__('Inovapin giriş başarısız.', 'supplier-integration'));
        }

        $data = $response['data'] ?? [];
        $token = $data['token'] ?? '';
        $customerApiKey = $data['customerApiKey'] ?? '';
        $expiresIn = (int) ($data['expiresInHours'] ?? 1);

        set_transient('supplier_integration_inovapin_token', $token, HOUR_IN_SECONDS * max(1, $expiresIn));
        set_transient('supplier_integration_inovapin_customer_key', $customerApiKey, HOUR_IN_SECONDS * max(1, $expiresIn));

        return new TokenDTO($token, $customerApiKey, $expiresIn);
    }

    public function listCategories(): array
    {
        $token = $this->ensureToken();
        $headers = [
            'Authorization' => 'Bearer ' . $token->token,
        ];
        $response = $this->client->request('GET', 'https://api.inovapin.com/Categories', ['headers' => $headers]);
        if (! $response['success']) {
            Logger::log('Inovapin categories fetch failed', ['body' => $response['raw'] ?? '']);
            return [];
        }

        return $response['data'] ?? [];
    }

    public function listProducts(int $page = 1, int $pageSize = 100, array $filters = []): array
    {
        $token = $this->ensureToken();
        $headers = [
            'Authorization' => 'Bearer ' . $token->token,
            'Content-Type' => 'application/json',
            'h-region-code' => Options::get('inovapin_region_code', 'TR'),
        ];

        $body = [
            'page' => $page,
            'pageSize' => $pageSize,
        ] + $filters;

        $response = $this->client->request('POST', 'https://api.inovapin.com/Products/List', [
            'body' => wp_json_encode($body),
            'headers' => $headers,
        ]);

        if (! $response['success']) {
            Logger::log('Inovapin products fetch failed', ['page' => $page, 'raw' => $response['raw'] ?? '']);
            return [];
        }

        $items = [];
        foreach (($response['data']['items'] ?? []) as $item) {
            $items[] = new ProductDTO(
                (string) ($item['id'] ?? ''),
                (string) ($item['productName'] ?? ''),
                (string) ($item['productData']['productDescription'] ?? ''),
                (array) ($item['productImages'] ?? []),
                (float) ($item['buyPrice'] ?? 0.0),
                (float) ($item['listPrice'] ?? 0.0),
                (float) ($item['salePrice'] ?? 0.0),
                (int) ($item['totalStock'] ?? 0),
                (array) ($item['productRequire'] ?? []),
                (string) ($item['currency'] ?? Options::get('currency_fallback', 'TRY')),
                'inovapin'
            );
        }

        return $items;
    }

    public function createOrder(OrderPayloadDTO $payload): OperationResultDTO
    {
        $token = $this->ensureToken();
        $headers = [
            'Authorization' => 'Bearer ' . $token->token,
            'Content-Type' => 'application/json',
            'x-customer-apikey' => $token->customerApiKey,
        ];

        $response = $this->client->request('POST', 'https://api.inovapin.com/Order/create', [
            'body' => wp_json_encode($payload->data),
            'headers' => $headers,
        ]);

        if (! $response['success']) {
            return new OperationResultDTO(false, __('Inovapin sipariş oluşturulamadı.', 'supplier-integration'), $response);
        }

        return new OperationResultDTO(true, __('Inovapin siparişi oluşturuldu.', 'supplier-integration'), $response['data'] ?? []);
    }

    private function ensureToken(): TokenDTO
    {
        $token = get_transient('supplier_integration_inovapin_token');
        $customerKey = get_transient('supplier_integration_inovapin_customer_key');

        if ($token && $customerKey) {
            return new TokenDTO((string) $token, (string) $customerKey, 1);
        }

        return $this->authenticate();
    }
}
