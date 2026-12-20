@extends('layouts.tenant')

@section('title', 'Profil Saya')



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
