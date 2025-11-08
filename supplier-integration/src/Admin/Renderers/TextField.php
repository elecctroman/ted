<?php

declare(strict_types=1);

namespace SupplierIntegration\Admin\Renderers;

final class TextField extends AbstractRenderer
{
    public static function render(array $args): void
    {
        $value = esc_attr((string) self::option($args['id']));
        printf('<input type="text" name="%1$s[%2$s]" value="%3$s" class="regular-text" />', esc_attr($args['option_key'] ?? 'supplier_integration_settings'), esc_attr($args['id']), $value);
    }
}
