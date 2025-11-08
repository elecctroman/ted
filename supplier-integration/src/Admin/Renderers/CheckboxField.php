<?php

declare(strict_types=1);

namespace SupplierIntegration\Admin\Renderers;

final class CheckboxField extends AbstractRenderer
{
    public static function render(array $args): void
    {
        $checked = checked(true, (bool) self::option($args['id']), false);
        printf('<label><input type="checkbox" name="%1$s[%2$s]" value="1" %3$s /> %4$s</label>', esc_attr($args['option_key'] ?? 'supplier_integration_settings'), esc_attr($args['id']), $checked, esc_html($args['description'] ?? ''));
    }
}
