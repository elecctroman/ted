<?php

declare(strict_types=1);

namespace SupplierIntegration\Admin;

use SupplierIntegration\Data\Options;
use SupplierIntegration\Security\Validator;

final class SettingsPage
{
    public static function register(): void
    {
        add_action('admin_init', [self::class, 'addSettingsSections']);
        add_action('admin_enqueue_scripts', [self::class, 'enqueueAssets']);
    }

    public static function enqueueAssets(string $hook): void
    {
        if (! str_contains($hook, 'supplier-integration')) {
            return;
        }

        wp_enqueue_style('supplier-integration-admin', plugins_url('assets/admin.css', SI_PLUGIN_FILE), [], '1.0.0');
        wp_enqueue_script('supplier-integration-admin', plugins_url('assets/admin.js', SI_PLUGIN_FILE), ['jquery'], '1.0.0', true);
    }

    public static function addSettingsSections(): void
    {
        foreach (self::sections() as $section => $label) {
            add_settings_section(
                $section,
                $label,
                static fn () => print '<p>' . esc_html__('Bu bölümde ayarları yapılandırın.', 'supplier-integration') . '</p>',
                Options::OPTION_KEY
            );
        }

        foreach (self::fields() as $field) {
            add_settings_field(
                $field['id'],
                $field['label'],
                [$field['renderer'], 'render'],
                Options::OPTION_KEY,
                $field['section'],
                $field
            );
        }
    }

    public static function render(): void
    {
        Validator::checkCapability();
        $options = get_option(Options::OPTION_KEY, Options::defaults());

        require plugin_dir_path(SI_PLUGIN_FILE) . 'views/settings-page.php';
    }

    private static function sections(): array
    {
        return [
            'general' => __('Genel', 'supplier-integration'),
            'inovapin' => __('Inovapin', 'supplier-integration'),
            'lotus' => __('Lotus', 'supplier-integration'),
            'advanced' => __('Gelişmiş', 'supplier-integration'),
        ];
    }

    private static function fields(): array
    {
        $renderers = [
            'text' => Renderers\TextField::class,
            'password' => Renderers\PasswordField::class,
            'checkbox' => Renderers\CheckboxField::class,
            'select' => Renderers\SelectField::class,
            'readonly' => Renderers\ReadonlyField::class,
            'number' => Renderers\NumberField::class,
        ];

        $fields = [
            [
                'id' => 'commission_percent',
                'label' => __('Komisyon (%)', 'supplier-integration'),
                'type' => 'number',
                'section' => 'general',
                'renderer' => $renderers['number'],
                'step' => '0.01',
            ],
            [
                'id' => 'sku_prefix',
                'label' => __('SKU Öneki', 'supplier-integration'),
                'type' => 'text',
                'section' => 'general',
                'renderer' => $renderers['text'],
            ],
            [
                'id' => 'sync_interval',
                'label' => __('Senkron Aralığı', 'supplier-integration'),
                'type' => 'select',
                'options' => [
                    'every_15min' => __('15 Dakikada bir', 'supplier-integration'),
                    'hourly' => __('Saatlik', 'supplier-integration'),
                    'twicedaily' => __('Günde 2', 'supplier-integration'),
                    'daily' => __('Günlük', 'supplier-integration'),
                ],
                'section' => 'general',
                'renderer' => $renderers['select'],
            ],
            [
                'id' => 'currency_fallback',
                'label' => __('Varsayılan Para Birimi', 'supplier-integration'),
                'type' => 'text',
                'section' => 'general',
                'renderer' => $renderers['text'],
            ],
            [
                'id' => 'enable_supplier_inovapin',
                'label' => __('Inovapin Aktif', 'supplier-integration'),
                'type' => 'checkbox',
                'section' => 'general',
                'renderer' => $renderers['checkbox'],
            ],
            [
                'id' => 'enable_supplier_lotus',
                'label' => __('Lotus Aktif', 'supplier-integration'),
                'type' => 'checkbox',
                'section' => 'general',
                'renderer' => $renderers['checkbox'],
            ],
            [
                'id' => 'inovapin_email',
                'label' => __('E-posta', 'supplier-integration'),
                'type' => 'text',
                'section' => 'inovapin',
                'renderer' => $renderers['text'],
            ],
            [
                'id' => 'inovapin_password',
                'label' => __('Şifre', 'supplier-integration'),
                'type' => 'password',
                'section' => 'inovapin',
                'renderer' => $renderers['password'],
            ],
            [
                'id' => 'inovapin_region_code',
                'label' => __('Bölge Kodu', 'supplier-integration'),
                'type' => 'text',
                'section' => 'inovapin',
                'renderer' => $renderers['text'],
            ],
            [
                'id' => 'inovapin_notify_order_callback_url',
                'label' => __('Sipariş Callback URL', 'supplier-integration'),
                'type' => 'text',
                'section' => 'inovapin',
                'renderer' => $renderers['text'],
            ],
            [
                'id' => 'inovapin_product_update_callback_url',
                'label' => __('Ürün Güncelleme Callback URL', 'supplier-integration'),
                'type' => 'text',
                'section' => 'inovapin',
                'renderer' => $renderers['text'],
            ],
            [
                'id' => 'lotus_api_key',
                'label' => __('API Anahtarı', 'supplier-integration'),
                'type' => 'password',
                'section' => 'lotus',
                'renderer' => $renderers['password'],
            ],
            [
                'id' => 'lotus_auth_mode',
                'label' => __('Kimlik Doğrulama Yöntemi', 'supplier-integration'),
                'type' => 'select',
                'options' => [
                    'query' => __('Sorgu Parametresi', 'supplier-integration'),
                    'header' => __('HTTP Header', 'supplier-integration'),
                ],
                'section' => 'lotus',
                'renderer' => $renderers['select'],
            ],
            [
                'id' => 'lotus_base_url',
                'label' => __('Temel URL', 'supplier-integration'),
                'type' => 'readonly',
                'section' => 'lotus',
                'renderer' => $renderers['readonly'],
            ],
            [
                'id' => 'enable_debug_logs',
                'label' => __('Debug Logları Aktif', 'supplier-integration'),
                'type' => 'checkbox',
                'section' => 'advanced',
                'renderer' => $renderers['checkbox'],
            ],
            [
                'id' => 'rate_limit_per_minute',
                'label' => __('Dakika Başına Limit', 'supplier-integration'),
                'type' => 'number',
                'section' => 'advanced',
                'renderer' => $renderers['number'],
            ],
            [
                'id' => 'max_retry',
                'label' => __('Maksimum Tekrar', 'supplier-integration'),
                'type' => 'number',
                'section' => 'advanced',
                'renderer' => $renderers['number'],
            ],
            [
                'id' => 'timeout_seconds',
                'label' => __('Timeout (sn)', 'supplier-integration'),
                'type' => 'number',
                'section' => 'advanced',
                'renderer' => $renderers['number'],
            ],
            [
                'id' => 'cleanup_on_uninstall',
                'label' => __('Kaldırırken Temizle', 'supplier-integration'),
                'type' => 'checkbox',
                'section' => 'advanced',
                'renderer' => $renderers['checkbox'],
            ],
        ];

        return array_map(static function (array $field) {
            $field['option_key'] = Options::OPTION_KEY;

            return $field;
        }, $fields);
    }
}
