<?php

declare(strict_types=1);

namespace SupplierIntegration\Security;

final class Validator
{
    public static function checkNonce(string $action, string $nonce): void
    {
        if (! wp_verify_nonce($nonce, $action)) {
            wp_die(__('Güvenlik hatası. Lütfen tekrar deneyin.', 'supplier-integration'));
        }
    }

    public static function checkCapability(string $cap = 'manage_woocommerce'): void
    {
        if (! current_user_can($cap)) {
            wp_die(__('Bu işlem için yetkiniz yok.', 'supplier-integration'));
        }
    }

    public static function sanitizeTextarea(?string $value): string
    {
        $allowed = [
            'br' => [],
            'strong' => [],
            'em' => [],
        ];

        return wp_kses($value ?? '', $allowed);
    }

    public static function maskSecret(string $value, string $key): string
    {
        if ($value === '' || $value === null) {
            return '';
        }

        if (str_contains($value, '***')) {
            $options = get_option(\SupplierIntegration\Data\Options::OPTION_KEY, []);
            return $options[$key] ?? '';
        }

        return sanitize_text_field($value);
    }
}
