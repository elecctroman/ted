<?php

declare(strict_types=1);

namespace SupplierIntegration\Admin\Renderers;

final class ReadonlyField extends AbstractRenderer
{
    public static function render(array $args): void
    {
        $value = esc_attr((string) self::option($args['id']));
        printf('<input type="text" readonly="readonly" class="regular-text" value="%1$s" />', $value);
    }
}
