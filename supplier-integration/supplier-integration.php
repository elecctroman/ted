<?php
/**
 * Plugin Name: Tedarikçi Entegrasyonu
 * Plugin URI: https://example.com/
 * Description: WooCommerce için çoklu tedarikçi entegrasyon eklentisi.
 * Version: 1.0.0
 * Author: OpenAI
 * Author URI: https://example.com/
 * Text Domain: supplier-integration
 * Domain Path: /languages
 * Requires PHP: 8.1
 * Requires at least: 6.0
 * Requires Plugins: woocommerce
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

if (! defined('SI_PLUGIN_FILE')) {
    define('SI_PLUGIN_FILE', __FILE__);
}

if (version_compare(PHP_VERSION, '8.1', '<')) {
    return;
}

use SupplierIntegration\Bootstrap;

spl_autoload_register(static function (string $class): void {
    if (str_starts_with($class, 'SupplierIntegration\\')) {
        $path = __DIR__ . '/src/' . str_replace('SupplierIntegration\\', '', $class);
        $path = str_replace('\\', '/', $path) . '.php';
        if (file_exists($path)) {
            require_once $path;
        }
    }
});

if (! function_exists('supplier_integration')) {
    function supplier_integration(): Bootstrap
    {
        static $instance;
        if (! $instance instanceof Bootstrap) {
            $instance = new Bootstrap();
        }

        return $instance;
    }
}

supplier_integration()->init();
