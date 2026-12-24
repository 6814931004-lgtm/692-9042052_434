<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShuttleVehicle extends Model
{
    /**
     * สถานะที่เลือกได้ (ค่าในฐานข้อมูล => ข้อความที่แสดง)
     *
     * @var array<string, string>
     */
    public const STATUSES = [
        'running' => 'กำลังวิ่ง',
        'hold' => 'หยุดพัก',
    ];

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
