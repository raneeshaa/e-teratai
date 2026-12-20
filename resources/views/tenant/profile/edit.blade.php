@extends('layouts.tenant')

@section('title', 'Edit Profil')



@section('content')
<div class="profile-container">

    <div style="margin-bottom:24px;">
        <h2 style="font-size:22px; font-weight:700; margin-bottom:5px;">
            Edit Profil
        </h2>
        <p style="color:#84918c; margin:0;">
            Perbarui informasi akun Anda.
        </p>
    </div>

    @if ($errors->any())
        <div style="background:#f8d7da; color:#842029; padding:14px 18px; border-radius:8px; margin-bottom:20px;">
            <strong>Periksa kembali input Anda:</strong>
            <ul style="margin:8px 0 0;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('success'))
        <div style="background:#d1e7dd; color:#0f5132; padding:12px 16px; border-radius:8px; margin-bottom:20px;">
            {{ session('success') }}
        </div>
    @endif

    <div class="profile-card">
        <h3>Informasi Pribadi</h3>

        <form action="{{ route('tenant.profile.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom:18px;">
                <label class="profile-label">Nama Lengkap</label>
                <input type="text" name="name"
                    class="profile-input"
                    value="{{ old('name', $user->name) }}" required>
            </div>

            <div style="margin-bottom:18px;">
                <label class="profile-label">Email</label>
                <input type="email" name="email"
                    class="profile-input"
                    value="{{ old('email', $user->email) }}" required>
            </div>

            <div style="margin-bottom:18px;">
                <label class="profile-label">Nomor Telepon</label>
                <input type="text" name="phone"
                    class="profile-input"
                    value="{{ old('phone', $user->phone) }}">
            </div>

            <div style="margin-bottom:22px;">
                <label class="profile-label">Alamat</label>
                <textarea name="address" class="profile-input" rows="3">{{ old('address', $user->address) }}</textarea>
            </div>

            <button type="submit" class="profile-button">
                Simpan Perubahan
            </button>

            <a href="{{ route('tenant.profile.index') }}" class="profile-secondary">
                Batal
            </a>
        </form>
    </div>

    <div class="profile-card" id="ubah-password">
        <h3>Ubah Password</h3>

        <p style="color:#84918c; font-size:13px; margin-bottom:20px;">
            Masukkan password lama dan password baru Anda.
        </p>

        <form action="{{ route('tenant.profile.password') }}" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom:18px;">
                <label class="profile-label">Password Saat Ini</label>
                <input type="password" name="current_password"
                    class="profile-input" required autocomplete="current-password">
            </div>

            <div style="margin-bottom:18px;">
                <label class="profile-label">Password Baru</label>
                <input type="password" name="password"
                    class="profile-input" minlength="8" required autocomplete="new-password">
            </div>

            <div style="margin-bottom:22px;">
                <label class="profile-label">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation"
                    class="profile-input" minlength="8" required autocomplete="new-password">
            </div>

            <button type="submit" class="profile-button">
                Perbarui Password
            </button>
        </form>
    </div>

</div>
@endsection
