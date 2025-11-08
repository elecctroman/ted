<?php

declare(strict_types=1);

namespace SupplierIntegration\Data;

final class Mapper
{
    /**
     * Map supplier category ID to WooCommerce term ID.
     */
    public static function mapCategory(string $supplierId): int
    {
        $mapping = get_option('supplier_integration_category_map', []);
        return isset($mapping[$supplierId]) ? (int) $mapping[$supplierId] : 0;
    }

    public static function saveCategoryMap(array $map): void
    {
        update_option('supplier_integration_category_map', array_map('absint', $map));
    }

    public static function mapRequireField(array $schema): array
    {
        return $schema;
    }
}
