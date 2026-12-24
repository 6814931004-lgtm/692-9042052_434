<?php

namespace App\Http\Requests;

use App\Models\ShuttleVehicle;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ShuttleVehicleRequest extends FormRequest
{
    /**
     * กฎตรวจสอบข้อมูล ใช้ร่วมกันทั้งตอนเพิ่มและตอนแก้ไข
     *
     * @return array<string, array<int, ValidationRule|string|object>>
     */
    public function rules(): array
    {
        return [
            'code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('shuttle_vehicle', 'code')->ignore($this->route('shuttle_vehicle')),
            ],
            'size' => ['required', 'integer', 'min:1', 'max:100'],
            'active_status' => ['required', Rule::in(array_keys(ShuttleVehicle::STATUSES))],
            'current_lat' => ['required', 'numeric', 'between:-90,90'],
            'current_long' => ['required', 'numeric', 'between:-180,180'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => 'กรุณากรอก:attribute',
            'integer' => ':attributeต้องเป็นจำนวนเต็ม',
            'numeric' => ':attributeต้องเป็นตัวเลข',
            'between' => ':attributeต้องอยู่ระหว่าง :min ถึง :max',
            'size.min' => ':attributeต้องไม่น้อยกว่า :min',
            'size.max' => ':attributeต้องไม่เกิน :max',
            'code.max' => ':attributeต้องยาวไม่เกิน :max ตัวอักษร',
            'code.unique' => ':attributeนี้มีอยู่ในระบบแล้ว',
            'active_status.in' => ':attributeที่เลือกไม่ถูกต้อง',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'code' => 'รหัสรถ',
            'size' => 'จำนวนที่นั่ง',
            'active_status' => 'สถานะ',
            'current_lat' => 'ละติจูด',
            'current_long' => 'ลองจิจูด',
        ];
    }
}
