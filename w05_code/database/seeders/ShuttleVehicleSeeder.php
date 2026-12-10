<?php

namespace Database\Seeders;

use App\Models\ShuttleVehicle;
use Illuminate\Database\Seeder;

class ShuttleVehicleSeeder extends Seeder
{
    /**
     * เพิ่มข้อมูลรถวิ่งรับส่งในมหาวิทยาลัย 3 รายการ
     */
    public function run(): void
    {
        $vehicles = [
            ['code' => 'BUS-01', 'size' => 14, 'active_status' => 'running', 'current_lat' => 12.6629916, 'current_long' => 102.1039476],
            ['code' => 'BUS-02', 'size' => 14, 'active_status' => 'hold',    'current_lat' => 12.6635000, 'current_long' => 102.1045000],
            ['code' => 'BUS-03', 'size' => 20, 'active_status' => 'running', 'current_lat' => 12.6647222, 'current_long' => 102.1034296],
        ];

        foreach ($vehicles as $vehicle) {
            ShuttleVehicle::updateOrCreate(['code' => $vehicle['code']], $vehicle);
        }
    }
}
