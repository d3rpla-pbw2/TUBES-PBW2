@extends('layouts.app')

@section('content')
<h2 class="mb-3">Cari Jadwal Shuttle Antar-Kota</h2>

<!-- Form filter pencarian jadwal -->
<form method="GET" action="{{ route('schedules.index') }}" class="card card-body mb-4 shadow-sm">
    <div class="row g-3">
        <div class="col-md-4">
            <label class="form-label">Kota Asal</label>
            <select name="kota_asal" class="form-select">
                <option value="">Semua Kota Asal</option>
                @foreach($kotaAsalList as $asal)
                    <option value="{{ $asal }}" @selected(request('kota_asal') === $asal)>{{ $asal }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Kota Tujuan</label>
            <select name="kota_tujuan" class="form-select">
                <option value="">Semua Kota Tujuan</option>
                @foreach($kotaTujuanList as $tujuan)
                    <option value="{{ $tujuan }}" @selected(request('kota_tujuan') === $tujuan)>{{ $tujuan }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Tanggal Berangkat</label>
            <input type="date" name="tanggal_berangkat" value="{{ request('tanggal_berangkat') }}" class="form-control">
        </div>
    </div>
    <div class="mt-3">
        <button type="submit" class="btn btn-primary">Cari Jadwal</button>
        <a href="{{ route('schedules.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

<!-- Daftar kartu jadwal keberangkatan -->
<div class="row g-3">
    @forelse($schedules as $schedule)
        @php
            // Hitung sisa kursi secara dinamis: kapasitas total dikurangi kursi yang sudah terpakai
            $sisaKursi = max(0, $schedule->kapasitas_kursi - $schedule->kursi_terpakai);
        @endphp
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <h5 class="card-title">{{ $schedule->route->kota_asal }} → {{ $schedule->route->kota_tujuan }}</h5>
                        <span class="badge bg-info text-dark">{{ $schedule->kode_armada }}</span>
                    </div>
                    <p class="text-muted mb-2">
                        Jemput: {{ $schedule->route->titik_jemput }} | Turun: {{ $schedule->route->titik_turun }}
                    </p>
                    <p class="mb-1"><strong>Tanggal:</strong> {{ $schedule->tanggal_berangkat }} | <strong>Jam:</strong> {{ substr($schedule->jam_berangkat, 0, 5) }} WIB</p>
                    <p class="mb-1"><strong>Estimasi:</strong> {{ $schedule->route->estimasi_durasi }}</p>
                    <p class="mb-3">
                        <strong>Tarif:</strong> Rp {{ number_format($schedule->harga, 0, ',', '.') }} / kursi |
                        <strong>Sisa Kursi:</strong> {{ $sisaKursi }}/{{ $schedule->kapasitas_kursi }}
                    </p>

                    @if($sisaKursi > 0)
                        <a href="{{ route('bookings.seats', $schedule->id) }}" class="btn btn-success btn-sm">Pilih Kursi & Pesan</a>
                    @else
                        <button class="btn btn-secondary btn-sm" disabled>Kursi Penuh</button>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-warning">Tidak ada jadwal shuttle yang sesuai dengan filter.</div>
        </div>
    @endforelse
</div>
@endsection