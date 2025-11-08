<?php

declare(strict_types=1);

namespace SupplierIntegration\Utils;

use SupplierIntegration\Data\MetaKeys;

final class Helpers
{
    public static function bootstrap(): void
    {
        add_filter('manage_edit-product_columns', [self::class, 'addProductColumns']);
        add_action('manage_product_posts_custom_column', [self::class, 'renderProductColumns'], 10, 2);
    }

    public static function addProductColumns(array $columns): array
    {
        $columns['supplier_id'] = __('Tedarikçi Ürün ID', 'supplier-integration');
        $columns['supplier_buy_price'] = __('Alış Fiyatı', 'supplier-integration');

        return $columns;
    }

    public static function renderProductColumns(string $column, int $postId): void
    {
        if ($column === 'supplier_id') {
            echo esc_html((string) get_post_meta($postId, MetaKeys::PRODUCT_SUPPLIER_ID, true));
        }

        if ($column === 'supplier_buy_price') {
            $value = (float) get_post_meta($postId, MetaKeys::PRODUCT_BUY_PRICE, true);
            echo esc_html(number_format_i18n($value, 2));
        }
    }
}
