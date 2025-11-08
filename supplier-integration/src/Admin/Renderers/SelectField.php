<?php

declare(strict_types=1);

namespace SupplierIntegration\Admin\Renderers;

final class SelectField extends AbstractRenderer
{
    public static function render(array $args): void
    {
        $current = (string) self::option($args['id']);
        echo '<select name="' . esc_attr($args['option_key'] ?? 'supplier_integration_settings') . '[' . esc_attr($args['id']) . ']" class="regular-text">';
        foreach (($args['options'] ?? []) as $value => $label) {
            printf('<option value="%1$s" %2$s>%3$s</option>', esc_attr((string) $value), selected($current, (string) $value, false), esc_html((string) $label));
        }
        echo '</select>';
    }
}
