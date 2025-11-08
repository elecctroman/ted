<?php

declare(strict_types=1);

namespace SupplierIntegration\Admin\Renderers;

use SupplierIntegration\Data\Options;

abstract class AbstractRenderer
{
    abstract public static function render(array $args): void;

    protected static function option(string $key): mixed
    {
        $options = get_option(Options::OPTION_KEY, Options::defaults());

        return $options[$key] ?? null;
    }
}
