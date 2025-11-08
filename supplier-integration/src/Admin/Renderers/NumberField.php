<?php

declare(strict_types=1);

namespace SupplierIntegration\Admin\Renderers;

final class NumberField extends AbstractRenderer
{
    public static function render(array $args): void
    {
        $value = esc_attr((string) self::option($args['id']));
        $step = isset($args['step']) ? ' step="' . esc_attr((string) $args['step']) . '"' : '';
        printf('<input type="number" name="%1$s[%2$s]" value="%3$s" class="regular-text"%4$s />', esc_attr($args['option_key'] ?? 'supplier_integration_settings'), esc_attr($args['id']), $value, $step);
    }
}
