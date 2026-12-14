<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tenant Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">Tenant Panel</a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-light btn-sm" type="submit">
                Logout
            </button>
        </form>
    </div>
</nav>

<div class="container py-5">

    <h2 class="fw-bold">Tenant Dashboard</h2>
    <p class="text-muted">
        Selamat datang, {{ auth()->user()->name ?? 'Tenant' }}!
    </p>

    <div class="row g-4 mt-3">

        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5>Total Data</h5>
                    <h2 class="text-primary">0</h2>
                    <p class="text-muted mb-0">Data yang Anda miliki</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5>Status Akun</h5>
                    <h2 class="text-success">Aktif</h2>
                    <p class="text-muted mb-0">Status akun tenant</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5>Aktivitas</h5>
                    <h2 class="text-info">0</h2>
                    <p class="text-muted mb-0">Aktivitas terbaru</p>
                </div>
            </div>
        </div>

    </div>

    <div class="card border-0 shadow-sm mt-4">
        <div class="card-body">
            <h5>Informasi Tenant</h5>
            <p>Ini merupakan halaman dashboard untuk pengguna tenant.</p>
        </div>
    </div>

</div>

</body>
</html>
