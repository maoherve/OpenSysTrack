<?php

namespace App\Enums;

enum AssetType: string
{
    case LAPTOP = 'laptop';
    case DESKTOP = 'desktop';
    case SERVER = 'server';
    case PHONE = 'phone';
    case TABLET = 'tablet';
    case MONITOR = 'monitor';
    case PRINTER = 'printer';
    case NETWORK = 'network';
    case STORAGE = 'storage';
    case OTHER = 'other';

    public function label(): string
    {
        return match ($this) {
            self::LAPTOP => 'Laptop',
            self::DESKTOP => 'Desktop',
            self::SERVER => 'Server',
            self::PHONE => 'Phone',
            self::TABLET => 'Tablet',
            self::MONITOR => 'Monitor',
            self::PRINTER => 'Printer',
            self::NETWORK => 'Network',
            self::STORAGE => 'Storage',
            self::OTHER => 'Other',
        };
    }
}
