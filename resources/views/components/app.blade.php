<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Buku</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <!-- Navbar Hitam di Atas -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark py-3">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">Sistem Manajemen Buku</a>
            <div class="navbar-nav ms-auto gap-3">
                <a class="nav-link {{ request()->is('buku*') ? 'active fw-bold' : '' }}" href="{{ route('buku.index') }}">Buku</a>
                <a class="nav-link {{ request()->is('anggota*') ? 'active fw-bold' : '' }}" href="{{ route('anggota.index') }}">Anggota</a>
                <a class="nav-link {{ request()->is('peminjaman*') ? 'active fw-bold' : '' }}" href="{{ route('peminjaman.index') }}">Peminjaman</a>
            </div>
        </div>
    </nav>

    <!-- Banner Merah Besar di Tengah -->
    <div class="py-5 text-center text-white mb-4 shadow-sm" style="background-color: #b30000;">
        <h1 class="fw-bold display-5 mb-0">{{ $header ?? 'Manajemen Buku' }}</h1>
    </div>

    <!-- Konten Utama / Tabel -->
    <div class="container">
        {{ $slot }}
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>