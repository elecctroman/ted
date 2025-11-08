<?php

declare(strict_types=1);

namespace SupplierIntegration\Sync;

use SupplierIntegration\Data\Options;

final class SkuGenerator
{
    public static function generate(string $supplierProductId): string
    {
        $prefix = (string) Options::get('sku_prefix', 'SUP-');
        $sku = $prefix . $supplierProductId;

        return strtoupper(preg_replace('/[^A-Z0-9\-]/i', '-', $sku));
    }
}
