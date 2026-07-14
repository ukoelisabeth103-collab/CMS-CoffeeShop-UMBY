<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // =========================================================
        // 1. KELOLA DATA CARD STATISTIK (Dihitung Terlebih Dahulu)
        // =========================================================
        $totalMenu = Menu::count();
        $totalPelanggan = Pelanggan::count();
        $totalPesanan = Pesanan::count();
        $totalPendapatan = Pesanan::sum('TOTAL_HARGA');

        // =========================================================
        // 2. KELOLA DATA GRAFIK PENJUALAN BULANAN
        // =========================================================
        // Catatan: Jika Anda menggunakan MySQL, gunakan DATE_FORMAT(TANGGAL_PESANAN, '%m')
        // Kode di bawah ini disesuaikan dengan format database PostgreSQL/Oracle (TO_CHAR) bawaan Anda
        $grafik = Pesanan::select(
                DB::raw("TO_CHAR(TANGGAL_PESANAN, 'MM') AS BULAN"),
                DB::raw("SUM(TOTAL_HARGA) AS TOTAL")
            )
            ->groupBy(DB::raw("TO_CHAR(TANGGAL_PESANAN, 'MM')"))
            ->orderBy(DB::raw("TO_CHAR(TANGGAL_PESANAN, 'MM')"))
            ->get();

        // Peta translasi nama angka bulan ke teks ringkas
        $namaBulan = [
            '01' => 'Jan',
            '02' => 'Feb',
            '03' => 'Mar',
            '04' => 'Apr',
            '05' => 'Mei',
            '06' => 'Jun',
            '07' => 'Jul',
            '08' => 'Agu',
            '09' => 'Sep',
            '10' => 'Okt',
            '11' => 'Nov',
            '12' => 'Des'
        ];

        $label = [];
        $data = [];

        // Memasukkan hasil query ke array untuk dibaca Chart.js di Blade
        foreach ($grafik as $item) {
            // Menggunakan huruf kapital BULAN & TOTAL sesuai dengan DB::raw alias di atas
            $label[] = $namaBulan[$item->BULAN] ?? $item->BULAN;
            $data[] = (float) $item->TOTAL;
        }

        // =========================================================
        // 3. SELESAI & KIRIMKAN SEMUA VARIABEL KE BLADE VIEW
        // =========================================================
        return view('admin.dashboard', compact(
            'totalMenu',
            'totalPelanggan',
            'totalPesanan',
            'totalPendapatan',
            'label',
            'data'
        ));
    }
}