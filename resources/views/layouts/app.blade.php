<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShuttleGo - Reservasi Shuttle Antar-Kota</title>
    <!-- Memuat CSS Bootstrap agar tampilan cepat rapi tanpa menulis CSS manual -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('schedules.index') }}">ShuttleGo</a>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('schedules.index') }}" class="btn btn-sm btn-outline-light">Jadwal</a>

            <!-- Menu yang hanya tampil jika pengguna sudah login -->
            @auth
                <a href="{{ route('bookings.my') }}" class="btn btn-sm btn-outline-light">Tiket Saya</a>

                <!-- Tombol khusus jika yang login adalah admin -->
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-warning">Dashboard Admin</a>
                @endif

                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-danger">Keluar</button>
                </form>
            @else
                <!-- Menu jika pengguna belum login -->
                <a href="{{ route('login') }}" class="btn btn-sm btn-primary">Masuk</a>
                <a href="{{ route('register') }}" class="btn btn-sm btn-outline-light">Daftar</a>
            @endauth
        </div>
    </div>
</nav>

<div class="container pb-5">
    <!-- Tampilkan pesan sukses jika ada -->
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Tampilkan pesan error validasi jika ada -->
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Tempat konten spesifik tiap halaman akan dimasukkan -->
    @yield('content')
</div>
</body>
</html>