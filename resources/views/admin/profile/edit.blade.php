@extends('layouts.admin')

@section('title', 'Edit Profil Admin')

@section('breadcrumb')
    <span>Profil Admin</span>
    <span>/</span>
    <span>Edit Profil</span>
@endsection

@section('content')
<div class="edit-profile-page">

    <div class="page-heading">
        <h1>Edit Profil Administrator</h1>
        <p>Perbarui informasi akun dan keamanan administrator E-Teratai.</p>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            Terdapat kesalahan pada input. Periksa kembali formulir.
        </div>
    @endif

    {{-- FORM EDIT PROFIL --}}
    <div class="profile-form-card">

        <div class="form-card-heading">
            <h2>Informasi Profil</h2>
            <p>Kelola identitas dan foto profil administrator.</p>
        </div>

        <form
            action="{{ route('admin.profile.update') }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf
            @method('PUT')

            {{-- FOTO PROFIL --}}
            <div class="photo-section">

                @if($user->profile_photo)
                    <img
                        id="photoPreview"
                        src="{{ asset('storage/' . $user->profile_photo) }}"
                        alt="Foto Profil"
                        class="photo-preview"
                    >
                @else
                    <div id="photoPlaceholder" class="photo-placeholder">
                        {{ strtoupper(substr($user->name ?? 'A', 0, 1)) }}
                    </div>

                    <img
                        id="photoPreview"
                        src=""
                        alt="Preview Foto Profil"
                        class="photo-preview"
                        style="display:none;"
                    >
                @endif

                <div class="photo-info">
                    <label for="profile_photo">Foto Profil</label>

                    <p>Format JPG, JPEG atau PNG. Ukuran maksimal 2 MB.</p>

                    <input
                        type="file"
                        name="profile_photo"
                        id="profile_photo"
                        accept=".jpg,.jpeg,.png"
                    >

                    @error('profile_photo')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            {{-- DATA PROFIL --}}
            <div class="form-grid">

                <div class="form-group">
                    <label for="name">Nama Lengkap</label>

                    <input
                        type="text"
                        name="name"
                        id="name"
                        class="form-control"
                        value="{{ old('name', $user->name) }}"
                        placeholder="Masukkan nama lengkap"
                        required
                    >

                    @error('name')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Alamat Email</label>

                    <input
                        type="email"
                        name="email"
                        id="email"
                        class="form-control"
                        value="{{ old('email', $user->email) }}"
                        placeholder="Masukkan alamat email"
                        required
                    >

                    @error('email')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="phone">Nomor Telepon</label>

                    <input
                        type="text"
                        name="phone"
                        id="phone"
                        class="form-control"
                        value="{{ old('phone', $user->phone) }}"
                        placeholder="Masukkan nomor telepon"
                    >

                    @error('phone')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div class="form-actions">
                <button type="submit" class="form-button save-button">
                    Simpan Perubahan
                </button>

                <a
                    href="{{ route('admin.profile.index') }}"
                    class="form-button cancel-button"
                >
                    Batal
                </a>
            </div>

        </form>
    </div>

    {{-- FORM UBAH PASSWORD --}}
    <div class="profile-form-card" id="ubah-password">

        <div class="form-card-heading">
            <h2>Ubah Kata Sandi</h2>
            <p>Gunakan password yang kuat untuk menjaga keamanan akun.</p>
        </div>

        <form
            action="{{ route('admin.profile.password') }}"
            method="POST"
        >
            @csrf
            @method('PUT')

            <div class="password-section">

                <div class="form-group">
                    <label for="current_password">Kata Sandi Saat Ini</label>

                    <input
                        type="password"
                        name="current_password"
                        id="current_password"
                        class="form-control"
                        placeholder="Masukkan kata sandi saat ini"
                        autocomplete="current-password"
                        required
                    >

                    @error('current_password')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-grid">

                    <div class="form-group">
                        <label for="password">Kata Sandi Baru</label>

                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-control"
                            placeholder="Minimal 8 karakter"
                            autocomplete="new-password"
                            required
                        >

                        @error('password')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">
                            Konfirmasi Kata Sandi Baru
                        </label>

                        <input
                            type="password"
                            name="password_confirmation"
                            id="password_confirmation"
                            class="form-control"
                            placeholder="Ulangi kata sandi baru"
                            autocomplete="new-password"
                            required
                        >
                    </div>

                </div>

                <div class="form-actions">
                    <button type="submit" class="form-button password-button">
                        Ubah Kata Sandi
                    </button>
                </div>

            </div>

        </form>
    </div>

</div>

<script>
    const photoInput = document.getElementById('profile_photo');
    const photoPreview = document.getElementById('photoPreview');
    const photoPlaceholder = document.getElementById('photoPlaceholder');

    photoInput.addEventListener('change', function () {
        const file = this.files[0];

        if (!file) {
            return;
        }

        const allowedTypes = [
            'image/jpeg',
            'image/png'
        ];

        if (!allowedTypes.includes(file.type) || file.size > 2 * 1024 * 1024) {
            alert('Pilih gambar JPG atau PNG dengan ukuran maksimal 2 MB.');
            this.value = '';
            return;
        }

        const reader = new FileReader();

        reader.onload = function (event) {
            photoPreview.src = event.target.result;
            photoPreview.style.display = 'block';

            if (photoPlaceholder) {
                photoPlaceholder.style.display = 'none';
            }
        };

        reader.readAsDataURL(file);
    });
</script>
@endsection