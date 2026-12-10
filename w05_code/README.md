# W05 - Shuttle Vehicle

ไฟล์เฉพาะงาน w05 (โปรเจกต์เต็มอยู่ที่ `E:\Th_pro\w05\gis-id-w05`)

| ข้อ | ไฟล์ |
|---|---|
| 1. สร้างตาราง `shuttle_vehicle` | `database/migrations/2026_12_03_031904_create_shuttle_vehicle_table.php` |
| 2. เพิ่มข้อมูล 3 รายการ | `database/seeders/ShuttleVehicleSeeder.php` (เรียกจาก `DatabaseSeeder.php`) |
| 3. Model | `app/Models/ShuttleVehicle.php` |
| 3. Controller | `app/Http/Controllers/ShuttleVehicleController.php` |
| 3. View | `resources/views/shuttle_vehicles/index.blade.php` |
| Route `/shuttle-vehicles` | `routes/web.php` (บรรทัดสุดท้าย) |
| เมนู "รถรับส่ง (Shuttle)" | `resources/views/layouts/app.blade.php` |

## คำสั่งที่ใช้
```
php artisan migrate
php artisan db:seed --class=ShuttleVehicleSeeder
php artisan serve
```
เปิด http://127.0.0.1:8000/shuttle-vehicles
