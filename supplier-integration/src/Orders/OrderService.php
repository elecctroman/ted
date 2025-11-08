<?php

declare(strict_types=1);

namespace SupplierIntegration\Orders;

use SupplierIntegration\Data\MetaKeys;
use SupplierIntegration\Data\OrderPayloadDTO;
use SupplierIntegration\Data\Options;
use SupplierIntegration\Utils\Logger;
use SupplierIntegration\Orders\InovapinOrderFlow;
use SupplierIntegration\Orders\LotusOrderFlow;

final class OrderService
{
    public static function registerHooks(): void
    {
        add_action('woocommerce_order_status_processing', [self::class, 'pushOrder'], 10, 1);
        add_action('woocommerce_order_status_completed', [self::class, 'pushOrder'], 10, 1);
        add_action('woocommerce_admin_order_data_after_order_details', [self::class, 'renderDeliveryPanel']);
        add_action('woocommerce_order_details_after_order_table', [self::class, 'renderDeliveryPanelFrontend']);
    }

    public static function pushOrder(int $orderId): void
    {
        $order = wc_get_order($orderId);
        if (! $order) {
            return;
        }

        foreach ($order->get_items() as $itemId => $item) {
            $productId = $item->get_product_id();
            $provider = get_post_meta($productId, MetaKeys::PRODUCT_SUPPLIER_SOURCE, true);
            $supplierProductId = get_post_meta($productId, MetaKeys::PRODUCT_SUPPLIER_ID, true);

            if ($item->get_meta(MetaKeys::ORDER_SUPPLIER_ORDER_ID)) {
                continue;
            }

            if (! $provider || ! $supplierProductId) {
                continue;
            }

            $payloadData = $provider === 'inovapin'
                ? self::buildInovapinPayload($order, $item, $supplierProductId)
                : self::buildLotusPayload($order, $item, $supplierProductId);

            $payload = new OrderPayloadDTO($orderId, $itemId, $provider, $payloadData);

            if ($provider === 'inovapin' && Options::get('enable_supplier_inovapin', false)) {
                \SupplierIntegration\Security\Idempotency::once('inovapin_' . $orderId . '_' . $itemId, function () use ($payload, $itemId) {
                    self::sendToInovapin($payload, $itemId);
                });
            } elseif ($provider === 'lotus' && Options::get('enable_supplier_lotus', false)) {
                \SupplierIntegration\Security\Idempotency::once('lotus_' . $orderId . '_' . $itemId, function () use ($payload, $itemId) {
                    self::sendToLotus($payload, $itemId);
                });
            }
        }
    }

    public static function handleInovapinCallback(array $payload): void
    {
        $deliverId = $payload['deliverID'] ?? '';
        $orderDetailId = $payload['orderDetailID'] ?? '';
        $status = $payload['status'] ?? 'processing';
        $data = array_map('sanitize_text_field', $payload['deliveryData'] ?? []);
        $note = implode("\n", array_map('sanitize_text_field', $payload['deliveryNote'] ?? []));

        $orders = wc_get_orders([
            'limit' => -1,
            'meta_key' => MetaKeys::ORDER_DELIVER_ID,
            'meta_value' => $deliverId,
        ]);

        foreach ($orders as $order) {
            foreach ($order->get_items() as $item) {
                if ($item->get_meta(MetaKeys::ORDER_DETAIL_ID) === $orderDetailId) {
                    $item->update_meta_data(MetaKeys::ORDER_DELIVERY_STATUS, $status);
                    $item->update_meta_data(MetaKeys::ORDER_DELIVERY_CONTENT, implode("\n", $data));
                    $item->update_meta_data(MetaKeys::ORDER_DELIVERY_NOTE, $note);
                    $item->save();
                }
            }
            $order->save();
        }
    }

    private static function sendToInovapin(OrderPayloadDTO $payload, int $itemId): void
    {
        $result = InovapinOrderFlow::process($payload);

        if (! $result->success) {
            Logger::log('Inovapin order push failed', ['order' => $payload->orderId, 'item' => $itemId]);
            return;
        }

        $order = wc_get_order($payload->orderId);
        if (! $order) {
            return;
        }

        $item = $order->get_item($itemId);
        if (! $item) {
            return;
        }

        $details = $result->payload['details'][0] ?? [];
        $item->update_meta_data(MetaKeys::ORDER_DETAIL_ID, $details['orderDetailID'] ?? '');
        $item->update_meta_data(MetaKeys::ORDER_DELIVER_ID, $details['deliverID'] ?? '');
        $item->update_meta_data(MetaKeys::ORDER_SUPPLIER_ORDER_ID, $result->payload['orderID'] ?? '');
        $item->save();

        if (! empty($details['deliverID'])) {
            update_post_meta($order->get_id(), MetaKeys::ORDER_DELIVER_ID, $details['deliverID']);
        }
    }

    private static function sendToLotus(OrderPayloadDTO $payload, int $itemId): void
    {
        $result = LotusOrderFlow::process($payload);

        if (! $result->success) {
            Logger::log('Lotus order push failed', ['order' => $payload->orderId, 'item' => $itemId]);
            return;
        }

        $order = wc_get_order($payload->orderId);
        if (! $order) {
            return;
        }

        $item = $order->get_item($itemId);
        if (! $item) {
            return;
        }

        $item->update_meta_data(MetaKeys::ORDER_SUPPLIER_ORDER_ID, $result->payload['id'] ?? '');
        $item->update_meta_data(MetaKeys::ORDER_DELIVERY_STATUS, $result->payload['status'] ?? 'pending');
        $item->save();

        if (! empty($result->payload['id'])) {
            update_post_meta($order->get_id(), MetaKeys::ORDER_SUPPLIER_ORDER_ID, $result->payload['id']);
        }
    }

    private static function buildInovapinPayload($order, $item, string $supplierProductId): array
    {
        $requireData = self::extractRequireData($item);

        return [
            'basketData' => [[
                'deliverID' => sprintf('%d-%d-%s', $order->get_id(), $item->get_id(), wp_generate_uuid4()),
                'customerStoreProductID' => $supplierProductId,
                'quantity' => $item->get_quantity(),
                'requireData' => $requireData,
            ]],
            'notifyURL' => Options::get('inovapin_notify_order_callback_url'),
        ];
    }

    private static function buildLotusPayload($order, $item, string $supplierProductId): array
    {
        $noteLines = [];
        foreach (self::extractRequireData($item) as $field) {
            $noteLines[] = sprintf('%s: %s', $field['identifier'], $field['value']);
        }

        return [
            'product_id' => (int) $supplierProductId,
            'note' => implode('; ', $noteLines),
        ];
    }

    private static function extractRequireData($item): array
    {
        $requireData = [];
        foreach ($item->get_meta_data() as $meta) {
            $key = $meta->key;
            if (str_starts_with($key, 'require_')) {
                $requireData[] = [
                    'identifier' => substr($key, 8),
                    'value' => $meta->value,
                ];
            }
        }

        return $requireData;
    }

    public static function renderDeliveryPanel($order): void
    {
        self::renderDeliveryTemplate($order);
    }

    public static function renderDeliveryPanelFrontend($order): void
    {
        self::renderDeliveryTemplate($order, true);
    }

    private static function renderDeliveryTemplate($order, bool $frontend = false): void
    {
        if (! $order) {
            return;
        }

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

        wc_get_template('order-meta-box.php', ['items' => $items, 'frontend' => $frontend], '', plugin_dir_path(SI_PLUGIN_FILE) . 'views/');
    }
}
