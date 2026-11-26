@extends('layouts.app')

@section('title', 'Form')

@section('content')
    <!-- โหลด Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    @php
        // สไตล์กล่องข้อความ (Tailwind)
        $input = 'w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500';
        $label = 'block font-medium text-gray-700 mb-1';
    @endphp

    <div class="font-sans">

        <!-- 1. กล่องหัวข้อ (ใส่หัวข้อตามเอกสาร PDF 176) -->
        <div class="border-2 border-gray-800 rounded-2xl p-6 mb-6">
            <h1 class="text-2xl md:text-3xl font-bold text-black leading-snug">
                ขออนุญาตรายงานผลการบำเพ็ญประโยชน์และขอความอนุเคราะห์บันทึกชั่วโมงกิจกรรม
            </h1>
        </div>

        <!-- 2. กล่องเนื้อหาหลัก -->
        <div class="border border-gray-300 min-h-[350px] p-8 rounded-lg">

            {{-- เปิดฟอร์มด้วย spatie/laravel-html --}}
            {{ html()->form('POST', url('/form'))->acceptsFiles()->class('flex flex-col gap-4:')->open() }}

                <div>
                    {{ html()->label('คำนำหน้า', 'prefix')->class($label) }}
                    {{ html()->select('prefix', ['' => '-- เลือก --', 'นาย' => 'นาย', 'นางสาว' => 'นางสาว'])->class($input) }}
                </div>

                <div>
                    {{ html()->label('ชื่อ - นามสกุล', 'fullname')->class($label) }}
                    {{ html()->text('fullname')->class($input) }}
                </div>

                <div>
                    {{ html()->label('รหัสนักศึกษา', 'student_id')->class($label) }}
                    {{ html()->text('student_id')->class($input) }}
                </div>

                <div>
                    {{ html()->label('คณะ', 'faculty')->class($label) }}
                    {{ html()->text('faculty')->class($input) }}
                </div>

                <div>
                    {{ html()->label('สาขาวิชา', 'major')->class($label) }}
                    {{ html()->text('major')->class($input) }}
                </div>

                <div>
                    {{ html()->label('โทรศัพท์มือถือ', 'phone')->class($label) }}
                    {{ html()->input('tel', 'phone')->class($input) }}
                </div>

                <div>
                    {{ html()->label('สถานที่บำเพ็ญประโยชน์', 'place')->class($label) }}
                    {{ html()->text('place')->class($input) }}
                </div>

                <div>
                    {{ html()->label('วันที่ทำกิจกรรม', 'activity_date')->class($label) }}
                    {{ html()->date('activity_date')->class($input) }}
                </div>

                <div>
                    {{ html()->label('ตั้งแต่เวลา', 'start_time')->class($label) }}
                    {{ html()->input('time', 'start_time')->class($input) }}
                </div>

                <div>
                    {{ html()->label('รวมจำนวนชั่วโมง', 'hours')->class($label) }}
                    {{ html()->input('number', 'hours')->class($input)->attributes(['min' => 0, 'step' => 0.5]) }}
                </div>

                <div>
                    {{ html()->label('ลักษณะกิจกรรม/งานที่ได้รับมอบหมาย (๑)', 'task_1')->class($label) }}
                    {{ html()->text('task_1')->class($input) }}
                </div>

                <div>
                    {{ html()->label('ลักษณะกิจกรรม/งานที่ได้รับมอบหมาย (๒)', 'task_2')->class($label) }}
                    {{ html()->text('task_2')->class($input) }}
                </div>

                <div>
                    {{ html()->label('ลักษณะกิจกรรม/งานที่ได้รับมอบหมาย (๓)', 'task_3')->class($label) }}
                    {{ html()->text('task_3')->class($input) }}
                </div>

                <div>
                    <span class="{{ $label }}">สิ่งที่ส่งมาด้วย</span>
                    <label class="flex items-center gap-2">
                        {{ html()->checkbox('attach_photo', false, '1') }} ภาพถ่ายกิจกรรม
                    </label>
                    <label class="flex items-center gap-2">
                        {{ html()->checkbox('attach_other', false, '1') }} หลักฐานอื่นๆ
                    </label>
                </div>

                <div>
                    {{ html()->label('รายละเอียดหลักฐานอื่นๆ', 'attach_other_detail')->class($label) }}
                    {{ html()->text('attach_other_detail')->class($input) }}
                </div>

                <div>
                    {{ html()->label('ภาพที่ ๑', 'photo_1')->class($label) }}
                    {{ html()->file('photo_1')->accept('image/*')->class($input) }}
                </div>

                <div>
                    {{ html()->label('ภาพที่ ๒', 'photo_2')->class($label) }}
                    {{ html()->file('photo_2')->accept('image/*')->class($input) }}
                </div>

                <div class="flex gap-3 pt-2">
                    {{ html()->submit('ส่งรายงาน')->class('bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg') }}
                    {{ html()->reset('ล้างข้อมูล')->class('bg-gray-200 hover:bg-gray-300 px-6 py-2 rounded-lg') }}
                </div>

            {{ html()->form()->close() }}
        </div>

    </div>
@endsection
