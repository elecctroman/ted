<?php

declare(strict_types=1);

namespace SupplierIntegration\Orders;

use SupplierIntegration\Api\Client;
use SupplierIntegration\Api\LotusAdapter;
use SupplierIntegration\Data\OrderPayloadDTO;
use SupplierIntegration\Data\OperationResultDTO;

final class LotusOrderFlow
{
    public static function process(OrderPayloadDTO $payload): OperationResultDTO
    {
        $adapter = new LotusAdapter(new Client());
        return $adapter->createOrder($payload);
    }
}
