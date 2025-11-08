<?php

declare(strict_types=1);

namespace SupplierIntegration\Sync;

use SupplierIntegration\Api\Client;
use SupplierIntegration\Api\InovapinAdapter;
use SupplierIntegration\Api\LotusAdapter;
use SupplierIntegration\Data\Options;
use SupplierIntegration\Data\MetaKeys;
use SupplierIntegration\Utils\Logger;
use WC_Product_Simple;

final class CatalogSync
{
    public static function sync(string $provider = 'all'): void
    {
        if ($provider === 'all' || $provider === 'inovapin') {
            if (Options::get('enable_supplier_inovapin', false)) {
                self::syncInovapin();
            }
        }

        if ($provider === 'all' || $provider === 'lotus') {
            if (Options::get('enable_supplier_lotus', false)) {
                self::syncLotus();
            }
        }
    }

    private static function syncInovapin(): void
    {
        $client = new Client();
        $adapter = new InovapinAdapter($client);
        $commission = (float) Options::get('commission_percent', 0.0);

        $page = 1;
        do {
            $products = $adapter->listProducts($page, 100);
            foreach ($products as $productDto) {
                self::upsertProduct($productDto->id, $productDto->provider, $productDto->name, $productDto->description, $productDto->stock, $productDto->buyPrice, $productDto->salePrice, $productDto->listPrice, $productDto->requireSchema, $commission, $productDto->currency);
            }
            Logger::log('Inovapin catalog page synced', ['page' => $page, 'count' => count($products)]);
            $page++;
        } while (! empty($products));
    }

    private static function syncLotus(): void
    {
        $client = new Client();
        $adapter = new LotusAdapter($client);
        $commission = (float) Options::get('commission_percent', 0.0);

        $products = $adapter->listProducts();
        foreach ($products as $productDto) {
            self::upsertProduct($productDto->id, $productDto->provider, $productDto->name, $productDto->description, $productDto->stock, $productDto->buyPrice, $productDto->salePrice, $productDto->listPrice, $productDto->requireSchema, $commission, $productDto->currency);
        }

        Logger::log('Lotus catalog synced', ['count' => count($products)]);
    }

    private static function upsertProduct(string $supplierId, string $provider, string $name, string $description, int $stock, float $buyPrice, float $salePrice, float $listPrice, array $requireSchema, float $commission, string $currency): void
    {
        $existing = self::findProductBySupplierId($supplierId);
        $product = $existing ?: new WC_Product_Simple();
        $product->set_name($name);
        $product->set_description($description);
        $product->set_manage_stock(true);
        $product->set_stock_quantity(max(0, $stock));
        if (! $existing) {
            $product->set_sku(SkuGenerator::generate($supplierId));
        }
        $basePrice = $buyPrice > 0 ? $buyPrice : ($salePrice > 0 ? $salePrice : ($listPrice > 0 ? $listPrice : $buyPrice));
        $product->set_regular_price((string) PriceCalculator::calculateDisplayPrice($basePrice, $commission));
        $product->save();

        update_post_meta($product->get_id(), MetaKeys::PRODUCT_SUPPLIER_SOURCE, $provider);
        update_post_meta($product->get_id(), MetaKeys::PRODUCT_SUPPLIER_ID, $supplierId);
        update_post_meta($product->get_id(), MetaKeys::PRODUCT_BUY_PRICE, $buyPrice);
        update_post_meta($product->get_id(), MetaKeys::PRODUCT_CURRENCY, $currency);
        update_post_meta($product->get_id(), MetaKeys::PRODUCT_LAST_SYNC, current_time('mysql'));
        update_post_meta($product->get_id(), MetaKeys::PRODUCT_REQUIRE_SCHEMA, wp_json_encode($requireSchema));

        if (! $existing) {
            update_post_meta($product->get_id(), MetaKeys::PRODUCT_AUTO_SKU, true);
        }
    }

    private static function findProductBySupplierId(string $supplierId): ?WC_Product_Simple
    {
        $query = new \WP_Query([
            'post_type' => 'product',
            'meta_key' => MetaKeys::PRODUCT_SUPPLIER_ID,
            'meta_value' => $supplierId,
            'posts_per_page' => 1,
            'fields' => 'ids',
        ]);

        if (! empty($query->posts)) {
            $product = wc_get_product((int) $query->posts[0]);
            if ($product instanceof WC_Product_Simple) {
                return $product;
            }
        }

        return null;
    }
}
