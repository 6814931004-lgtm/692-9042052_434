@extends('layouts.app')

@section('title', 'รายการอาคารเรียน')

@section('content')
    <h2 class="fw-bold mb-4">รายการอาคารเรียน</h2>

    @if ($buildings->isEmpty())
        <p class="text-muted">ยังไม่มีข้อมูลในตาราง</p>
    @else
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-primary">
                    <tr>
                        @foreach ($buildings->first() as $column => $value)
                            <th>{{ $column }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($buildings as $building)
                        <tr>
                            @foreach ($building as $value)
                                <td>{{ $value }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection