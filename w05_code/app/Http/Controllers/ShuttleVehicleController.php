<?php

namespace App\Http\Controllers;

use App\Models\ShuttleVehicle;
use Illuminate\View\View;

class ShuttleVehicleController extends Controller
{
    /**
     * แสดงรายการรถวิ่งรับส่งทั้งหมดในรูปแบบตาราง
     */
    public function index(): View
    {
        $vehicles = ShuttleVehicle::orderBy('code')->get();

        return view('shuttle_vehicles.index', compact('vehicles'));
    }
}
