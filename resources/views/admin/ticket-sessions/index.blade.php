
@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Manajemen Jadwal Kunjungan</h3>
            <p class="text-muted mb-0">Kelola jadwal dan kapasitas tiket kunjungan.</p>
        </div>
        <a href="{{ route('admin.ticket-sessions.create') }}"
           class="btn btn-success">
            + Tambah Jadwal
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Kuota</th>
                        <th>Terpesan</th>
                        <th>Tersedia</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sessions as $session)
                        <tr>
                            <td>{{ $session->visit_date->format('d-m-Y') }}</td>
                            <td>
                                {{ substr($session->start_time, 0, 5) }}
                                -
                                {{ substr($session->end_time, 0, 5) }}
                            </td>
                            <td>{{ $session->quota }}</td>
                            <td>{{ $session->booked_quota }}</td>
                            <td>{{ $session->availableQuota() }}</td>
                            <td>
                                <span class="badge {{ $session->is_active ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $session->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.ticket-sessions.edit', $session) }}"
                                       class="btn btn-sm btn-warning">Edit</a>

                                    <form method="POST"
                                          action="{{ route('admin.ticket-sessions.toggle', $session) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-sm btn-secondary">
                                            {{ $session->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>

                                    <form method="POST"
                                          action="{{ route('admin.ticket-sessions.destroy', $session) }}"
                                          onsubmit="return confirm('Hapus jadwal ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Belum ada jadwal kunjungan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $sessions->links() }}
        </div>
    </div>
</div>
@endsection
