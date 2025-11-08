<?php

declare(strict_types=1);

namespace SupplierIntegration\Admin;

use SupplierIntegration\Sync\CatalogSync;

final class MappingPage
{
    public static function register(): void
    {
        add_action('admin_post_supplier_integration_manual_sync', [self::class, 'manualSync']);
    }

    public static function render(): void
    {
        require plugin_dir_path(SI_PLUGIN_FILE) . 'views/mapping-page.php';
    }

    public static function renderSync(): void
    {
        require plugin_dir_path(SI_PLUGIN_FILE) . 'views/mapping-page.php';
    }

    public static function manualSync(): void
    {
        check_admin_referer('supplier_integration_manual_sync');
        CatalogSync::sync('all');
        wp_safe_redirect(add_query_arg('synced', '1', wp_get_referer() ?: admin_url()));
        exit;
    }
}
