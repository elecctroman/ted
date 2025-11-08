<?php

declare(strict_types=1);

namespace SupplierIntegration\Data;

use SupplierIntegration\Security\Validator;

final class Options
{
    public const OPTION_KEY = 'supplier_integration_settings';

    public static function register(): void
    {
        add_action('admin_init', [self::class, 'registerSettings']);
    }

    public static function registerSettings(): void
    {
        register_setting(self::OPTION_KEY, self::OPTION_KEY, [
            'type' => 'array',
            'sanitize_callback' => [self::class, 'sanitize'],
            'default' => self::defaults(),
        ]);
    }

    public static function sanitize(mixed $input): array
    {
        $defaults = self::defaults();
        $output = [];

        if (! is_array($input)) {
            $input = [];
        }

        foreach ($defaults as $key => $value) {
            $inputValue = $input[$key] ?? $value;
            switch ($key) {
                case 'commission_percent':
                    $output[$key] = max(0.0, (float) $inputValue);
                    break;
                case 'sku_prefix':
                case 'currency_fallback':
                case 'inovapin_email':
                case 'inovapin_region_code':
                    $output[$key] = sanitize_text_field((string) $inputValue);
                    break;
                case 'inovapin_notify_order_callback_url':
                case 'inovapin_product_update_callback_url':
                    $output[$key] = esc_url_raw((string) $inputValue);
                    break;
                case 'sync_interval':
                    $allowed = ['hourly', 'twicedaily', 'daily', 'every_15min'];
                    $output[$key] = in_array($inputValue, $allowed, true) ? $inputValue : 'hourly';
                    break;
                case 'enable_supplier_inovapin':
                case 'enable_supplier_lotus':
                case 'enable_debug_logs':
                case 'cleanup_on_uninstall':
                    $output[$key] = (bool) $inputValue;
                    break;
                case 'rate_limit_per_minute':
                case 'max_retry':
                case 'timeout_seconds':
                    $output[$key] = absint($inputValue);
                    break;
                case 'inovapin_password':
                    $output[$key] = Validator::maskSecret((string) $inputValue, 'inovapin_password');
                    break;
                case 'lotus_api_key':
                    $output[$key] = Validator::maskSecret((string) $inputValue, 'lotus_api_key');
                    break;
                case 'lotus_auth_mode':
                    $output[$key] = in_array($inputValue, ['query', 'header'], true) ? $inputValue : 'header';
                    break;
                default:
                    $output[$key] = is_string($inputValue) ? sanitize_text_field($inputValue) : $inputValue;
            }
        }

        return $output;
    }

    public static function defaults(): array
    {
        return [
            'commission_percent' => 0.0,
            'sku_prefix' => 'SUP-',
            'sync_interval' => 'hourly',
            'currency_fallback' => 'TRY',
            'enable_supplier_inovapin' => false,
            'enable_supplier_lotus' => false,
            'inovapin_email' => '',
            'inovapin_password' => '',
            'inovapin_region_code' => 'TR',
            'inovapin_notify_order_callback_url' => '',
            'inovapin_product_update_callback_url' => '',
            'lotus_api_key' => '',
            'lotus_auth_mode' => 'header',
            'lotus_base_url' => 'https://partner.lotuslisans.com.tr',
            'enable_debug_logs' => false,
            'rate_limit_per_minute' => 60,
            'max_retry' => 3,
            'timeout_seconds' => 20,
            'cleanup_on_uninstall' => false,
        ];
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $options = get_option(self::OPTION_KEY, self::defaults());

        return $options[$key] ?? $default;
    }

    public static function shouldCleanup(): bool
    {
        return (bool) self::get('cleanup_on_uninstall', false);
    }

    public static function cleanup(): void
    {
        delete_option(self::OPTION_KEY);
    }
}
