<?php

declare(strict_types=1);

namespace SupplierIntegration\Sync;

use SupplierIntegration\Data\Options;
use SupplierIntegration\Utils\Logger;

final class Scheduler
{
    public const CRON_HOOK = 'supplier_integration_catalog_sync';

    public static function register(): void
    {
        add_action(self::CRON_HOOK, [self::class, 'handle']);
        add_filter('cron_schedules', [self::class, 'addSchedules']);
    }

    public static function activate(): void
    {
        if (! wp_next_scheduled(self::CRON_HOOK)) {
            wp_schedule_event(time(), Options::get('sync_interval', 'hourly'), self::CRON_HOOK);
        }
    }

    public static function addSchedules(array $schedules): array
    {
        if (! isset($schedules['every_15min'])) {
            $schedules['every_15min'] = [
                'interval' => 15 * MINUTE_IN_SECONDS,
                'display' => __('Her 15 dakikada', 'supplier-integration'),
            ];
        }

        return $schedules;
    }

    public static function deactivate(): void
    {
        wp_clear_scheduled_hook(self::CRON_HOOK);
    }

    public static function handle(): void
    {
        try {
            CatalogSync::sync('all');
        } catch (\Throwable $e) {
            Logger::log('Cron sync failed', ['error' => $e->getMessage()]);
        }
    }
}
