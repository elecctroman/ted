<?php

declare(strict_types=1);

namespace SupplierIntegration\Security;

final class Idempotency
{
    public static function once(string $key, callable $callback)
    {
        $lockKey = 'supplier_integration_lock_' . md5($key);
        if (get_transient($lockKey)) {
            return null;
        }

        set_transient($lockKey, 1, MINUTE_IN_SECONDS * 10);

        try {
            return $callback();
        } finally {
            delete_transient($lockKey);
        }
    }
}
