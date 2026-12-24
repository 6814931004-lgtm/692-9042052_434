@extends('layouts.app')

@section('title', 'เพิ่มข้อมูลรถรับส่ง')

@section('content')
    <h2 class="fw-bold mb-4">เพิ่มข้อมูลรถรับส่ง</h2>

    <form action="{{ route('shuttle-vehicles.store') }}" method="POST">
        @include('shuttle_vehicles._form')
    </form>
@endsection
