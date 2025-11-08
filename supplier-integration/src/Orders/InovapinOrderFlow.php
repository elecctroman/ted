<?php

declare(strict_types=1);

namespace SupplierIntegration\Orders;

use SupplierIntegration\Api\Client;
use SupplierIntegration\Api\InovapinAdapter;
use SupplierIntegration\Data\OrderPayloadDTO;
use SupplierIntegration\Data\OperationResultDTO;

final class InovapinOrderFlow
{
    public static function process(OrderPayloadDTO $payload): OperationResultDTO
    {
        $adapter = new InovapinAdapter(new Client());
        return $adapter->createOrder($payload);
    }
}
