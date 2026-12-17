<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\DetailPesanan;
use App\Models\PenjualanLangsung;
use App\Models\Pesanan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $selectedDate = $request->input('tanggal', Carbon::today()->toDateString());
        try {
            $parsedDate = Carbon::createFromFormat('Y-m-d', $selectedDate);
        } catch (\Throwable) {
            $parsedDate = Carbon::today();
            $selectedDate = $parsedDate->toDateString();
        }

        $periode = $request->input('periode', '6_bulan');
        if (! in_array($periode, ['6_bulan', '12_bulan', 'tahun_ini'], true)) {
            $periode = '6_bulan';
        }

        // Statistics cards
        $totalJenisBarang = Barang::count();
        $jumlahStokMenipis = Barang::whereColumn('stok', '<=', 'stok_minimum')->count();

        $masukHariIni = BarangMasuk::whereDate('tanggal', $selectedDate)->count();
        $penjualanHariIni = PenjualanLangsung::whereDate('tanggal', $selectedDate)->count();
        $pesananHariIni = Pesanan::whereDate('tanggal_pesan', $selectedDate)->count();
        $transaksiHariIni = $masukHariIni + $penjualanHariIni + $pesananHariIni;

        // Low stock table
        $barangStokMenipis = Barang::with('kategori')
            ->whereColumn('stok', '<=', 'stok_minimum')
            ->orderBy('stok', 'asc')
            ->orderBy('nama_barang', 'asc')
            ->limit(6)
            ->get();

        // Stock movement chart data
        $chartData = $this->buildChartData($periode);

        return view('dashboard.index', [
            'selectedDate' => $selectedDate,
            'formattedDate' => $parsedDate->locale('id')->translatedFormat('d F Y'),
            'periode' => $periode,
            'totalJenisBarang' => $totalJenisBarang,
            'jumlahStokMenipis' => $jumlahStokMenipis,
            'transaksiHariIni' => $transaksiHariIni,
            'masukHariIni' => $masukHariIni,
            'keluarHariIni' => $penjualanHariIni + $pesananHariIni,
            'barangStokMenipis' => $barangStokMenipis,
            'chartLabels' => $chartData['labels'],
            'chartMasuk' => $chartData['masuk'],
            'chartKeluar' => $chartData['keluar'],
        ]);
    }

    /**
     * Build monthly stock in/out series from database records.
     *
     * @return array{labels: array<int, string>, masuk: array<int, int>, keluar: array<int, int>}
     */
    private function buildChartData(string $periode): array
    {
        $now = Carbon::now();
        $months = [];

        if ($periode === 'tahun_ini') {
            for ($m = 1; $m <= 12; $m++) {
                $months[] = Carbon::create($now->year, $m, 1);
            }
        } else {
            $count = $periode === '12_bulan' ? 12 : 6;
            for ($i = $count - 1; $i >= 0; $i--) {
                $months[] = $now->copy()->startOfMonth()->subMonthsNoOverflow($i);
            }
        }

        $startDate = $months[0]->copy()->startOfMonth()->toDateString();
        $endDate = end($months)->copy()->endOfMonth()->toDateString();

        $isSqlite = DB::connection()->getDriverName() === 'sqlite';
        $ymTanggal = $isSqlite ? "strftime('%Y-%m', tanggal)" : "DATE_FORMAT(tanggal, '%Y-%m')";
        $ymPesanan = $isSqlite ? "strftime('%Y-%m', pesanan.tanggal_pesan)" : "DATE_FORMAT(pesanan.tanggal_pesan, '%Y-%m')";

        $masukRows = BarangMasuk::selectRaw("{$ymTanggal} as ym, SUM(jumlah) as total")
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->groupBy('ym')
            ->pluck('total', 'ym');

        $penjualanRows = PenjualanLangsung::selectRaw("{$ymTanggal} as ym, SUM(jumlah) as total")
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->groupBy('ym')
            ->pluck('total', 'ym');

        $pesananRows = DetailPesanan::query()
            ->join('pesanan', 'detail_pesanan.id_pesanan', '=', 'pesanan.id_pesanan')
            ->selectRaw("{$ymPesanan} as ym, SUM(detail_pesanan.jumlah) as total")
            ->whereBetween(DB::raw('DATE(pesanan.tanggal_pesan)'), [$startDate, $endDate])
            ->groupBy('ym')
            ->pluck('total', 'ym');

        $bulanIndo = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];

        $labels = [];
        $masuk = [];
        $keluar = [];

        foreach ($months as $month) {
            $ym = $month->format('Y-m');
            $label = $bulanIndo[$month->month];
            if ($periode !== 'tahun_ini' && ($month->year !== $now->year || $month->month === 1)) {
                $label .= ' ' . $month->format('y');
            }

            $labels[] = $label;
            $masuk[] = (int) ($masukRows[$ym] ?? 0);
            $keluar[] = (int) ($penjualanRows[$ym] ?? 0) + (int) ($pesananRows[$ym] ?? 0);
        }

        return [
            'labels' => $labels,
            'masuk' => $masuk,
            'keluar' => $keluar,
        ];
    }
}
