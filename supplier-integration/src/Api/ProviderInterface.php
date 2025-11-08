<?php

declare(strict_types=1);

namespace SupplierIntegration\Api;

use SupplierIntegration\Data\TokenDTO;
use SupplierIntegration\Data\ProductDTO;
use SupplierIntegration\Data\OrderPayloadDTO;
use SupplierIntegration\Data\OperationResultDTO;

interface ProviderInterface
{
    public function authenticate(): TokenDTO;

    /**
     * @return array<int, mixed>
     */
    public function listCategories(): array;

    /**
     * @return array<int, ProductDTO>
     */
    public function listProducts(int $page = 1, int $pageSize = 100, array $filters = []): array;

    public function createOrder(OrderPayloadDTO $payload): OperationResultDTO;
}
