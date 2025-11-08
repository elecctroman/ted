<?php

declare(strict_types=1);

namespace SupplierIntegration\Orders;

use SupplierIntegration\Data\MetaKeys;

final class RequireFields
{
    public static function registerHooks(): void
    {
        add_action('woocommerce_before_add_to_cart_button', [self::class, 'renderForProduct']);
        add_filter('woocommerce_add_to_cart_validation', [self::class, 'validateOnAddToCart'], 10, 5);
        add_filter('woocommerce_add_cart_item_data', [self::class, 'addToCartItemData'], 10, 2);
        add_action('woocommerce_checkout_create_order_line_item', [self::class, 'addOrderItemMeta'], 10, 4);
    }

    public static function renderForProduct(int $productId = 0): void
    {
        global $product;
        $productId = $productId ?: ($product ? $product->get_id() : 0);
        if (! $productId) {
            return;
        }

        $schemaJson = (string) get_post_meta($productId, MetaKeys::PRODUCT_REQUIRE_SCHEMA, true);
        if (empty($schemaJson)) {
            return;
        }

        $schema = json_decode($schemaJson, true);
        if (! is_array($schema) || empty($schema)) {
            return;
        }

        wc_get_template('product-require-fields.php', ['schema' => $schema], '', plugin_dir_path(SI_PLUGIN_FILE) . 'views/');
    }

    public static function validateOnAddToCart($passed, $productId, $qty, $variationId, $variations): bool
    {
        $schemaJson = (string) get_post_meta($productId, MetaKeys::PRODUCT_REQUIRE_SCHEMA, true);
        if (empty($schemaJson)) {
            return $passed;
        }

        $schema = json_decode($schemaJson, true);
        if (! is_array($schema)) {
            return $passed;
        }

        foreach ($schema as $field) {
            $id = sanitize_key($field['identifier'] ?? '');
            $value = sanitize_text_field(wp_unslash($_POST['supplier_require'][$id] ?? ''));
            if ($value === '') {
                wc_add_notice(sprintf(__('Lütfen %s alanını doldurun.', 'supplier-integration'), $field['title'] ?? $id), 'error');
                return false;
            }
        }

        return $passed;
    }

    public static function addToCartItemData(array $cartItemData, int $productId): array
    {
        $schemaJson = (string) get_post_meta($productId, MetaKeys::PRODUCT_REQUIRE_SCHEMA, true);
        if (empty($schemaJson)) {
            return $cartItemData;
        }

        $schema = json_decode($schemaJson, true);
        if (! is_array($schema)) {
            return $cartItemData;
        }

        $values = [];
        foreach ($schema as $field) {
            $id = sanitize_key($field['identifier'] ?? '');
            $values[$id] = sanitize_text_field(wp_unslash($_POST['supplier_require'][$id] ?? ''));
        }

        $cartItemData['supplier_require'] = $values;

        return $cartItemData;
    }

    public static function addOrderItemMeta($item, $cartItemKey, $values, $order): void
    {
        if (! isset($values['supplier_require'])) {
            return;
        }

        foreach ($values['supplier_require'] as $key => $value) {
            $item->add_meta_data('require_' . $key, $value, true);
        }
    }
}
