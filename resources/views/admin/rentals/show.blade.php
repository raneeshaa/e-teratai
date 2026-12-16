
@extends('layouts.admin')

@section('title', 'Detail Pengajuan Sewa')

@section('breadcrumb')
    <span>Manajemen Pengajuan</span>
    <span>/</span>
    <a href="{{ route('admin.rentals.index') }}">Data Pengajuan Sewa</a>
    <span>/</span>
    <span>Detail Pengajuan</span>
@endsection

@section('content')

@php
    $statusLabels = [
        'draft' => 'Draft',
        'menunggu_verifikasi' => 'Menunggu Verifikasi',
        'perlu_perbaikan' => 'Perlu Perbaikan',
        'disetujui' => 'Disetujui',
        'ditolak' => 'Ditolak',
    ];

    $documentLabels = [
        'ktp' => 'Kartu Tanda Penduduk (KTP)',
        'npwp' => 'NPWP',
        'proposal' => 'Proposal Usaha',
        'nib' => 'Nomor Induk Berusaha (NIB)',
    ];

    $isPending = $rental->status === 'menunggu_verifikasi';
@endphp

<div class="container-fluid px-0">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Detail Pengajuan Sewa</h1>
            <p class="text-muted mb-0">
                Periksa informasi dan dokumen pengajuan penyewaan lahan.
            </p>
        </div>

        <a href="{{ route('admin.rentals.index') }}"
           class="btn btn-outline-secondary">
            Kembali ke Daftar
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Pengajuan gagal diproses.</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- INFORMASI UTAMA --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                <div>
                    <div class="text-muted small mb-1">Nomor Registrasi</div>
                    <h4 class="fw-bold mb-2">
                        {{ $rental->registration_number }}
                    </h4>

                    <div class="text-muted small">
                        Diajukan pada:
                        {{ $rental->submitted_at?->format('d F Y, H:i') ?? '-' }}
                    </div>
                </div>

                <span class="badge rounded-pill
                    @if($rental->status === 'disetujui') bg-success
                    @elseif($rental->status === 'ditolak') bg-danger
                    @elseif($rental->status === 'perlu_perbaikan') bg-warning text-dark
                    @else bg-secondary
                    @endif
                ">
                    {{ $statusLabels[$rental->status] ?? $rental->status }}
                </span>
            </div>
        </div>
    </div>

    <div class="row g-4">

        {{-- DATA PEMOHON --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">Informasi Pemohon</h5>
                </div>

                <div class="card-body p-4">
                    <table class="table table-borderless align-middle mb-0">
                        <tr>
                            <th width="42%">Nama Penanggung Jawab</th>
                            <td>{{ $rental->responsible_name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>NIK</th>
                            <td>{{ $rental->nik ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Nama Usaha</th>
                            <td>{{ $rental->business_name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Kategori Usaha</th>
                            <td>{{ $rental->business_category ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Nomor Telepon</th>
                            <td>{{ $rental->phone ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>{{ $rental->email ?? $rental->user?->email ?? '-' }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        {{-- DATA PENYEWAAN --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">Informasi Penyewaan</h5>
                </div>

                <div class="card-body p-4">
                    <table class="table table-borderless align-middle mb-0">
                        <tr>
                            <th width="42%">Area / Lahan</th>
                            <td>{{ $rental->land?->name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Mulai</th>
                            <td>{{ $rental->start_date?->format('d F Y') ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Durasi Bulan</th>
                            <td>{{ $rental->duration_months ?? 0 }} bulan</td>
                        </tr>
                        <tr>
                            <th>Durasi Hari</th>
                            <td>{{ $rental->duration_days ?? 0 }} hari</td>
                        </tr>
                        <tr>
                            <th>Estimasi Biaya</th>
                            <td class="fw-bold text-success">
                                Rp{{ number_format((float) $rental->estimated_total, 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr>
                            <th>Deskripsi Rencana</th>
                            <td>{{ $rental->plan_description ?? '-' }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        {{-- DOKUMEN --}}
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">Dokumen Persyaratan</h5>
                </div>

                <div class="card-body p-4">
                    @if($rental->documents->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead>
                                    <tr>
                                        <th>Jenis Dokumen</th>
                                        <th>Nama File</th>
                                        <th>Ukuran</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach($rental->documents as $document)
                                        <tr>
                                            <td>
                                                {{ $documentLabels[$document->type] ?? ucfirst($document->type) }}
                                            </td>
                                            <td>{{ $document->original_name }}</td>
                                            <td>
                                                {{ number_format($document->size / 1024, 1) }} KB
                                            </td>
                                            <td>
                                                <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($document->path) }}"
                                                   target="_blank"
                                                   rel="noopener noreferrer"
                                                   class="btn btn-sm btn-outline-primary">
                                                    Lihat Dokumen
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-warning mb-0">
                            Belum ada dokumen persyaratan yang diunggah.
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- CATATAN ADMIN SEBELUMNYA --}}
        @if($rental->manager_note)
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-2">Catatan Admin</h5>
                        <p class="mb-0">{{ $rental->manager_note }}</p>
                    </div>
                </div>
            </div>
        @endif

        {{-- RIWAYAT STATUS --}}
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">Riwayat Status Pengajuan</h5>
                </div>

                <div class="card-body p-4">
                    @if($rental->statusHistories->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Status Sebelumnya</th>
                                        <th>Status Baru</th>
                                        <th>Petugas</th>
                                        <th>Catatan</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach($rental->statusHistories->sortBy('created_at') as $history)
                                        <tr>
                                            <td>
                                                {{ $history->created_at?->format('d/m/Y H:i') ?? '-' }}
                                            </td>
                                            <td>
                                                {{ $statusLabels[$history->old_status] ?? $history->old_status ?? '-' }}
                                            </td>
                                            <td>
                                                {{ $statusLabels[$history->new_status] ?? $history->new_status }}
                                            </td>
                                            <td>
                                                {{ $history->changedBy?->name ?? 'Sistem' }}
                                            </td>
                                            <td>{{ $history->note ?? '-' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted mb-0">
                            Belum ada riwayat perubahan status.
                        </p>
                    @endif
                </div>
            </div>
        </div>

        {{-- FORM VERIFIKASI --}}
        @if($isPending)
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h5 class="fw-bold mb-0">Keputusan Verifikasi</h5>
                    </div>

                    <div class="card-body p-4">
                        <form action="{{ route('admin.rentals.verify', $rental->id) }}"
                              method="POST">
                            @csrf
                            @method('PATCH')

                            <div class="mb-3">
                                <label for="status" class="form-label fw-semibold">
                                    Keputusan
                                </label>

                                <select name="status"
                                        id="status"
                                        class="form-select"
                                        required>
                                    <option value="">Pilih keputusan</option>
                                    <option value="disetujui"
                                        @selected(old('status') === 'disetujui')>
                                        Setujui Pengajuan
                                    </option>
                                    <option value="perlu_perbaikan"
                                        @selected(old('status') === 'perlu_perbaikan')>
                                        Minta Perbaikan
                                    </option>
                                    <option value="ditolak"
                                        @selected(old('status') === 'ditolak')>
                                        Tolak Pengajuan
                                    </option>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label for="manager_note" class="form-label fw-semibold">
                                    Catatan Admin
                                </label>

                                <textarea name="manager_note"
                                          id="manager_note"
                                          rows="4"
                                          maxlength="2000"
                                          class="form-control"
                                          placeholder="Tuliskan alasan penolakan atau bagian yang perlu diperbaiki...">{{ old('manager_note') }}</textarea>

                                <small class="text-muted">
                                    Wajib diisi jika memilih minta perbaikan atau menolak pengajuan.
                                </small>
                            </div>

                            <div class="d-flex justify-content-end gap-2 flex-wrap">
                                <a href="{{ route('admin.rentals.index') }}"
                                   class="btn btn-outline-secondary">
                                    Batal
                                </a>

                                <button type="submit"
                                        class="btn btn-success"
                                        onclick="return confirm('Apakah keputusan verifikasi sudah benar?')">
                                    Simpan Keputusan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @else
            <div class="col-12">
                <div class="alert alert-info">
                    Pengajuan ini sudah diproses. Keputusan verifikasi tidak dapat diubah melalui halaman ini.
                </div>
            </div>
        @endif

    </div>
</div>

@endsection
