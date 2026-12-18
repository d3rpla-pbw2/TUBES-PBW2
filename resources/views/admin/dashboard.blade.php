@extends('layouts.app')

@section('content')
<h2 class="mb-4">Dashboard Admin Operasional</h2>

<!-- Ringkasan KPI singkat untuk admin -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Total Pendapatan (Lunas / Paid)</div>
                <h4 class="fw-bold text-success mb-0">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Total Kursi Terjual (Paid)</div>
                <h4 class="fw-bold text-primary mb-0">{{ $totalTiketTerjual }} Kursi</h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Jumlah Jadwal Terdaftar</div>
                <h4 class="fw-bold mb-0">{{ $schedules->count() }} Jadwal</h4>
            </div>
        </div>
    </div>
</div>

<!-- Form Tambah Rute & Tambah Jadwal -->
<div class="row g-4 mb-4">
    <!-- Form Tambah Rute -->
    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-header fw-bold">Tambah Rute Baru</div>
            <div class="card-body">
                <form action="{{ route('admin.routes.store') }}" method="POST">
                    @csrf
                    <div class="row g-2 mb-2">
                        <div class="col-md-6">
                            <label class="form-label small">Kota Asal</label>
                            <input type="text" name="kota_asal" class="form-control form-control-sm" placeholder="Contoh: Bandung" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">Kota Tujuan</label>
                            <input type="text" name="kota_tujuan" class="form-control form-control-sm" placeholder="Contoh: Jakarta" required>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Titik Jemput</label>
                        <input type="text" name="titik_jemput" class="form-control form-control-sm" placeholder="Contoh: Dipatiukur Pool" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Titik Turun</label>
                        <input type="text" name="titik_turun" class="form-control form-control-sm" placeholder="Contoh: Semanggi" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small">Estimasi Durasi</label>
                        <input type="text" name="estimasi_durasi" class="form-control form-control-sm" placeholder="Contoh: 3 Jam" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm">Simpan Rute</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Form Tambah Jadwal -->
    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-header fw-bold">Tambah Jadwal Keberangkatan</div>
            <div class="card-body">
                <form action="{{ route('admin.schedules.store') }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label small">Pilih Rute</label>
                        <select name="route_id" class="form-select form-select-sm" required>
                            <option value="">-- Pilih Rute --</option>
                            @foreach($routes as $rute)
                                <option value="{{ $rute->id }}">
                                    {{ $rute->kota_asal }} → {{ $rute->kota_tujuan }} ({{ $rute->titik_jemput }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-md-6">
                            <label class="form-label small">Tanggal Berangkat</label>
                            <input type="date" name="tanggal_berangkat" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">Jam Berangkat</label>
                            <input type="time" name="jam_berangkat" class="form-control form-control-sm" required>
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-4">
                            <label class="form-label small">Tarif (Rp)</label>
                            <input type="number" name="harga" class="form-control form-control-sm" min="10000" placeholder="110000" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small">Kapasitas Kursi</label>
                            <input type="number" name="kapasitas_kursi" class="form-control form-control-sm" min="4" max="20" value="8" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small">Kode Armada</label>
                            <input type="text" name="kode_armada" class="form-control form-control-sm" placeholder="SH-01" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success btn-sm">Simpan Jadwal</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Daftar Pesanan Masuk & Verifikasi Status -->
<div class="card shadow-sm mb-4">
    <div class="card-header fw-bold">Daftar Reservasi Penumpang</div>
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Kode Booking</th>
                    <th>Penumpang</th>
                    <th>Rute & Jadwal</th>
                    <th>Kursi</th>
                    <th>Total</th>
                    <th>Status & Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $booking)
                    <tr>
                        <td class="fw-bold">{{ $booking->kode_booking }}</td>
                        <td>{{ $booking->seats->first()?->nama_penumpang ?? $booking->user->name }}</td>
                        <td>
                            {{ $booking->schedule->route->kota_asal }} → {{ $booking->schedule->route->kota_tujuan }}<br>
                            <small class="text-muted">{{ $booking->schedule->tanggal_berangkat }} {{ substr($booking->schedule->jam_berangkat, 0, 5) }}</small>
                        </td>
                        <td>{{ $booking->seats->pluck('nomor_kursi')->join(', ') }}</td>
                        <td>Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</td>
                        <td>
                            <!-- Form ubah status booking langsung oleh admin -->
                            <form action="{{ route('admin.bookings.status', $booking->id) }}" method="POST" class="d-flex gap-1">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="form-select form-select-sm" style="width: 130px;">
                                    <option value="pending" @selected($booking->status === 'pending')>pending</option>
                                    <option value="paid" @selected($booking->status === 'paid')>paid</option>
                                    <option value="cancelled" @selected($booking->status === 'cancelled')>cancelled</option>
                                </select>
                                <button type="submit" class="btn btn-sm btn-primary">Update</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-3 text-muted">Belum ada data reservasi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Tabel Daftar Jadwal Aktif -->
<div class="card shadow-sm">
    <div class="card-header fw-bold">Daftar Jadwal Keberangkatan</div>
    <div class="table-responsive">
        <table class="table table-sm table-striped mb-0">
            <thead class="table-light">
                <tr>
                    <th>Armada</th>
                    <th>Rute</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Kapasitas</th>
                    <th>Tarif</th>
                </tr>
            </thead>
            <tbody>
                @forelse($schedules as $schedule)
                    <tr>
                        <td>{{ $schedule->kode_armada }}</td>
                        <td>{{ $schedule->route->kota_asal }} → {{ $schedule->route->kota_tujuan }}</td>
                        <td>{{ $schedule->tanggal_berangkat }}</td>
                        <td>{{ substr($schedule->jam_berangkat, 0, 5) }}</td>
                        <td>{{ $schedule->kapasitas_kursi }} kursi</td>
                        <td>Rp {{ number_format($schedule->harga, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-3 text-muted">Belum ada jadwal.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection