@csrf

<div class="row g-3">
    <div class="col-md-6">
        <label for="code" class="form-label">รหัสรถ (code)</label>
        <input type="text" id="code" name="code" maxlength="255" required placeholder="เช่น BUS-04"
            class="form-control @error('code') is-invalid @enderror" value="{{ old('code', $vehicle->code) }}">
        @error('code')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="size" class="form-label">จำนวนที่นั่ง (size)</label>
        <input type="number" id="size" name="size" min="1" max="100" required
            class="form-control @error('size') is-invalid @enderror" value="{{ old('size', $vehicle->size) }}">
        @error('size')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-12">
        <label for="active_status" class="form-label">สถานะ (active_status)</label>
        <select id="active_status" name="active_status" required
            class="form-select @error('active_status') is-invalid @enderror">
            <option value="">-- เลือกสถานะ --</option>
            @foreach (\App\Models\ShuttleVehicle::STATUSES as $value => $label)
                <option value="{{ $value }}" @selected(old('active_status', $vehicle->active_status) === $value)>
                    {{ $label }} ({{ $value }})
                </option>
            @endforeach
        </select>
        @error('active_status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="current_lat" class="form-label">ละติจูด (current_lat)</label>
        <input type="number" id="current_lat" name="current_lat" step="0.0000001" min="-90" max="90" required
            placeholder="เช่น 12.6629916" class="form-control @error('current_lat') is-invalid @enderror"
            value="{{ old('current_lat', $vehicle->current_lat) }}">
        @error('current_lat')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="current_long" class="form-label">ลองจิจูด (current_long)</label>
        <input type="number" id="current_long" name="current_long" step="0.0000001" min="-180" max="180" required
            placeholder="เช่น 102.1039476" class="form-control @error('current_long') is-invalid @enderror"
            value="{{ old('current_long', $vehicle->current_long) }}">
        @error('current_long')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="mt-4">
    <button type="submit" class="btn btn-primary">บันทึก</button>
    <a href="{{ route('shuttle-vehicles.index') }}" class="btn btn-secondary">ยกเลิก</a>
</div>
