
@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <h3 class="fw-bold mb-4">Tambah Jadwal Kunjungan</h3>

    <div class="card border-0 shadow-sm">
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
