<?php

declare(strict_types=1);

namespace SupplierIntegration\Api;

use SupplierIntegration\Orders\OrderService;
use SupplierIntegration\Utils\Logger;
use WP_Error;
use WP_REST_Request;
use WP_REST_Server;

final class WebhookController
{
    public static function registerRoutes(): void
    {
        add_action('rest_api_init', [self::class, 'register']);
    }

    public static function register(): void
    {
        register_rest_route('supplier-integration/v1', '/inovapin/order-callback', [
            'methods' => WP_REST_Server::CREATABLE,
            'permission_callback' => '__return_true',
            'callback' => [self::class, 'handleOrderCallback'],
        ]);

        register_rest_route('supplier-integration/v1', '/inovapin/product-update', [
            'methods' => WP_REST_Server::CREATABLE,
            'permission_callback' => '__return_true',
            'callback' => [self::class, 'handleProductUpdate'],
        ]);
    }

    public static function handleOrderCallback(WP_REST_Request $request)
    {
        $apiKey = $request->get_header('apikey');
        $expected = get_transient('supplier_integration_inovapin_customer_key');
        if (! $apiKey || $apiKey !== $expected) {
            return new WP_Error('forbidden', __('Geçersiz anahtar.', 'supplier-integration'), ['status' => 403]);
        }

        $payload = $request->get_json_params();
        OrderService::handleInovapinCallback($payload);

        return ['status' => 'received'];
    }

    public static function handleProductUpdate(WP_REST_Request $request)
    {
        $apiKey = $request->get_header('apikey');
        $expected = get_transient('supplier_integration_inovapin_customer_key');
        if (! $apiKey || $apiKey !== $expected) {
            return new WP_Error('forbidden', __('Geçersiz anahtar.', 'supplier-integration'), ['status' => 403]);
        }

        $payload = $request->get_json_params();
        Logger::log('Inovapin product delta received', ['payload' => $payload]);

        return ['status' => 'received'];
    }
}
