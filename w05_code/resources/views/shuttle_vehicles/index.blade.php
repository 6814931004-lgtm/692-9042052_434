@extends('layouts.app')

@section('title', 'รถวิ่งรับส่งในมหาวิทยาลัย')

@section('content')
    <h2 class="fw-bold mb-4">รถวิ่งรับส่งในมหาวิทยาลัย (Shuttle Vehicle)</h2>

    @if ($vehicles->isEmpty())
        <p class="text-muted">ยังไม่มีข้อมูลในตาราง</p>
    @else
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-primary">
                    <tr>
                        <th class="text-center">ลำดับ</th>
                        <th>รหัสรถ (code)</th>
                        <th class="text-end">จำนวนที่นั่ง (size)</th>
                        <th class="text-center">สถานะ (active_status)</th>
                        <th class="text-end">ละติจูด (current_lat)</th>
                        <th class="text-end">ลองจิจูด (current_long)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($vehicles as $vehicle)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td class="fw-semibold">{{ $vehicle->code }}</td>
                            <td class="text-end">{{ $vehicle->size }}</td>
                            <td class="text-center">
                                <span class="badge {{ $vehicle->active_status === 'running' ? 'bg-success' : 'bg-warning text-dark' }}">
                                    {{ $vehicle->active_status }}
                                </span>
                            </td>
                            <td class="text-end">{{ $vehicle->current_lat }}</td>
                            <td class="text-end">{{ $vehicle->current_long }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p class="text-muted mb-0">ทั้งหมด {{ $vehicles->count() }} คัน</p>
    @endif
@endsection
