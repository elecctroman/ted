<?php

declare(strict_types=1);

namespace SupplierIntegration\Admin;

use SupplierIntegration\Data\MetaKeys;

final class OrderMetaBox
{
    public static function register(): void
    {
        add_action('add_meta_boxes_shop_order', [self::class, 'addMetaBox']);
    }

    public static function addMetaBox(): void
    {
        add_meta_box(
            'supplier_integration_order',
            __('Teslimat Bilgisi', 'supplier-integration'),
            [self::class, 'render'],
            'shop_order',
            'normal',
            'high'
        );
    }

    public static function render($post): void
    {
        $order = wc_get_order($post->ID);
        $items = [];
        foreach ($order->get_items() as $item) {
            $items[] = [
                'name' => $item->get_name(),
                'status' => $item->get_meta(MetaKeys::ORDER_DELIVERY_STATUS),
                'content' => $item->get_meta(MetaKeys::ORDER_DELIVERY_CONTENT),
                'note' => $item->get_meta(MetaKeys::ORDER_DELIVERY_NOTE),
                'order_id' => $item->get_meta(MetaKeys::ORDER_SUPPLIER_ORDER_ID),
                'deliver_id' => $item->get_meta(MetaKeys::ORDER_DELIVER_ID),
            ];
        }

        wc_get_template('order-meta-box.php', ['items' => $items, 'frontend' => false], '', plugin_dir_path(SI_PLUGIN_FILE) . 'views/');
    }
}
