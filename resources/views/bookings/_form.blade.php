<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Customer <span class="text-danger">*</span></label>
        <select name="user_id" class="form-select @error('user_id') is-invalid @enderror" required autofocus>
            <option value="">-- Pilih Customer --</option>
            @foreach ($users as $u)
                <option value="{{ $u->id }}" @selected(old('user_id', $row->user_id ?? '') == $u->id)>{{ $u->name }} ({{ $u->email }})</option>
            @endforeach
        </select>
        @error('user_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Kamar <span class="text-danger">*</span></label>
        <select name="room_id" class="form-select @error('room_id') is-invalid @enderror" required>
            <option value="">-- Pilih Kamar --</option>
            @foreach ($rooms as $r)
                <option value="{{ $r->id }}" @selected(old('room_id', $row->room_id ?? '') == $r->id)>{{ $r->hotel->name }} - {{ $r->roomType->name }} ({{ $r->room_number }}) - {{ rupiah($r->price_per_night) }}</option>
            @endforeach
        </select>
        @error('room_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Nama Tamu <span class="text-danger">*</span></label>
        <input type="text" name="guest_name" value="{{ old('guest_name', $row->guest_name ?? '') }}" class="form-control @error('guest_name') is-invalid @enderror" placeholder="Nama tamu" required>
        @error('guest_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">No. WhatsApp Tamu <span class="text-danger">*</span></label>
        <input type="text" name="guest_phone" value="{{ old('guest_phone', $row->guest_phone ?? '') }}" class="form-control @error('guest_phone') is-invalid @enderror" placeholder="08123456789" required>
        @error('guest_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Check-in <span class="text-danger">*</span></label>
        <input type="date" name="check_in_date" value="{{ old('check_in_date', isset($row) ? $row->check_in_date->format('Y-m-d') : '') }}" class="form-control @error('check_in_date') is-invalid @enderror" required>
        @error('check_in_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Check-out <span class="text-danger">*</span></label>
        <input type="date" name="check_out_date" value="{{ old('check_out_date', isset($row) ? $row->check_out_date->format('Y-m-d') : '') }}" class="form-control @error('check_out_date') is-invalid @enderror" required>
        @error('check_out_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Status <span class="text-danger">*</span></label>
        <select name="status" class="form-select @error('status') is-invalid @enderror" required>
            @foreach (\App\Models\Booking::STATUSES as $s)
                <option value="{{ $s }}" @selected(old('status', $row->status ?? 'pending') == $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12 mb-2">
        <label class="form-label">Catatan</label>
        <textarea name="notes" rows="2" class="form-control" placeholder="Catatan tamu (opsional)">{{ old('notes', $row->notes ?? '') }}</textarea>
        <div class="form-text">Total malam dan total harga dihitung otomatis dari harga kamar.</div>
    </div>
</div>
