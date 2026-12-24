<?php

namespace App\Http\Controllers;

use App\Http\Requests\ShuttleVehicleRequest;
use App\Models\ShuttleVehicle;
use Illuminate\Http\RedirectResponse;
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

    /**
     * แสดงฟอร์มเพิ่มข้อมูลรถ
     */
    public function create(): View
    {
        return view('shuttle_vehicles.create', ['vehicle' => new ShuttleVehicle]);
    }

    /**
     * บันทึกข้อมูลรถคันใหม่
     */
    public function store(ShuttleVehicleRequest $request): RedirectResponse
    {
        $vehicle = ShuttleVehicle::create($request->validated());

        return redirect()
            ->route('shuttle-vehicles.index')
            ->with('success', "เพิ่มข้อมูลรถ {$vehicle->code} เรียบร้อยแล้ว");
    }

    /**
     * แสดงฟอร์มแก้ไขข้อมูลรถ
     */
    public function edit(ShuttleVehicle $shuttleVehicle): View
    {
        return view('shuttle_vehicles.edit', ['vehicle' => $shuttleVehicle]);
    }

    /**
     * บันทึกการแก้ไขข้อมูลรถ
     */
    public function update(ShuttleVehicleRequest $request, ShuttleVehicle $shuttleVehicle): RedirectResponse
    {
        $shuttleVehicle->update($request->validated());

        return redirect()
            ->route('shuttle-vehicles.index')
            ->with('success', "แก้ไขข้อมูลรถ {$shuttleVehicle->code} เรียบร้อยแล้ว");
    }

    /**
     * ลบข้อมูลรถ
     */
    public function destroy(ShuttleVehicle $shuttleVehicle): RedirectResponse
    {
        $shuttleVehicle->delete();

        return redirect()
            ->route('shuttle-vehicles.index')
            ->with('success', "ลบข้อมูลรถ {$shuttleVehicle->code} เรียบร้อยแล้ว");
    }
}
