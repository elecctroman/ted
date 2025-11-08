<?php

declare(strict_types=1);

namespace SupplierIntegration;

use SupplierIntegration\Admin\Menu;
use SupplierIntegration\Admin\ProductMetaBox;
use SupplierIntegration\Admin\OrderMetaBox;
use SupplierIntegration\Admin\SettingsPage;
use SupplierIntegration\Admin\LogsPage;
use SupplierIntegration\Admin\MappingPage;
use SupplierIntegration\Api\RestController;
use SupplierIntegration\Api\WebhookController;
use SupplierIntegration\Orders\RequireFields;
use SupplierIntegration\Sync\Scheduler;
use SupplierIntegration\Data\Options;
use SupplierIntegration\Utils\Logger;
use SupplierIntegration\Orders\OrderService;
use SupplierIntegration\Utils\Helpers;
use SupplierIntegration\Cli\Commands;

final class Bootstrap
{
    private bool $bootstrapped = false;

    public function init(): void
    {
        if ($this->bootstrapped) {
            return;
        }

        add_action('plugins_loaded', [$this, 'onPluginsLoaded']);
        register_activation_hook(SI_PLUGIN_FILE, [$this, 'onActivation']);
        register_deactivation_hook(SI_PLUGIN_FILE, [$this, 'onDeactivation']);
        register_uninstall_hook(SI_PLUGIN_FILE, [self::class, 'onUninstall']);

        $this->bootstrapped = true;
    }

    public function onPluginsLoaded(): void
    {
        load_plugin_textdomain('supplier-integration', false, dirname(plugin_basename(SI_PLUGIN_FILE)) . '/languages/');

        Options::register();
        Menu::register();
        SettingsPage::register();
        LogsPage::register();
        MappingPage::register();
        ProductMetaBox::register();
        OrderMetaBox::register();
        RequireFields::registerHooks();
        Scheduler::register();
        RestController::registerRoutes();
        WebhookController::registerRoutes();
        OrderService::registerHooks();
        Helpers::bootstrap();

        if (defined('WP_CLI') && WP_CLI) {
            Commands::register();
        }
    }

    public function onActivation(): void
    {
        Scheduler::activate();
    }

    public function onDeactivation(): void
    {
        Scheduler::deactivate();
    }

    public static function onUninstall(): void
    {
        if (! Options::shouldCleanup()) {
            return;
        }

        Options::cleanup();
        Logger::purge();
    }
}
