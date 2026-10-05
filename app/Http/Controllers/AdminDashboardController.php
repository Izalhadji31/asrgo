<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\RevenueShare;
use App\Models\Vehicle;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $bookingsToday = Booking::whereDate('created_at', today())->count();
        $availableUnits = Vehicle::where('status', 'tersedia')->count();
        $maintenanceUnits = Vehicle::where('status', 'maintenance')->count();

        $totalMitra = \App\Models\User::where('role', 'mitra')->count();

        $monthlyRevenue = Booking::where('status', 'completed')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total_harga');

        // Agregasi grafik dihitung oleh basis data (bukan menarik SELURUH baris booking ke memori)
        // supaya dashboard tetap ringan saat jumlah pemesanan bertambah banyak — perbaikan 5 Okt 2026.
        // Semantik tetap sama: dikelompokkan berdasarkan created_at, revenue hanya booking 'completed'.
        // Catatan: sengaja tidak memakai DATE_FORMAT (khusus MySQL) karena suite tes memakai SQLite.
        $monthSeries = collect(range(5, 0))->map(fn ($i) => now()->copy()->subMonths($i));

        // Dua query agregat kecil untuk donat layanan & status booking (menggantikan pemuatan semua baris).
        $serviceCounts = Booking::selectRaw('service_type, COUNT(*) as jumlah')->groupBy('service_type')->pluck('jumlah', 'service_type');
        $statusCounts = Booking::selectRaw('status, COUNT(*) as jumlah')->groupBy('status')->pluck('jumlah', 'status');

        $chartData = [
            'months' => $monthSeries->map(fn ($m) => $m->translatedFormat('M Y'))->values(),
            'bookingCounts' => $monthSeries->map(
                fn ($m) => Booking::whereBetween('created_at', [$m->copy()->startOfMonth(), $m->copy()->endOfMonth()])->count()
            )->values(),
            'revenues' => $monthSeries->map(
                fn ($m) => (int) Booking::whereBetween('created_at', [$m->copy()->startOfMonth(), $m->copy()->endOfMonth()])
                    ->where('status', 'completed')
                    ->sum('total_harga')
            )->values(),
            'services' => [
                'labels' => ['Rental', 'Travel'],
                'data' => [
                    (int) ($serviceCounts['rental'] ?? 0),
                    (int) ($serviceCounts['travel'] ?? 0),
                ],
            ],
            'status' => [
                'labels' => ['Menunggu', 'Sopir Ditugaskan', 'Selesai', 'Dibatalkan'],
                'data' => [
                    (int) ($statusCounts['pending'] ?? 0),
                    (int) ($statusCounts['sopir_assigned'] ?? 0),
                    (int) ($statusCounts['completed'] ?? 0),
                    (int) ($statusCounts['cancelled'] ?? 0),
                ],
            ],
        ];

        $recentBookings = Booking::with(['pelanggan', 'vehicle'])
            ->latest()
            ->take(4)
            ->get()
            ->map(function ($booking) {
                $status = match ($booking->status) {
                    'completed' => ['label' => 'Selesai', 'class' => 'bg-[#3F7D6C]'],
                    'cancelled' => ['label' => 'Dibatalkan', 'class' => 'bg-[#C1443C]'],
                    default => ['label' => 'Aktif', 'class' => 'bg-blue-900'],
                };

                $ticketStatus = match ($booking->ticket_status) {
                    'created' => ['label' => 'Tiket Dibuat', 'class' => 'bg-[#3F7D6C]'],
                    default => ['label' => 'Belum Dapat Tiket', 'class' => 'bg-[#E8A33D]'],
                };

                return [
                    'id' => $booking->id,
                    'status' => $status['label'],
                    'status_class' => $status['class'],
                    'ticket_status' => $ticketStatus['label'],
                    'ticket_status_class' => $ticketStatus['class'],
                    'plate' => $booking->vehicle?->plat_nomor ?? '-',
                    'customer' => $booking->pelanggan?->name ?? '-',
                    'unit' => $booking->vehicle?->nama ?? '-',
                    'action' => $booking->ticket_status === 'not_created' ? 'Kelola Tiket' : 'Detail',
                    'action_route' => route('admin.bookings.index'),
                ];
            });

        $revenueShare = RevenueShare::whereNull('mitra_id')->latest()->first();

        // Status webhook Midtrans (untuk badge di dashboard admin).
        // Sengaja HANYA membaca konfigurasi (tanpa panggilan jaringan) supaya dashboard tetap cepat
        // dan tidak menampilkan status palsu saat jaringan/DNS bermasalah. Keterjangkauan URL diuji
        // oleh scripts/tunnel-asrgo.sh saat tunnel dinyalakan.
        $webhookAktif = trim((string) config('services.midtrans.notification_url')) !== '';

        return view('admin.dashboard', compact(
            'bookingsToday',
            'availableUnits',
            'maintenanceUnits',
            'totalMitra',
            'monthlyRevenue',
            'recentBookings',
            'revenueShare',
            'chartData',
            'webhookAktif'
        ));
    }
}