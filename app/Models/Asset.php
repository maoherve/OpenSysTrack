<?php

namespace App\Models;

use App\Enums\AssetType;
use App\Enums\AssetStatus;
use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    protected $fillable = [
        'name',
        'type',
        'brand',
        'model',
        'serial_number',
        'status',
        'purchase_date',
        'purchase_price',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'status' => AssetStatus::class,
            'type' => AssetType::class,
            'purchase_date' => 'date',
            'purchase_price' => 'decimal:2',
        ];
    }
}
