<div class="row">
<div class="col-md-6 mb-3">
    <label class="form-label">Nama <span class="text-danger">*</span></label>
    <input type="text" name="name" value="{{ old('name', $row->name ?? '') }}" class="form-control @error('name') is-invalid @enderror" placeholder="Nama lengkap" required autofocus>
    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="col-md-6 mb-3">
    <label class="form-label">Email <span class="text-danger">*</span></label>
    <input type="email" name="email" value="{{ old('email', $row->email ?? '') }}" class="form-control @error('email') is-invalid @enderror" placeholder="nama@email.com" required>
    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="col-md-6 mb-3">
    <label class="form-label">No. WhatsApp <span class="text-danger">*</span></label>
    <input type="text" name="phone" value="{{ old('phone', $row->phone ?? '') }}" class="form-control @error('phone') is-invalid @enderror" placeholder="08123456789" required>
    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="col-md-6 mb-3">
    <label class="form-label">Role <span class="text-danger">*</span></label>
    <select name="role" class="form-select @error('role') is-invalid @enderror" required>
        <option value="customer" @selected(old('role', $row->role ?? 'customer') == 'customer')>Customer</option><option value="admin" @selected(old('role', $row->role ?? 'customer') == 'admin')>Admin</option>
    </select>
    @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="col-md-6 mb-3">
    <label class="form-label">Password <span class="text-danger">@if(!isset($row))*@endif</span><small class="text-muted">{{ isset($row) ? '(kosongkan jika tidak diubah)' : '' }}</small></label>
    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Minimal 6 karakter" minlength="6" {{ isset($row) ? '' : 'required' }}>
    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="col-12 mb-3">
    <label class="form-label">Foto Profil</label>
    <div class="d-flex align-items-center gap-3">
        <img id="img-preview" src="{{ img_src($row->img_url ?? null) }}" class="img-preview round" alt="Preview">
        <div class="flex-grow-1">
            <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/png,image/jpeg,image/webp" data-preview="#img-preview" data-max-mb="2">
            <div class="form-text">JPG / PNG / WEBP, maksimal 2 MB.</div>
            <div class="file-error"></div>
            @error('image')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>
    </div>
</div>
</div>
