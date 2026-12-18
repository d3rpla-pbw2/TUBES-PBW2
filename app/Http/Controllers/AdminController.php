<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Schedule;
use App\Models\ShuttleRoute;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Menampilkan dashboard admin beserta ringkasan pendapatan, tiket, rute, jadwal, dan booking
    public function dashboard()
    {
        $routes = ShuttleRoute::latest()->get();
        $schedules = Schedule::with('route')->orderBy('tanggal_berangkat')->orderBy('jam_berangkat')->get();
        $bookings = Booking::with(['user', 'schedule.route', 'seats'])->latest()->get();

        // Hitung total pendapatan dari booking yang sudah berstatus 'paid'
        $totalPendapatan = Booking::where('status', 'paid')->sum('total_harga');

        // Hitung total kursi/tiket terjual dari booking berstatus 'paid'
        $totalTiketTerjual = Booking::where('status', 'paid')
            ->withCount('seats')
            ->get()
            ->sum('seats_count');

        return view('admin.dashboard', compact(
            'routes',
            'schedules',
            'bookings',
            'totalPendapatan',
            'totalTiketTerjual'
        ));
    }

    // Menyimpan rute perjalanan baru dari form admin
    public function storeRoute(Request $request)
    {
        $validated = $request->validate([
            'kota_asal' => ['required', 'string', 'max:100'],
            'kota_tujuan' => ['required', 'string', 'max:100'],
            'titik_jemput' => ['required', 'string', 'max:150'],
            'titik_turun' => ['required', 'string', 'max:150'],
            'estimasi_durasi' => ['required', 'string', 'max:50'],
        ]);

        ShuttleRoute::create($validated);

        return back()->with('success', 'Rute berhasil ditambahkan.');
    }

    // Menyimpan jadwal keberangkatan baru dari form admin
    public function storeSchedule(Request $request)
    {
        $validated = $request->validate([
            'route_id' => ['required', 'exists:routes,id'],
            'tanggal_berangkat' => ['required', 'date'],
            'jam_berangkat' => ['required'],
            'harga' => ['required', 'integer', 'min:10000'],
            'kapasitas_kursi' => ['required', 'integer', 'min:4', 'max:20'],
            'kode_armada' => ['required', 'string', 'max:30'],
        ]);

        Schedule::create($validated);

        return back()->with('success', 'Jadwal keberangkatan berhasil ditambahkan.');
    }

    // Mengubah status pesanan (pending -> paid atau cancelled) oleh admin
    public function updateBookingStatus(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,paid,cancelled'],
        ]);

        $booking->update(['status' => $validated['status']]);

        return back()->with('success', 'Status booking ' . $booking->kode_booking . ' diperbarui.');
    }
}