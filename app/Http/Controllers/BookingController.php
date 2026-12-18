<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingSeat;
use App\Models\Schedule;
use App\Models\ShuttleRoute;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    // Menampilkan halaman utama + filter pencarian jadwal shuttle
    public function index(Request $request)
    {
        // Ambil daftar kota asal & tujuan unik untuk pilihan dropdown filter
        $kotaAsalList = ShuttleRoute::select('kota_asal')->distinct()->pluck('kota_asal');
        $kotaTujuanList = ShuttleRoute::select('kota_tujuan')->distinct()->pluck('kota_tujuan');

        // Ambil jadwal beserta relasi rute dan hitung kursi yang masih aktif dipesan
        $query = Schedule::with('route')
            ->withCount(['bookedSeats as kursi_terpakai' => function ($q) {
                $q->whereHas('booking', function ($b) {
                    $b->whereIn('status', ['pending', 'paid']);
                });
            }]);

        // Terapkan filter jika pengguna mengisi salah satu atau semua kolom filter
        if ($request->filled('kota_asal')) {
            $query->whereHas('route', fn ($q) => $q->where('kota_asal', $request->kota_asal));
        }

        if ($request->filled('kota_tujuan')) {
            $query->whereHas('route', fn ($q) => $q->where('kota_tujuan', $request->kota_tujuan));
        }

        if ($request->filled('tanggal_berangkat')) {
            $query->whereDate('tanggal_berangkat', $request->tanggal_berangkat);
        }

        // Urutkan jadwal berdasarkan tanggal dan jam keberangkatan
        $schedules = $query->orderBy('tanggal_berangkat')->orderBy('jam_berangkat')->get();

        return view('schedules.index', compact('schedules', 'kotaAsalList', 'kotaTujuanList'));
    }

    // Menampilkan denah kursi (seat map) untuk satu jadwal keberangkatan
    public function selectSeats(Schedule $schedule)
    {
        // Muat data rute terkait jadwal ini
        $schedule->load('route');

        // Ambil nomor kursi yang sudah terpakai pada booking aktif (pending atau paid)
        $takenSeats = BookingSeat::where('schedule_id', $schedule->id)
            ->whereHas('booking', fn ($q) => $q->whereIn('status', ['pending', 'paid']))
            ->pluck('nomor_kursi')
            ->toArray();

        // Buat label kursi otomatis (1A, 1B, 2A, 2B, dst.) sesuai kapasitas kursi
        $seatLabels = [];
        for ($i = 1; $i <= $schedule->kapasitas_kursi; $i++) {
            $row = ceil($i / 2);
            $col = ($i % 2 === 1) ? 'A' : 'B';
            $seatLabels[] = $row . $col;
        }

        return view('bookings.seats', compact('schedule', 'seatLabels', 'takenSeats'));
    }

    // Menyimpan transaksi reservasi tiket + detail kursi
    public function store(Request $request, Schedule $schedule)
    {
        // Validasi input kursi dan nama penumpang
        $validated = $request->validate([
            'seats' => ['required', 'array', 'min:1'],
            'seats.*' => ['required', 'string', 'max:10'],
            'nama_penumpang' => ['required', 'string', 'max:100'],
        ], [
            'seats.required' => 'Pilih minimal 1 kursi terlebih dahulu.',
        ]);

        try {
            // Gunakan transaksi database agar proses booking dan kursi aman dari bentrok
            $booking = DB::transaction(function () use ($validated, $schedule) {
                // Kunci baris jadwal saat proses penyimpanan berlangsung
                $lockedSchedule = Schedule::lockForUpdate()->findOrFail($schedule->id);

                // Cek ulang di database apakah ada kursi yang sudah diambil orang lain
                $alreadyTaken = BookingSeat::where('schedule_id', $lockedSchedule->id)
                    ->whereIn('nomor_kursi', $validated['seats'])
                    ->whereHas('booking', fn ($q) => $q->whereIn('status', ['pending', 'paid']))
                    ->pluck('nomor_kursi')
                    ->toArray();

                if (!empty($alreadyTaken)) {
                    throw new \RuntimeException('Kursi ' . implode(', ', $alreadyTaken) . ' baru saja dipesan orang lain.');
                }

                // Hitung total harga dan buat kode booking unik
                $jumlahKursi = count($validated['seats']);
                $totalHarga = $jumlahKursi * $lockedSchedule->harga;
                $kodeBooking = 'SH-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));

                // Simpan data utama booking
                $booking = Booking::create([
                    'user_id' => auth()->id(),
                    'schedule_id' => $lockedSchedule->id,
                    'kode_booking' => $kodeBooking,
                    'total_harga' => $totalHarga,
                    'status' => 'pending',
                ]);

                // Simpan setiap kursi yang dipilih penumpang
                foreach ($validated['seats'] as $nomorKursi) {
                    BookingSeat::create([
                        'booking_id' => $booking->id,
                        'schedule_id' => $lockedSchedule->id,
                        'nomor_kursi' => $nomorKursi,
                        'nama_penumpang' => $validated['nama_penumpang'],
                    ]);
                }

                return $booking;
            });

            return redirect()->route('bookings.show', $booking->id)
                ->with('success', 'Reservasi berhasil dibuat. Segera lakukan pembayaran.');
        } catch (\RuntimeException $e) {
            // Kembalikan ke halaman pilih kursi jika kursi ternyata sudah terambil
            return back()->withErrors(['seats' => $e->getMessage()])->withInput();
        }
    }

    // Menampilkan daftar tiket milik penumpang yang sedang login
    public function myBookings()
    {
        $bookings = Booking::with(['schedule.route', 'seats'])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('bookings.my', compact('bookings'));
    }

    // Menampilkan detail satu e-tiket
    public function show(Booking $booking)
    {
        // Cegah user melihat tiket milik orang lain (kecuali admin)
        if ($booking->user_id !== auth()->id() && auth()->user()->role !== 'admin') {
            abort(403);
        }

        $booking->load(['schedule.route', 'seats', 'user']);

        return view('bookings.show', compact('booking'));
    }

    // Membatalkan pesanan jika status masih pending
    public function cancel(Booking $booking)
    {
        // Pastikan hanya pemilik tiket yang bisa membatalkan
        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }

        // Tiket yang sudah paid tidak bisa dibatalkan lewat tombol ini
        if ($booking->status !== 'pending') {
            return back()->withErrors(['status' => 'Hanya pesanan berstatus pending yang bisa dibatalkan.']);
        }

        $booking->update(['status' => 'cancelled']);

        return redirect()->route('bookings.my')->with('success', 'Pesanan dibatalkan dan kursi telah dilepas.');
    }
}