@extends('layouts.tenant')

@section('title', 'Profil Saya')

@push('styles')
<style>
    .profile-container {
        max-width: 1100px;
        margin: 0 auto;
    }

    .profile-card {
        background: #fff;
        border: 1px solid #e8ece9;
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 20px;
    }

    .profile-label {
        color: #84918c;
        font-size: 12px;
        margin-bottom: 6px;
    }

    .profile-value {
        color: #263832;
        font-weight: 600;
        font-size: 14px;
    }

    .profile-action {
        display: inline-block;
        padding: 10px 18px;
        border-radius: 7px;
        background: #176b56;
        color: #fff;
        text-decoration: none;
        font-size: 13px;
    }

    .profile-action:hover {
        background: #124c3e;
        color: #fff;
    }

    .profile-secondary {
        display: inline-block;
        padding: 10px 18px;
        border: 1px solid #176b56;
        border-radius: 7px;
        color: #176b56;
        text-decoration: none;
        font-size: 13px;
    }

    .profile-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 24px;
    }

    @media (max-width: 600px) {
        .profile-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
<div class="profile-container">

    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
        <div>
            <h2 style="font-size:22px; font-weight:700; margin-bottom:5px;">Profil Saya</h2>
            <p style="color:#84918c; margin:0;">Informasi akun tenant E-Teratai.</p>
        </div>

        <a href="{{ route('tenant.profile.edit') }}" class="profile-action">
            Edit Profil
        </a>
    </div>

    @if (session('success'))
        <div style="background:#d1e7dd; color:#0f5132; padding:12px 16px; border-radius:8px; margin-bottom:20px;">
            {{ session('success') }}
        </div>
    @endif

    <div class="profile-card">
        <h3 style="font-size:16px; font-weight:700; margin-bottom:24px;">
            Informasi Pribadi
        </h3>

        <div class="profile-grid">
            <div>
                <div class="profile-label">Nama Lengkap</div>
                <div class="profile-value">{{ $user->name }}</div>
            </div>

            <div>
                <div class="profile-label">Email</div>
                <div class="profile-value">{{ $user->email }}</div>
            </div>

            <div>
                <div class="profile-label">Nomor Telepon</div>
                <div class="profile-value">{{ $user->phone ?: 'Belum diisi' }}</div>
            </div>

            <div>
                <div class="profile-label">Role Akun</div>
                <div class="profile-value">{{ ucfirst($user->role) }}</div>
            </div>

            <div style="grid-column:1/-1;">
                <div class="profile-label">Alamat</div>
                <div class="profile-value">{{ $user->address ?: 'Belum diisi' }}</div>
            </div>
        </div>
    </div>

    <div class="profile-card">
        <h3 style="font-size:16px; font-weight:700; margin-bottom:8px;">
            Keamanan Akun
        </h3>

        <p style="color:#84918c; font-size:13px;">
            Perbarui password untuk menjaga keamanan akun Anda.
        </p>

        <a href="{{ route('tenant.profile.edit') }}#ubah-password"
           class="profile-secondary">
            Ubah Password
        </a>
    </div>

</div>
@endsection
