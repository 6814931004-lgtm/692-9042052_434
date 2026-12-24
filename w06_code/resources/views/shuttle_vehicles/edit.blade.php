@extends('layouts.app')

@section('title', 'แก้ไขข้อมูลรถรับส่ง')

@section('content')
    <h2 class="fw-bold mb-4">แก้ไขข้อมูลรถรับส่ง: {{ $vehicle->code }}</h2>

    <form action="{{ route('shuttle-vehicles.update', $vehicle) }}" method="POST">
        @method('PUT')
        @include('shuttle_vehicles._form')
    </form>
@endsection
