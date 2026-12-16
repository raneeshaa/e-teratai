@extends('layouts.tenant')

@section('content')
<div class="container-fluid py-4">

    <div class="mb-4">
        <h3 class="fw-bold mb-1">Unggah Dokumen Persyaratan</h3>
        <p class="text-muted mb-0">
            Lengkapi dokumen persyaratan untuk melanjutkan pengajuan penyewaan.
        </p>
    </div>

    {{-- Progress --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-center">
                    <div class="rounded-circle bg-success text-white mx-auto mb-2 d-flex align-items-center justify-content-center"
                         style="width:38px;height:38px;">1</div>
                    <small>Data Pemohon</small>
                </div>

                <div class="flex-grow-1 border-top mx-3"></div>

                <div class="text-center">
                    <div class="rounded-circle bg-success text-white mx-auto mb-2 d-flex align-items-center justify-content-center"
                         style="width:38px;height:38px;">2</div>
                    <small class="fw-bold text-success">Dokumen</small>
                </div>

                <div class="flex-grow-1 border-top mx-3"></div>

                <div class="text-center">
                    <div class="rounded-circle bg-light text-secondary mx-auto mb-2 d-flex align-items-center justify-content-center"
                         style="width:38px;height:38px;">3</div>
                    <small class="text-muted">Tinjau</small>
                </div>

                <div class="flex-grow-1 border-top mx-3"></div>

                <div class="text-center">
                    <div class="rounded-circle bg-light text-secondary mx-auto mb-2 d-flex align-items-center justify-content-center"
                         style="width:38px;height:38px;">4</div>
                    <small class="text-muted">Selesai</small>
                </div>
            </div>
        </div>
    </div>

    {{-- Informasi pengajuan --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="text-muted small mb-1">Nomor Registrasi</div>
            <h5 class="fw-bold mb-2">{{ $rental->registration_number }}</h5>
            <div class="text-muted">
                {{ $rental->land->name }} ·
                {{ $rental->duration_days }} hari
            </div>
        </div>
    </div>

    {{-- Pesan --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali dokumen:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-1">Dokumen Persyaratan</h5>
            <small class="text-muted">
                Format PDF, JPG, JPEG, atau PNG. Maksimal 5 MB per dokumen.
            </small>
        </div>

        <div class="card-body">
            <form action="{{ route('tenant.rentals.documents.store', $rental->id) }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf

                @php
                    $documentTypes = [
                        'ktp' => 'Kartu Tanda Penduduk (KTP)',
                        'npwp' => 'Nomor Pokok Wajib Pajak (NPWP)',
                        'proposal' => 'Proposal Penggunaan Lahan',
                        'nib' => 'Nomor Induk Berusaha (NIB)',
                    ];
                @endphp

                <div class="row g-4">
                    @foreach($documentTypes as $type => $label)
                        @php
                            $document = $rental->documents->firstWhere('type', $type);
                        @endphp

                        <div class="col-md-6">
                            <div class="border rounded-3 p-3 h-100">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <h6 class="fw-bold mb-1">{{ $label }}</h6>
                                        <small class="text-muted">
                                            {{ strtoupper($type) }}
                                        </small>
                                    </div>

                                    @if($document)
                                        <span class="badge bg-success">
                                            Sudah diunggah
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            Belum diunggah
                                        </span>
                                    @endif
                                </div>

                                @if($document)
                                    <div class="alert alert-light border small mb-3">
                                        <div class="fw-semibold text-break">
                                            {{ $document->original_name }}
                                        </div>
                                        <div class="text-muted">
                                            {{ number_format($document->size / 1024, 0) }} KB
                                        </div>
                                    </div>
                                @else
                                    <div class="alert alert-light border small mb-3">
                                        Belum ada file yang dipilih.
                                    </div>
                                @endif

                                <label class="form-label small fw-semibold">
                                    {{ $document ? 'Ganti dokumen' : 'Pilih dokumen' }}
                                </label>

                                <input type="file"
                                       class="form-control"
                                       name="documents[{{ $type }}]"
                                       accept=".pdf,.jpg,.jpeg,.png">

                                <small class="text-muted d-block mt-2">
                                    PDF, JPG, JPEG, PNG · Maks. 5 MB
                                </small>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="d-flex justify-content-between align-items-center mt-4">
                    <a href="{{ route('tenant.rentals.index') }}"
                       class="btn btn-outline-secondary">
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-success px-4">
                        Simpan Dokumen
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="d-flex justify-content-end mt-4">
        <a href="{{ route('tenant.rentals.review', $rental->id) }}"
           class="btn btn-success px-4">
            Lanjut ke Tinjauan
            <i class="bi bi-arrow-right ms-2"></i>
        </a>
    </div>

</div>
@endsection
