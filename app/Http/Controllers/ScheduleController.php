<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Route;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ScheduleController extends Controller
{
    /**
     * Tampilkan form pencarian jadwal
     */
    public function search()
    {
        $cities = Route::getUniqueCities();
        
        return view('schedules.search', compact('cities'));
    }

    /**
     * Proses pencarian jadwal dan tampilkan hasil
     */
    public function results(Request $request)
    {
        $request->validate([
            'kota_asal' => 'required|string',
            'kota_tujuan' => 'required|string',
            'tanggal_keberangkatan' => 'required|date|after_or_equal:today'
        ]);

        $schedules = Schedule::with([
                'armada', 
                'route', 
                'terminalKeberangkatan', 
                'terminalKedatangan'
            ])
            ->byRoute($request->kota_asal, $request->kota_tujuan)
            ->byDate($request->tanggal_keberangkatan)
            ->available()
            ->withAvailableSeats()
            ->orderBy('waktu_keberangkatan')
            ->get();

        $searchParams = $request->only(['kota_asal', 'kota_tujuan', 'tanggal_keberangkatan']);

        return view('schedules.results', compact('schedules', 'searchParams'));
    }

    /**
     * Tampilkan detail jadwal dan form pemilihan kursi
     */
    public function show(Schedule $schedule)
    {
        $schedule->load([
            'armada', 
            'route', 
            'terminalKeberangkatan', 
            'terminalKedatangan'
        ]);

        // Cek apakah jadwal masih tersedia
        if ($schedule->status !== 'tersedia') {
            return redirect()->route('schedules.search')
                ->with('error', 'Jadwal tidak tersedia.');
        }

        // Cek apakah masih ada kursi tersedia
        if (!$schedule->hasAvailableSeats()) {
            return redirect()->route('schedules.search')
                ->with('error', 'Kursi sudah penuh.');
        }

        // Get kursi yang sudah dipesan
        $bookedSeats = $schedule->getBookedSeatNumbers();
        
        // Generate layout kursi berdasarkan kapasitas armada
        $seatLayout = $this->generateSeatLayout($schedule->armada->kapasitas_kursi, $bookedSeats);

        return view('schedules.show', compact('schedule', 'seatLayout', 'bookedSeats'));
    }

    /**
     * Generate layout kursi untuk ditampilkan
     */
    private function generateSeatLayout($capacity, $bookedSeats)
    {
        $seats = [];
        $seatsPerRow = 4; // Asumsi 4 kursi per baris (2-2)
        
        for ($i = 1; $i <= $capacity; $i++) {
            $seatNumber = str_pad($i, 2, '0', STR_PAD_LEFT);
            $seats[] = [
                'number' => $seatNumber,
                'is_booked' => $bookedSeats->contains($seatNumber),
                'row' => ceil($i / $seatsPerRow),
                'position' => ($i - 1) % $seatsPerRow + 1
            ];
        }

        return collect($seats)->groupBy('row');
    }

    /**
     * API endpoint untuk mendapatkan jadwal (untuk AJAX)
     */
    public function api(Request $request)
    {
        $query = Schedule::with(['armada', 'route', 'terminalKeberangkatan', 'terminalKedatangan'])
            ->available()
            ->withAvailableSeats();

        if ($request->filled('kota_asal') && $request->filled('kota_tujuan')) {
            $query->byRoute($request->kota_asal, $request->kota_tujuan);
        }

        if ($request->filled('tanggal_keberangkatan')) {
            $query->byDate($request->tanggal_keberangkatan);
        }

        $schedules = $query->orderBy('waktu_keberangkatan')->get();

        return response()->json([
            'success' => true,
            'data' => $schedules->map(function ($schedule) {
                return [
                    'id' => $schedule->id,
                    'armada' => $schedule->armada->nama_armada,
                    'jenis_bus' => $schedule->armada->jenis_bus,
                    'route' => $schedule->route->full_route_name,
                    'tanggal_keberangkatan' => $schedule->tanggal_keberangkatan->format('d/m/Y'),
                    'waktu_keberangkatan' => $schedule->waktu_keberangkatan,
                    'waktu_kedatangan' => $schedule->waktu_kedatangan,
                    'harga_tiket' => $schedule->formatted_price,
                    'available_seats' => $schedule->available_seats,
                    'terminal_keberangkatan' => $schedule->terminalKeberangkatan->nama_terminal,
                    'terminal_kedatangan' => $schedule->terminalKedatangan->nama_terminal,
                ];
            })
        ]);
    }
}