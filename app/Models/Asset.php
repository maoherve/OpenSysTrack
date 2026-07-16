<?php

namespace App\Models;

use App\Enums\AssetType;
use App\Enums\AssetStatus;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
        'user_id',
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

    public function user(): BelongsTo // un asset n'a qu'un user ou 0
    {
        return $this->belongsTo(User::class);
    }
}
