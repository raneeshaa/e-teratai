@extends('layouts.guest')

@section('title', 'Login')

@section('content')
<div class="login-container">

    <div class="brand">
        <div class="brand-icon">
            <i class="fas fa-landmark"></i>
        </div>
        <span>E-TERATAI</span>
    </div>

    <p class="subtitle">
        Silakan login untuk mengakses sistem
    </p>

    @if ($errors->any())
        <div class="et-alert et-alert-danger" role="alert">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login.process') }}" method="POST">
        @csrf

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
            <label for="password">Password</label>

            <input
                type="password"
                id="password"
                name="password"
                placeholder="Masukkan password"
                autocomplete="current-password"
                required
            >
        </div>

        <button type="submit" class="btn-login">
            Login
        </button>
    </form>

    <div class="footer">
        Belum memiliki akun?
        <a href="{{ route('register') }}">Daftar sekarang</a>

        <p>&copy; {{ date('Y') }} E-Teratai. All Rights Reserved.</p>
    </div>

</div>
@endsection
