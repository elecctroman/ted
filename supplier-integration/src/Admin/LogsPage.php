<?php

declare(strict_types=1);

namespace SupplierIntegration\Admin;

use SupplierIntegration\Utils\Logger;

final class LogsPage
{
    public static function register(): void
    {
        add_action('admin_post_supplier_integration_download_logs', [self::class, 'download']);
    }

    public static function render(): void
    {
        $logs = Logger::read();
        require plugin_dir_path(SI_PLUGIN_FILE) . 'views/logs-page.php';
    }

    public static function download(): void
    {
        check_admin_referer('supplier_integration_download_logs');
        $logs = Logger::read(1000);
        header('Content-Type: text/plain');
        header('Content-Disposition: attachment; filename="supplier-integration.log"');
        echo implode("\n", $logs);
        exit;
    }
}
