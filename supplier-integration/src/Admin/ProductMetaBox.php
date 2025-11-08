<?php

declare(strict_types=1);

namespace SupplierIntegration\Admin;

use SupplierIntegration\Data\MetaKeys;

final class ProductMetaBox
{
    public static function register(): void
    {
        add_action('add_meta_boxes_product', [self::class, 'addMetaBox']);
        add_action('save_post_product', [self::class, 'save'], 10, 2);
    }

    public static function addMetaBox(): void
    {
        add_meta_box(
            'supplier_integration_product',
            __('Tedarikçi Bilgileri', 'supplier-integration'),
            [self::class, 'render'],
            'product',
            'side'
        );
    }

    public static function render($post): void
    {
        $supplierId = get_post_meta($post->ID, MetaKeys::PRODUCT_SUPPLIER_ID, true);
        $buyPrice = get_post_meta($post->ID, MetaKeys::PRODUCT_BUY_PRICE, true);
        $source = get_post_meta($post->ID, MetaKeys::PRODUCT_SUPPLIER_SOURCE, true);

        wp_nonce_field('supplier_product_meta', 'supplier_product_meta_nonce');

        require plugin_dir_path(SI_PLUGIN_FILE) . 'views/product-meta-box.php';
    }

    public static function save(int $postId, $post): void
    {
        if (! isset($_POST['supplier_product_meta_nonce']) || ! wp_verify_nonce($_POST['supplier_product_meta_nonce'], 'supplier_product_meta')) {
            return;
        }

        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }

        if (! current_user_can('manage_woocommerce')) {
            return;
        }

        if (isset($_POST['supplier_source'])) {
            update_post_meta($postId, MetaKeys::PRODUCT_SUPPLIER_SOURCE, sanitize_text_field(wp_unslash($_POST['supplier_source'])));
        }
    }
}
