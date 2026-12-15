@extends('layouts.admin')

@section('title', 'Profil Admin')

@section('breadcrumb')
    <span>Profil Admin</span>
@endsection

@section('content')
<style>
    .profile-page {
        display: flex;
        flex-direction: column;
        gap: 22px;
    }

    .profile-heading h1 {
        margin: 0 0 6px;
        color: #174e3f;
        font-size: 25px;
    }

    .profile-heading p {
        margin: 0;
        color: #777;
        font-size: 14px;
    }

    .profile-card {
        background: #fff;
        border-radius: 12px;
        padding: 28px;
        box-shadow: 0 2px 10px rgba(0,0,0,.04);
    }

    .profile-header {
        display: flex;
        align-items: center;
        gap: 22px;
        padding-bottom: 25px;
        border-bottom: 1px solid #eee;
    }

    .profile-avatar {
        width: 105px;
        height: 105px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #e8eee9;
    }

    .avatar-placeholder {
        width: 105px;
        height: 105px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #174e3f;
        color: #fff;
        font-size: 38px;
        font-weight: 700;
    }

    .profile-name {
        margin: 0 0 7px;
        color: #174e3f;
        font-size: 21px;
        font-weight: 700;
    }

    .profile-email {
        margin: 0 0 10px;
        color: #777;
        font-size: 13px;
    }

    .role-badge {
        display: inline-block;
        padding: 6px 13px;
        border-radius: 20px;
        background: #e7f2eb;
        color: #174e3f;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .section-title {
        margin: 25px 0 15px;
        color: #174e3f;
        font-size: 17px;
        font-weight: 700;
    }

    .profile-details {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 15px;
    }

    .detail-item {
        padding: 16px;
        background: #f8faf9;
        border-radius: 8px;
    }

    .detail-label {
        display: block;
        margin-bottom: 7px;
        color: #888;
        font-size: 12px;
    }

    .detail-value {
        color: #263238;
        font-size: 14px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .profile-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 25px;
    }

    .profile-button {
        display: inline-block;
        padding: 11px 18px;
        border-radius: 7px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
    }

    .primary-button {
        background: #174e3f;
        color: white;
    }

    .secondary-button {
        background: #f0f2ef;
        color: #174e3f;
    }

    .profile-alert {
        padding: 13px 16px;
        border-radius: 8px;
        background: #d4edda;
        color: #155724;
        font-size: 13px;
    }

    @media(max-width: 650px) {
        .profile-card {
            padding: 18px;
        }

        .profile-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .profile-details {
            grid-template-columns: 1fr;
        }
    }
</style>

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