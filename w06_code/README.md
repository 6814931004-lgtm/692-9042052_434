# W06 - Shuttle Vehicle (เพิ่ม / แก้ไข / ลบ)

งานต่อจาก w05: เพิ่ม แก้ไข และลบข้อมูลในตาราง `shuttle_vehicle` ด้วย Laravel 12 และ PostgreSQL

## ไฟล์ของงาน w06

| ส่วน | ไฟล์ |
|---|---|
| Route | `routes/web.php` |
| Controller | `app/Http/Controllers/ShuttleVehicleController.php` |
| ตรวจสอบข้อมูล | `app/Http/Requests/ShuttleVehicleRequest.php` |
| Model | `app/Models/ShuttleVehicle.php` |
| หน้ารายการ | `resources/views/shuttle_vehicles/index.blade.php` |
| หน้าเพิ่ม / แก้ไข | `create.blade.php`, `edit.blade.php`, `_form.blade.php` ใน `resources/views/shuttle_vehicles` |
| เทสต์ | `tests/Feature/ShuttleVehicleTest.php` |

## เส้นทาง

| Method | URL | หน้าที่ |
|---|---|---|
| GET | `/shuttle-vehicles` | แสดงรายการ |
| GET | `/shuttle-vehicles/create` | ฟอร์มเพิ่ม |
| POST | `/shuttle-vehicles` | บันทึกข้อมูลใหม่ |
| GET | `/shuttle-vehicles/{id}/edit` | ฟอร์มแก้ไข |
| PUT | `/shuttle-vehicles/{id}` | บันทึกการแก้ไข |
| DELETE | `/shuttle-vehicles/{id}` | ลบ |

## วิธีติดตั้ง

ต้องมี PHP 8.2 ขึ้นไป, Composer และ PostgreSQL ที่สร้างฐานข้อมูล `gisdb` ไว้แล้ว

```
composer install
copy .env.example .env
php artisan key:generate
```

ใส่รหัสผ่าน PostgreSQL ที่ `DB_PASSWORD` ในไฟล์ `.env` แล้วรัน

```
php artisan migrate --seed
php artisan serve
```

เปิด http://127.0.0.1:8000/shuttle-vehicles
