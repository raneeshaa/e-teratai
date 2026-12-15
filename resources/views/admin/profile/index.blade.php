<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Admin | E-Teratai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Profil Administrator</h4>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-light btn-sm">Kembali</a>
        </div>

        <div class="card-body p-4">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <h5 class="mb-3">Informasi Akun</h5>

            <table class="table table-bordered">
                <tr>
                    <th width="30%">Nama</th>
                    <td>{{ $user->name }}</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>{{ $user->email }}</td>
                </tr>
                <tr>
                    <th>Nomor Telepon</th>
                    <td>{{ $user->phone ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Role</th>
                    <td><span class="badge bg-success">{{ ucfirst($user->role) }}</span></td>
                </tr>
            </table>

            <div class="d-flex gap-2 mt-4">
                <a href="{{ route('admin.profile.edit') }}" class="btn btn-success">
                    Edit Profil
                </a>

                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                    Dashboard
                </a>
            </div>

        </div>
    </div>
</div>

</body>
</html>