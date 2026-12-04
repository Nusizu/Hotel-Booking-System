<div class="row">
<div class="col-md-8 mb-3">
    <label class="form-label">Nama Tipe <span class="text-danger">*</span></label>
    <input type="text" name="name" value="{{ old('name', $row->name ?? '') }}" class="form-control @error('name') is-invalid @enderror" placeholder="Contoh: Deluxe" required autofocus>
    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="col-md-4 mb-3">
    <label class="form-label">Kapasitas Tamu <span class="text-danger">*</span></label>
    <input type="number" name="capacity" value="{{ old('capacity', $row->capacity ?? '2') }}" class="form-control @error('capacity') is-invalid @enderror" placeholder="2" min="1" required>
    @error('capacity')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="col-md-12 mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror" placeholder="Deskripsi tipe kamar">{{ old('description', $row->description ?? '') }}</textarea>
    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
</div>
