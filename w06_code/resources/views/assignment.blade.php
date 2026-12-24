@extends('layouts.app')

@section('title', 'รายการงาน')

@section('content')
    <h1 class="text-danger">ภาระงานของรายวิชา (Assignments)</h1>
    <hr>
    
    <ul class="list-group mt-4 shadow-sm">
        <!-- งานที่ 1 -->
        <li class="list-group-item d-flex justify-content-between align-items-center p-3">
            <div>
                <strong>วิชาเขียนโปรแกรมเว็บขั้นสูง:</strong> ส่งงานสร้างหน้าเว็บด้วย Blade Template (อ.นิทัศน์)
            </div>
            <div>
                <span class="badge bg-success rounded-pill me-3">ส่งแล้ว</span>
                <!-- เปลี่ยนลิงก์นี้เป็น github ของคุณ -->
                <a href="#" target="_blank" class="btn btn-sm btn-primary">ดูงาน</a>
            </div>
        </li>

        <!-- งานที่ 2 (w03) -->
        <li class="list-group-item d-flex justify-content-between align-items-center p-3">
            <div>
                <strong>วิชาเขียนโปรแกรมเว็บขั้นสูง:</strong> ส่งงานสร้างหน้าเว็บฟอร์มคำร้อง PDF 176 (ด้วย spatie/laravel-html)
            </div>
            <div>
                <span class="badge bg-success rounded-pill me-3">ส่งแล้ว</span>
                <!-- งานนี้อยู่ในโปรเจกต์ w02 (E:\Th_pro\w02\my-assignment) ต้องรัน: php artisan serve --port=8124 -->
                <a href="http://127.0.0.1:8124/form" target="_blank" class="btn btn-sm btn-primary">ดูงาน</a>
            </div>
        </li>

        <!-- งานที่ 3 (w04) -->
        <li class="list-group-item d-flex justify-content-between align-items-center p-3">
            <div>
                <strong>วิชาเขียนโปรแกรมเว็บขั้นสูง:</strong> สร้างตาราง Building ด้วย Migration และเพิ่มข้อมูลอาคารเรียนด้วย Seeding (PostgreSQL)
            </div>
            <div>
                <span class="badge bg-success rounded-pill me-3">ส่งแล้ว</span>
                <a href="{{ route('buildings') }}" class="btn btn-sm btn-primary">ดูงาน</a>
            </div>
        </li>
    </ul>
@endsection