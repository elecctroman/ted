<?php

declare(strict_types=1);

namespace SupplierIntegration\Cli;

use SupplierIntegration\Sync\CatalogSync;
use SupplierIntegration\Api\InovapinAdapter;
use SupplierIntegration\Api\Client;
use SupplierIntegration\Orders\OrderService;

final class Commands
{
    public static function register(): void
    {
        \WP_CLI::add_command('supplier sync', [self::class, 'sync']);
        \WP_CLI::add_command('supplier orders:push', [self::class, 'pushOrder']);
        \WP_CLI::add_command('supplier debug:token-refresh', [self::class, 'refreshToken']);
    }

    public static function sync(array $args, array $assocArgs): void
    {
        $provider = $assocArgs['provider'] ?? 'all';
        CatalogSync::sync($provider);
        \WP_CLI::success('Sync completed for ' . $provider);
    }

    public static function pushOrder(array $args, array $assocArgs): void
    {
        $orderId = isset($assocArgs['order_id']) ? (int) $assocArgs['order_id'] : 0;
        if (! $orderId) {
            \WP_CLI::error('order_id parametresi gerekli');
            return;
        }

        OrderService::pushOrder($orderId);
        \WP_CLI::success('Order pushed: ' . $orderId);
    }

    public static function refreshToken(): void
    {
        $adapter = new InovapinAdapter(new Client());
        $adapter->authenticate();
        \WP_CLI::success('Token yenilendi');
    }
}
