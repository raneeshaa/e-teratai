@extends('layouts.admin')

@section('title', 'Profil Admin')

@section('breadcrumb')
    <span>Profil Admin</span>
@endsection

@section('content')
<div class="profile-page">

    <div class="profile-heading">
        <h1>Profil Administrator</h1>
        <p>Informasi akun dan identitas administrator E-Teratai.</p>
    </div>

    @if(session('success'))
        <div class="profile-alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="profile-card">

        <div class="profile-header">

            @if($user->profile_photo)
                <img
                    src="{{ asset('storage/' . $user->profile_photo) }}"
                    alt="Foto Profil Admin"
                    class="profile-avatar"
                >
            @else
                <div class="avatar-placeholder">
                    {{ strtoupper(substr($user->name ?? 'A', 0, 1)) }}
                </div>
            @endif

            <div>
                <h2 class="profile-name">
                    {{ $user->name }}
                </h2>

                <p class="profile-email">
                    {{ $user->email }}
                </p>

                <span class="role-badge">
                    {{ ucfirst($user->role) }}
                </span>
            </div>

        </div>

        <h3 class="section-title">Informasi Akun</h3>

        <div class="profile-details">

            <div class="detail-item">
                <span class="detail-label">Nama Lengkap</span>
                <span class="detail-value">
                    {{ $user->name }}
                </span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Alamat Email</span>
                <span class="detail-value">
                    {{ $user->email }}
                </span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Nomor Telepon</span>
                <span class="detail-value">
                    {{ $user->phone ?: '-' }}
                </span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Role Administrator</span>
                <span class="detail-value">
                    {{ ucfirst($user->role) }}
                </span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Tanggal Bergabung</span>
                <span class="detail-value">
                    {{ $user->created_at?->format('d F Y') ?? '-' }}
                </span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Terakhir Diperbarui</span>
                <span class="detail-value">
                    {{ $user->updated_at?->format('d F Y') ?? '-' }}
                </span>
            </div>

        </div>

        <div class="profile-actions">

            <a href="{{ route('admin.profile.edit') }}"
               class="profile-button primary-button">
                Edit Profil
            </a>

            <a href="{{ route('admin.profile.edit') }}#ubah-password"
               class="profile-button secondary-button">
                Ubah Kata Sandi
            </a>

        </div>

    </div>

</div>
@endsection