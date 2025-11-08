<?php

declare(strict_types=1);

namespace SupplierIntegration\Admin;

final class Menu
{
    public static function register(): void
    {
        add_action('admin_menu', [self::class, 'addMenu']);
    }

    public static function addMenu(): void
    {
        add_menu_page(
            __('Tedarikçi Entegrasyonu', 'supplier-integration'),
            __('Tedarikçi Entegrasyonu', 'supplier-integration'),
            'manage_woocommerce',
            'supplier-integration',
            [SettingsPage::class, 'render'],
            'dashicons-randomize',
            56
        );

        add_submenu_page(
            'supplier-integration',
            __('Ayarlar', 'supplier-integration'),
            __('Ayarlar', 'supplier-integration'),
            'manage_woocommerce',
            'supplier-integration',
            [SettingsPage::class, 'render']
        );

        add_submenu_page(
            'supplier-integration',
            __('Senkron ve Durum', 'supplier-integration'),
            __('Senkron ve Durum', 'supplier-integration'),
            'manage_woocommerce',
            'supplier-integration-sync',
            [MappingPage::class, 'renderSync']
        );

        add_submenu_page(
            'supplier-integration',
            __('Eşlemeler', 'supplier-integration'),
            __('Eşlemeler', 'supplier-integration'),
            'manage_woocommerce',
            'supplier-integration-mapping',
            [MappingPage::class, 'render']
        );

        add_submenu_page(
            'supplier-integration',
            __('Loglar', 'supplier-integration'),
            __('Loglar', 'supplier-integration'),
            'manage_woocommerce',
            'supplier-integration-logs',
            [LogsPage::class, 'render']
        );
    }
}
