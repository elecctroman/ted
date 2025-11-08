<?php

declare(strict_types=1);

namespace SupplierIntegration\Admin\Renderers;

final class PasswordField extends AbstractRenderer
{
    public static function render(array $args): void
    {
        $stored = (string) self::option($args['id']);
        $display = $stored !== '' ? substr($stored, 0, 2) . '***' : '';
        printf('<input type="password" name="%1$s[%2$s]" value="%3$s" class="regular-text" autocomplete="off" />', esc_attr($args['option_key'] ?? 'supplier_integration_settings'), esc_attr($args['id']), esc_attr($display));
    }
}
