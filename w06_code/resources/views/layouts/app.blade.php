<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'รายวิชา GIS')</title>
    <!-- เรียกใช้ Bootstrap 5 และฟอนต์ภาษาไทย -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Sarabun', sans-serif;
            background-color: #f4f6f9;
        }
    </style>
</head>
<body>

    <!-- 1. แถบเมนูสีน้ำเงินด้านบน (Navbar) -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm py-3">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('gis') }}">รายวิชา GIS</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link text-white mx-2" href="{{ route('gis') }}">แนะนำรายวิชา (GIS)</a>
                <a class="nav-link text-white mx-2" href="{{ route('bio') }}">ผู้จัดทำ (Bio)</a>
                <a class="nav-link text-white mx-2" href="{{ route('assignment') }}">ภาระงาน (Assignment)</a>
                <a class="nav-link text-white mx-2" href="{{ route('shuttle-vehicles.index') }}">รถรับส่ง (Shuttle)</a>
            </div>
        </div>
    </nav>

    <!-- 2. กล่องเนื้อหาหลัก -->
    <div class="container my-5">
        <!-- กล่องสีขาวมีเงา -->
        <div class="bg-white p-4 p-md-5 rounded-3 shadow-sm">
            @yield('content')
        </div>

        <!-- ย้าย Copyright ออกมาไว้นอกกรอบสีขาวตรงนี้แล้วครับ (ชิดซ้ายด้านล่าง) -->
        @if (!Route::is('bio'))
            <div class="mt-3 text-dark fw-medium">
                <p class="mb-0">Copyright Faculty of Digital Technology@RBRU</p>
            </div>
        @endif
    </div>

</body>
</html>