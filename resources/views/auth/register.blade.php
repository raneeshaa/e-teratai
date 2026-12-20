@extends('layouts.guest')

@section('title', 'Daftar Akun')

@section('content')
<div class="login-container register-container">

    <div class="brand">
        <div class="brand-icon">
            <i class="fas fa-landmark"></i>
        </div>
        <span>E-TERATAI</span>
    </div>

    <p class="subtitle">
        Buat akun baru untuk menggunakan layanan E-Teratai
    </p>

    @if($errors->any())
        <div class="et-alert et-alert-danger" role="alert">
            <strong>Registrasi gagal.</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('register.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="name">Nama Lengkap</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                placeholder="Masukkan nama lengkap"
                autocomplete="name"
                required
            >
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="Masukkan email"
                autocomplete="email"
                required
            >
        </div>

        <div class="form-group">
            <label for="phone">Nomor Telepon</label>
            <input
                type="tel"
                id="phone"
                name="phone"
                value="{{ old('phone') }}"
                placeholder="Masukkan nomor telepon"
                autocomplete="tel"
            >
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Minimal 8 karakter"
                autocomplete="new-password"
                required
            >
        </div>

        <div class="form-group">
            <label for="password_confirmation">Konfirmasi Password</label>
            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                placeholder="Ulangi password"
                autocomplete="new-password"
                required
            >
        </div>

        <button type="submit" class="btn-login">
            Daftar Sekarang
        </button>
    </form>

    <div class="footer">
        Sudah memiliki akun?
        <a href="{{ route('login') }}">Login sekarang</a>

        <p>&copy; {{ date('Y') }} E-Teratai. All Rights Reserved.</p>
    </div>

</div>
@endsection
