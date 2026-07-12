<?php

namespace App\Models;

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
}
