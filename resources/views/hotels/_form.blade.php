<div class="row">
<div class="col-md-8 mb-3">
    <label class="form-label">Nama Hotel <span class="text-danger">*</span></label>
    <input type="text" name="name" value="{{ old('name', $row->name ?? '') }}" class="form-control @error('name') is-invalid @enderror" placeholder="Contoh: Hotel Mulia" required autofocus>
    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="col-md-4 mb-3">
    <label class="form-label">Kota <span class="text-danger">*</span></label>
    <input type="text" name="city" value="{{ old('city', $row->city ?? '') }}" class="form-control @error('city') is-invalid @enderror" placeholder="Contoh: Jakarta" required>
    @error('city')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="col-md-12 mb-3">
    <label class="form-label">Alamat <span class="text-danger">*</span></label>
    <textarea name="address" rows="3" class="form-control @error('address') is-invalid @enderror" placeholder="Alamat lengkap hotel" required>{{ old('address', $row->address ?? '') }}</textarea>
    @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="col-md-6 mb-3">
    <label class="form-label">No. Telepon / WhatsApp</label>
    <input type="text" name="phone" value="{{ old('phone', $row->phone ?? '') }}" class="form-control @error('phone') is-invalid @enderror" placeholder="021555001">
    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="col-md-6 mb-3">
    <label class="form-label">Bintang (1-5) <span class="text-danger">*</span></label>
    <input type="number" name="star_rating" value="{{ old('star_rating', $row->star_rating ?? '3') }}" class="form-control @error('star_rating') is-invalid @enderror" placeholder="3" min="1" max="5" required>
    @error('star_rating')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="col-md-12 mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror" placeholder="Deskripsi singkat hotel">{{ old('description', $row->description ?? '') }}</textarea>
    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="col-12 mb-3">
    <label class="form-label">Gambar Hotel</label>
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
