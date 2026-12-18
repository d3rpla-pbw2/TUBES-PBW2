@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <span class="fw-bold">E-Tiket ShuttleGo</span>
        <span>Kode: <strong>{{ $booking->kode_booking }}</strong></span>
    </div>
    <div class="card-body">
        <p class="mb-1"><strong>Status Pesanan:</strong> <span class="badge bg-primary">{{ strtoupper($booking->status) }}</span></p>
        <p class="mb-1"><strong>Akun Pemesan:</strong> {{ $booking->user->name }} ({{ $booking->user->email }})</p>
        <p class="mb-3"><strong>Nama Penumpang:</strong> {{ $booking->seats->first()?->nama_penumpang ?? '-' }}</p>

        <hr>

        <p class="mb-1"><strong>Rute:</strong> {{ $booking->schedule->route->kota_asal }} → {{ $booking->schedule->route->kota_tujuan }}</p>
        <p class="mb-1"><strong>Titik Jemput:</strong> {{ $booking->schedule->route->titik_jemput }}</p>
        <p class="mb-1"><strong>Titik Turun:</strong> {{ $booking->schedule->route->titik_turun }}</p>
        <p class="mb-1"><strong>Tanggal & Jam:</strong> {{ $booking->schedule->tanggal_berangkat }} pukul {{ substr($booking->schedule->jam_berangkat, 0, 5) }} WIB</p>
        <p class="mb-1"><strong>Kode Armada:</strong> {{ $booking->schedule->kode_armada }}</p>
        <p class="mb-1"><strong>Nomor Kursi:</strong> {{ $booking->seats->pluck('nomor_kursi')->join(', ') }}</p>
        <p class="mb-3"><strong>Total Tarif:</strong> Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</p>

        <div class="d-flex gap-2">
            <button type="button" onclick="window.print()" class="btn btn-secondary btn-sm">Cetak / Simpan PDF</button>
            <a href="{{ route('bookings.my') }}" class="btn btn-primary btn-sm">Ke Tiket Saya</a>
            <a href="{{ route('schedules.index') }}" class="btn btn-outline-dark btn-sm">Cari Jadwal Lain</a>
        </div>
    </div>
</div>
@endsection