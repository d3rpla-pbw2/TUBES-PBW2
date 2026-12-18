@extends('layouts.app')

@section('content')
<h2 class="mb-1">Pilih Kursi: {{ $schedule->route->kota_asal }} → {{ $schedule->route->kota_tujuan }}</h2>
<p class="text-muted mb-4">
    Armada {{ $schedule->kode_armada }} | {{ $schedule->tanggal_berangkat }} pukul {{ substr($schedule->jam_berangkat, 0, 5) }} WIB |
    Tarif: <strong>Rp {{ number_format($schedule->harga, 0, ',', '.') }}</strong>/kursi
</p>

<form action="{{ route('bookings.store', $schedule->id) }}" method="POST" class="card card-body shadow-sm">
    @csrf

    <div class="mb-3">
        <label class="form-label fw-bold">Nama Penumpang Utama</label>
        <input type="text" name="nama_penumpang" value="{{ old('nama_penumpang', auth()->user()->name) }}" class="form-control" required>
    </div>

    <div class="mb-4">
        <label class="form-label fw-bold">Denah Kursi (Klik kursi kosong untuk memilih)</label>
        <div class="row g-2" style="max-width: 320px;">
            @foreach($seatLabels as $seat)
                @php $isTaken = in_array($seat, $takenSeats); @endphp
                <div class="col-6">
                    @if($isTaken)
                        <!-- Kursi merah berarti sudah dipesan orang lain dan tidak bisa diklik -->
                        <button type="button" class="btn btn-danger w-100" disabled>{{ $seat }} (Terisi)</button>
                    @else
                        <!-- Checkbox tersembunyi yang tampil seperti tombol kursi -->
                        <input type="checkbox" class="btn-check" id="seat-{{ $seat }}" name="seats[]" value="{{ $seat }}"
                            @checked(is_array(old('seats')) && in_array($seat, old('seats')))>
                        <label class="btn btn-outline-primary w-100" for="seat-{{ $seat }}">{{ $seat }}</label>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">Konfirmasi Reservasi</button>
        <a href="{{ route('schedules.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
</form>
@endsection