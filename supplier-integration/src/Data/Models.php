<?php

declare(strict_types=1);

namespace SupplierIntegration\Data;

final class TokenDTO
{
    public function __construct(
        public readonly string $token,
        public readonly string $customerApiKey,
        public readonly int $expiresInHours
    ) {
    }
}

final class ProductDTO
{
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly string $description,
        public readonly array $images,
        public readonly float $buyPrice,
        public readonly float $listPrice,
        public readonly float $salePrice,
        public readonly int $stock,
        public readonly array $requireSchema,
        public readonly string $currency,
        public readonly string $provider
    ) {
    }
}

final class OrderPayloadDTO
{
    public function __construct(
        public readonly int $orderId,
        public readonly int $itemId,
        public readonly string $provider,
        public readonly array $data
    ) {
    }
}

final class OperationResultDTO
{
    public function __construct(
        public readonly bool $success,
        public readonly string $message,
        public readonly array $payload = []
    ) {
    }
}
