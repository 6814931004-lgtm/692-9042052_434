<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShuttleVehicle extends Model
{
    protected $table = 'shuttle_vehicle';

    protected $fillable = [
        'code',
        'size',
        'active_status',
        'current_lat',
        'current_long',
    ];

    protected function casts(): array
    {
        return [
            'size' => 'integer',
            'current_lat' => 'decimal:7',
            'current_long' => 'decimal:7',
        ];
    }
}
