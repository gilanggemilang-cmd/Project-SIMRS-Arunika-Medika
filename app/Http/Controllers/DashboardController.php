<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use App\Models\Kamar;
use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Pasien;
use App\Models\Pembayaran;
use App\Models\Perawat;
use App\Models\RawatInap;
use App\Models\TempatTidur;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'permission:dashboard.view']);
    }

    public function index()
    {
        $today = Carbon::today();

        $totalPasien = Pasien::count();
        $totalDokter = Dokter::count();
        $totalPerawat = Perawat::count();
        $kunjunganHariIni = Kunjungan::whereDate('tanggal_kunjungan', $today)->count();
        $rawatInapAktif = RawatInap::where('status', 'dirawat')->count();
        $totalKamar = Kamar::count();
        $totalTempatTidur = TempatTidur::count();
        $tempatTidurTerisi = TempatTidur::where('status', 'terisi')->count();
        $kamarTersedia = TempatTidur::where('status', 'tersedia')->count();
        $okupansiPersen = $totalTempatTidur > 0
            ? (int) round(($tempatTidurTerisi / $totalTempatTidur) * 100)
            : 0;

        $totalObat = Obat::count();
        $lowStockCount = Obat::where('stok', '<', 10)->count();
        $obatMenipis = Obat::where('stok', '<', 10)
            ->orderBy('stok')
            ->take(4)
            ->get();

        $pendapatanBulanIni = Pembayaran::whereBetween('tanggal_pembayaran', [
            $today->copy()->startOfMonth(),
            $today->copy()->endOfMonth(),
        ])->sum('jumlah_bayar');

        [$chartKunjunganLabels, $chartKunjunganData] = $this->kunjunganChart($today);
        [$chartPendapatanLabels, $chartPendapatanData] = $this->pendapatanChart($today);

        $aktivitasTerbaru = Kunjungan::with(['pasien', 'dokter'])
            ->latest()
            ->take(5)
            ->get();

        $antrean = Kunjungan::with(['pasien', 'dokter'])
            ->whereDate('tanggal_kunjungan', $today)
            ->whereIn('status', ['menunggu', 'diperiksa'])
            ->orderBy('no_antrian')
            ->take(5)
            ->get();

        return view('pages.dashboard', compact(
            'totalPasien',
            'totalDokter',
            'totalPerawat',
            'kunjunganHariIni',
            'rawatInapAktif',
            'totalKamar',
            'totalTempatTidur',
            'tempatTidurTerisi',
            'kamarTersedia',
            'okupansiPersen',
            'totalObat',
            'lowStockCount',
            'obatMenipis',
            'pendapatanBulanIni',
            'chartKunjunganLabels',
            'chartKunjunganData',
            'chartPendapatanLabels',
            'chartPendapatanData',
            'aktivitasTerbaru',
            'antrean'
        ));
    }

    private function kunjunganChart(Carbon $today): array
    {
        $start = $today->copy()->subDays(6)->startOfDay();

        $counts = Kunjungan::whereBetween('tanggal_kunjungan', [
            $start->toDateString(),
            $today->toDateString(),
        ])
            ->get(['tanggal_kunjungan'])
            ->groupBy(fn (Kunjungan $kunjungan) => $kunjungan->tanggal_kunjungan->toDateString())
            ->map->count();

        $labels = [];
        $data = [];

        for ($i = 0; $i < 7; $i++) {
            $date = $start->copy()->addDays($i);
            $labels[] = $date->format('d M');
            $data[] = (int) ($counts[$date->toDateString()] ?? 0);
        }

        return [$labels, $data];
    }

    private function pendapatanChart(Carbon $today): array
    {
        $start = $today->copy()->subMonths(5)->startOfMonth()->startOfDay();

        $totals = Pembayaran::whereBetween('tanggal_pembayaran', [$start, $today->copy()->endOfDay()])
            ->get(['tanggal_pembayaran', 'jumlah_bayar'])
            ->groupBy(fn (Pembayaran $pembayaran) => $pembayaran->tanggal_pembayaran->format('Y-m'))
            ->map(fn ($items) => $items->sum('jumlah_bayar'));

        $labels = [];
        $data = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = $today->copy()->subMonths($i)->startOfMonth();
            $key = $month->format('Y-m');
            $labels[] = $month->format('m/y');
            $data[] = (float) ($totals[$key] ?? 0);
        }

        return [$labels, $data];
    }
}
