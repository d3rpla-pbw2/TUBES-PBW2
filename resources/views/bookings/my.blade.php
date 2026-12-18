@extends('layouts.app')

@section('content')
<h2 class="mb-3">Tiket & Riwayat Reservasi Saya</h2>

<div class="table-responsive card shadow-sm">
    <table class="table table-hover mb-0 align-middle">
        <thead class="table-dark">
            <tr>
                <th>Kode Booking</th>
                <th>Rute</th>
                <th>Jadwal</th>
                <th>Kursi</th>
                <th>Total</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bookings as $booking)
                <tr>
                    <td class="fw-bold">{{ $booking->kode_booking }}</td>
                    <td>{{ $booking->schedule->route->kota_asal }} → {{ $booking->schedule->route->kota_tujuan }}</td>
                    <td>{{ $booking->schedule->tanggal_berangkat }} ({{ substr($booking->schedule->jam_berangkat, 0, 5) }})</td>
                    <td>{{ $booking->seats->pluck('nomor_kursi')->join(', ') }}</td>
                    <td>Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</td>
                    <td>
                        <!-- Warna badge status disesuaikan dengan status transaksi -->
                        @if($booking->status === 'paid')
                            <span class="badge bg-success">Lunas (Paid)</span>
                        @elseif($booking->status === 'pending')
                            <span class="badge bg-warning text-dark">Menunggu (Pending)</span>
                        @else
                            <span class="badge bg-secondary">Dibatalkan</span>
                        @endif
                    </td>
                    <td class="d-flex gap-1">
                        <a href="{{ route('bookings.show', $booking->id) }}" class="btn btn-sm btn-info">Detail Tiket</a>

                        <!-- Tombol batal hanya muncul jika status masih pending -->
                        @if($booking->status === 'pending')
                            <form action="{{ route('bookings.cancel', $booking->id) }}" method="POST"
                                onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Batalkan</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">
                        Belum ada riwayat pemesanan. <a href="{{ route('schedules.index') }}">Cari jadwal shuttle</a>.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection