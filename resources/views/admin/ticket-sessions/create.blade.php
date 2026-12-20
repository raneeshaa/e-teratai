@extends('layouts.admin')

@section('content')
<div class="container-fluid admin-session-page">
    <h3 class="fw-bold mb-4">Tambah Jadwal Kunjungan</h3>

    <div class="session-panel session-form-panel">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.ticket-sessions.store') }}">
                @csrf

                @include('admin.ticket-sessions.form')

                <button class="btn btn-success">Simpan Jadwal</button>
                <a href="{{ route('admin.ticket-sessions.index') }}"
                   class="btn btn-outline-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
