@extends(auth()->user()->isAdmin() ? 'layouts.admin' : 'layouts.customer')
@section('title', 'Profile')
@section('content')
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card"><div class="card-body text-center">
            <img id="profile-preview" src="{{ img_src($user->img_url) }}" alt="" style="width:110px;height:110px;border-radius:50%;object-fit:cover;box-shadow:0 2px 8px rgba(0,0,0,.15)" class="mb-3">
            <h5 class="fw-semibold mb-1">{{ $user->name }}</h5>
            <span class="badge {{ $user->isAdmin() ? 'bg-primary' : 'bg-info text-dark' }}">{{ $user->isAdmin() ? 'Administrator' : 'Customer' }}</span>
            <hr>
            <div class="text-start small">
                <div class="mb-2"><i class="bi bi-envelope me-2 text-muted"></i>{{ $user->email }}</div>
                <div class="mb-2"><i class="bi bi-whatsapp me-2 text-muted"></i>{{ $user->phone }}</div>
                <div><i class="bi bi-calendar3 me-2 text-muted"></i>Bergabung {{ fdate($user->created_at) }}</div>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="mt-4">@csrf
                <button class="btn btn-outline-danger w-100"><i class="bi bi-box-arrow-right"></i> Logout</button>
            </form>
        </div></div>
    </div>
    <div class="col-lg-8">
        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="card needs-validation js-once">
            @csrf @method('PUT')
            <div class="card-header bg-white fw-semibold">Edit Profile</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama <span class="text-danger">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control @error('name') is-invalid @enderror" placeholder="Nama lengkap" required autofocus>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control @error('email') is-invalid @enderror" placeholder="nama@email.com" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">No. WhatsApp <span class="text-danger">*</span></label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control @error('phone') is-invalid @enderror" placeholder="08123456789" required>
                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Foto Profil</label>
                        <input type="file" name="image" id="profile-file" class="form-control @error('image') is-invalid @enderror" accept="image/png,image/jpeg,image/webp" data-preview="#profile-preview" data-max-mb="2">
                        <div class="form-text">JPG / PNG / WEBP, maks. 2 MB.</div>
                        <div class="file-error" style="color:#dc3545;font-size:.8rem;display:none"></div>
                        @error('image')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                </div>
                <hr>
                <p class="text-muted small mb-2">Ganti password (kosongkan jika tidak ingin mengubah).</p>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Password Baru</label>
                        <input type="password" name="password" minlength="6" class="form-control @error('password') is-invalid @enderror" placeholder="Minimal 6 karakter">
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password">
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white text-end">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
@if (! auth()->user()->isAdmin())
<script>
    // Preview & validasi foto (layout customer tidak memuat admin.js)
    document.getElementById('profile-file').addEventListener('change', function () {
        var f = this.files[0], err = this.parentNode.querySelector('.file-error');
        err.style.display = 'none';
        if (!f) { return; }
        if (!/^image\/(jpeg|png|webp)$/.test(f.type) || f.size > 2 * 1024 * 1024) {
            this.value = ''; err.textContent = 'Gunakan gambar JPG/PNG/WEBP maksimal 2 MB.'; err.style.display = 'block'; return;
        }
        document.getElementById('profile-preview').src = URL.createObjectURL(f);
    });
</script>
@endif
@endpush
