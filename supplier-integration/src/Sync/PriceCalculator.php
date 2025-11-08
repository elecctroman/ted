<?php

declare(strict_types=1);

namespace SupplierIntegration\Sync;

final class PriceCalculator
{
    public static function calculateDisplayPrice(float $basePrice, float $commissionPercent): float
    {
        $multiplier = 1 + ($commissionPercent / 100);
        $price = $basePrice * $multiplier;

        return round($price, 2);
    }
}
