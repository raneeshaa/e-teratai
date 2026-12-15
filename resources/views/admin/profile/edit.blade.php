@extends('layouts.admin')

@section('title', 'Edit Profil Admin')

@section('breadcrumb')
    <span>Profil Admin</span>
    <span>/</span>
    <span>Edit Profil</span>
@endsection

@section('content')
<style>
    .edit-profile-page {
        display: flex;
        flex-direction: column;
        gap: 22px;
    }

    .page-heading h1 {
        margin: 0 0 6px;
        color: #174e3f;
        font-size: 25px;
    }

    .page-heading p {
        margin: 0;
        color: #777;
        font-size: 14px;
    }

    .profile-form-card {
        padding: 25px;
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,.04);
    }

    .form-card-heading {
        margin-bottom: 22px;
        padding-bottom: 15px;
        border-bottom: 1px solid #eee;
    }

    .form-card-heading h2 {
        margin: 0 0 6px;
        color: #174e3f;
        font-size: 18px;
    }

    .form-card-heading p {
        margin: 0;
        color: #888;
        font-size: 12px;
    }

    .photo-section {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 25px;
        padding: 18px;
        background: #f8faf9;
        border-radius: 10px;
    }

    .photo-preview {
        width: 95px;
        height: 95px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #e1ebe4;
    }

    .photo-placeholder {
        width: 95px;
        height: 95px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #174e3f;
        color: white;
        font-size: 35px;
        font-weight: 700;
    }

    .photo-info {
        flex: 1;
    }

    .photo-info label {
        display: block;
        margin-bottom: 8px;
        color: #174e3f;
        font-size: 14px;
        font-weight: 700;
    }

    .photo-info p {
        margin: 0 0 10px;
        color: #888;
        font-size: 12px;
    }

    .photo-info input {
        max-width: 100%;
        font-size: 12px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        color: #444;
        font-size: 13px;
        font-weight: 600;
    }

    .form-control {
        display: block;
        width: 100%;
        padding: 11px 13px;
        border: 1px solid #ddd;
        border-radius: 7px;
        background: white;
        color: #263238;
        font-size: 13px;
        outline: none;
    }

    .form-control:focus {
        border-color: #174e3f;
        box-shadow: 0 0 0 2px rgba(23,78,63,.08);
    }

    .form-help {
        display: block;
        margin-top: 6px;
        color: #999;
        font-size: 11px;
    }

    .form-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 10px;
    }

    .form-button {
        display: inline-block;
        padding: 11px 18px;
        border: none;
        border-radius: 7px;
        cursor: pointer;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
    }

    .save-button {
        background: #174e3f;
        color: white;
    }

    .cancel-button {
        background: #f0f2ef;
        color: #174e3f;
    }

    .password-button {
        background: #174e3f;
        color: white;
    }

    .alert {
        padding: 13px 16px;
        border-radius: 8px;
        font-size: 13px;
    }

    .alert-success {
        background: #d4edda;
        color: #155724;
    }

    .alert-error {
        background: #f8d7da;
        color: #721c24;
    }

    .field-error {
        margin-top: 5px;
        color: #dc3545;
        font-size: 11px;
    }

    .password-section {
        padding-top: 5px;
    }

    @media(max-width: 650px) {
        .profile-form-card {
            padding: 18px;
        }

        .form-grid {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .photo-section {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>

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