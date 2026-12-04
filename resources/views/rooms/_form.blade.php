<div class="row">
<div class="col-md-6 mb-3">
    <label class="form-label">Hotel <span class="text-danger">*</span></label>
    <select name="hotel_id" class="form-select @error('hotel_id') is-invalid @enderror" required autofocus>
        <option value="">-- Pilih Hotel --</option>@foreach ($hotels as $h)<option value="{{ $h->id }}" @selected(old('hotel_id', $row->hotel_id ?? '') == $h->id)>{{ $h->name }}</option>@endforeach
    </select>
    @error('hotel_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="col-md-6 mb-3">
    <label class="form-label">Tipe Kamar <span class="text-danger">*</span></label>
    <select name="room_type_id" class="form-select @error('room_type_id') is-invalid @enderror" required>
        <option value="">-- Pilih Tipe --</option>@foreach ($roomTypes as $t)<option value="{{ $t->id }}" @selected(old('room_type_id', $row->room_type_id ?? '') == $t->id)>{{ $t->name }}</option>@endforeach
    </select>
    @error('room_type_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="col-md-4 mb-3">
    <label class="form-label">Nomor Kamar <span class="text-danger">*</span></label>
    <input type="text" name="room_number" value="{{ old('room_number', $row->room_number ?? '') }}" class="form-control @error('room_number') is-invalid @enderror" placeholder="Contoh: 101" required>
    @error('room_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="col-md-4 mb-3">
    <label class="form-label">Harga per Malam (Rp) <span class="text-danger">*</span></label>
    <input type="number" name="price_per_night" value="{{ old('price_per_night', $row->price_per_night ?? '') }}" class="form-control @error('price_per_night') is-invalid @enderror" placeholder="850000" min="0" required>
    @error('price_per_night')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="col-md-4 mb-3">
    <label class="form-label">Kapasitas Tamu <span class="text-danger">*</span></label>
    <input type="number" name="capacity" value="{{ old('capacity', $row->capacity ?? '2') }}" class="form-control @error('capacity') is-invalid @enderror" placeholder="2" min="1" required>
    @error('capacity')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="col-md-6 mb-3">
    <label class="form-label">Status <span class="text-danger">*</span></label>
    <select name="status" class="form-select @error('status') is-invalid @enderror" required>
        <option value="available" @selected(old('status', $row->status ?? 'available') == 'available')>Available</option><option value="maintenance" @selected(old('status', $row->status ?? 'available') == 'maintenance')>Maintenance</option>
    </select>
    @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="col-md-12 mb-3">
    <label class="form-label">Fasilitas</label>
    <textarea name="facilities" rows="3" class="form-control @error('facilities') is-invalid @enderror" placeholder="AC, WiFi, TV, Sarapan (pisahkan dengan koma)">{{ old('facilities', $row->facilities ?? '') }}</textarea>
    @error('facilities')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="col-12 mb-3">
    <label class="form-label">Gambar Kamar</label>
    <div class="d-flex align-items-center gap-3">
        <img id="img-preview" src="{{ img_src($row->img_url ?? null) }}" class="img-preview" alt="Preview">
        <div class="flex-grow-1">
            <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/png,image/jpeg,image/webp" data-preview="#img-preview" data-max-mb="2">
            <div class="form-text">JPG / PNG / WEBP, maksimal 2 MB.</div>
            <div class="file-error"></div>
            @error('image')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>
    </div>
</div>
</div>
