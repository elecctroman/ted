<?php

declare(strict_types=1);

namespace SupplierIntegration\Api;

use SupplierIntegration\Sync\CatalogSync;
use SupplierIntegration\Utils\Logger;
use WP_REST_Server;
use WP_REST_Request;
use WP_Error;

final class RestController
{
    public static function registerRoutes(): void
    {
        add_action('rest_api_init', [self::class, 'register']);
    }

    public static function register(): void
    {
        register_rest_route('supplier-integration/v1', '/sync/run', [
            'methods' => WP_REST_Server::CREATABLE,
            'permission_callback' => static function () {
                return current_user_can('manage_woocommerce');
            },
            'callback' => [self::class, 'runSync'],
        ]);
    }

    public static function runSync(WP_REST_Request $request)
    {
        $provider = sanitize_text_field((string) $request->get_param('provider')) ?: 'all';
        try {
            CatalogSync::sync($provider);
        } catch (\Throwable $e) {
            Logger::log('Manual sync failed', ['error' => $e->getMessage()]);
            return new WP_Error('supplier_integration_sync_failed', $e->getMessage(), ['status' => 500]);
        }

        return [
            'status' => 'ok',
            'provider' => $provider,
        ];
    }
}
