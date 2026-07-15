<?php

namespace App\Enums;

enum AssetStatus: string
{
    case ACTIVE = 'active';
    case MAINTENANCE = 'maintenance';
    case STOCK = 'stock';
    case RETIRED = 'retired';
    case LOST = 'lost';

    public function label(): string
    {
        return match ($this) {
            self::ACTIVE => 'Active',
            self::MAINTENANCE => 'Maintenance',
            self::STOCK => 'Stock',
            self::RETIRED => 'Retired',
            self::LOST => 'Lost',
        };
    }
}
