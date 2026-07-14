<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Pesanan;
use App\Models\Pelanggan;
use App\Models\Menu;
use App\Models\DetailPesanan;
use Barryvdh\DomPDF\Facade\Pdf;

class PesananController extends Controller
{
    /**
     * ======================================================
     * DAFTAR PESANAN
     * ======================================================
     */
    public function index()
    {
        $pesanans = Pesanan::with([
            'pelanggan',
            'detail.menu'
        ])
        ->orderBy('ID', 'DESC')
        ->paginate(10);

        return view(
            'admin.pesanan.index',
            compact('pesanans')
        );
    }

    /**
     * ======================================================
     * FORM TAMBAH PESANAN
     * ======================================================
     */
    public function create()
    {
        $pelanggans = Pelanggan::orderBy('NAMA')->get();

        $menus = Menu::where('STATUS', 'AKTIF')
            ->orderBy('NAMA_MENU')
            ->get();

        return view(
            'admin.pesanan.create',
            compact(
                'pelanggans',
                'menus'
            )
        );
    }

    /**
     * ======================================================
     * SIMPAN PESANAN
     * ======================================================
     */
    public function store(Request $request)
    {
        $request->validate([
            'PELANGGAN_ID' => 'required',
            'MENU_ID' => 'required|array',
            'JUMLAH' => 'required|array'
        ]);

        DB::beginTransaction();

        try {

            $pesanan = Pesanan::create([

                'PELANGGAN_ID'      => $request->PELANGGAN_ID,
                'KODE_PESANAN'      => 'ORD-' . now()->format('YmdHis'),
                'TANGGAL_PESANAN'   => now(),
                'TOTAL_HARGA'       => 0,
                'STATUS'            => 'MENUNGGU',
                'METODE_PEMBAYARAN' => 'CASH'

            ]);

            $total = 0;

            foreach ($request->MENU_ID as $index => $menuID) {

                $menu = Menu::findOrFail($menuID);

                $qty = $request->JUMLAH[$index];

                $subtotal = $qty * $menu->HARGA;

                DetailPesanan::create([

                    'PESANAN_ID' => $pesanan->ID,
                    'MENU_ID'    => $menu->ID,
                    'JUMLAH'     => $qty,
                    'HARGA'      => $menu->HARGA,
                    'SUBTOTAL'   => $subtotal

                ]);

                $total += $subtotal;
            }

            $pesanan->update([

                'TOTAL_HARGA' => $total

            ]);

            DB::commit();

            return redirect()
                ->route('pesanan.index')
                ->with(
                    'success',
                    'Pesanan berhasil disimpan.'
                );

        } catch (\Exception $e) {

            DB::rollBack();

            return back()
                ->withInput()
                ->with(
                    'error',
                    $e->getMessage()
                );
        }
        
    }
        /**
     * ======================================================
     * DETAIL PESANAN
     * ======================================================
     */
    public function show($id)
    {
        $pesanan = Pesanan::with([
            'pelanggan',
            'detail.menu'
        ])->findOrFail($id);

        return view(
            'admin.pesanan.show',
            compact('pesanan')
        );
    }

    /**
     * ======================================================
     * FORM EDIT PESANAN
     * ======================================================
     */
    public function edit($id)
{
    $pesanan = Pesanan::with([
        'detail.menu'
    ])->findOrFail($id);

    $pelanggans = Pelanggan::orderBy('NAMA')->get();

    $menus = Menu::where('STATUS','AKTIF')
        ->orderBy('NAMA_MENU')
        ->get();

    return view(
        'admin.pesanan.edit',
        compact(
            'pesanan',
            'pelanggans',
            'menus'
        )
    );


        $pelanggans = Pelanggan::orderBy('NAMA')->get();

        $menus = Menu::where('STATUS', 'AKTIF')
            ->orderBy('NAMA_MENU')
            ->get();

        return view(
            'admin.pesanan.edit',
            compact(
                'pesanan',
                'pelanggans',
                'menus'
            )
        );
    }

    /**
     * ======================================================
     * UPDATE PESANAN
     * ======================================================
     */
    public function update(Request $request, $id)
    {
        $request->validate([

            'STATUS' => 'required',

            'METODE_PEMBAYARAN' => 'required'

        ]);

        $pesanan = Pesanan::findOrFail($id);

        $pesanan->update([

            'STATUS' => $request->STATUS,

            'METODE_PEMBAYARAN' => $request->METODE_PEMBAYARAN

        ]);

        return redirect()
            ->route('pesanan.index')
            ->with(
                'success',
                'Pesanan berhasil diperbarui.'
            );
    }

    /**
     * ======================================================
     * HAPUS PESANAN
     * ======================================================
     */
    public function destroy($id)
    {
        DB::beginTransaction();

        try {

            $pesanan = Pesanan::findOrFail($id);

            DetailPesanan::where(
                'PESANAN_ID',
                $pesanan->ID
            )->delete();

            $pesanan->delete();

            DB::commit();

            return redirect()
                ->route('pesanan.index')
                ->with(
                    'success',
                    'Pesanan berhasil dihapus.'
                );

        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with(
                'error',
                $e->getMessage()
            );
            

        }
        
    }
 /**
     * ======================================================
     * NOTA PELANGGAN
     * ======================================================
     */
    public function nota($id)
    {
        // Memuat data pesanan beserta detail menu dan data pelanggan sekaligus (Eager Loading)
        $pesanan = Pesanan::with(['detail.menu', 'pelanggan'])->findOrFail($id);

        // Mengambil data pelanggan langsung dari relasi model yang sudah diperbaiki huruf kapitalnya
        $pelanggan = $pesanan->pelanggan;

        // Diarahkan ke view nota admin/front sesuai struktur file Anda
        return view('front.nota', compact(
            'pesanan',
            'pelanggan'
        ));
    }

    /**
     * ======================================================
     * CETAK NOTA PDF
     * ======================================================
     */
    public function cetak($id)
    {
        // Memuat data pesanan beserta detail menu dan data pelanggan sekaligus
        $pesanan = Pesanan::with(['detail.menu', 'pelanggan'])->findOrFail($id);

        // Mengambil data pelanggan langsung dari relasi model
        $pelanggan = $pesanan->pelanggan;

        // Membuat PDF dari view nota (Pastikan file 'admin.pesanan.nota' atau 'front.nota' sudah ada)
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(
            'admin.pesanan.nota', // Jika layout cetak menggunakan view admin
            compact(
                'pesanan',
                'pelanggan'
            )
        );

        // Menggunakan properti huruf kapital KODE_PESANAN sesuai dengan skema Oracle Anda
        return $pdf->stream(
            'Nota-' . ($pesanan->KODE_PESANAN ?? $pesanan->attributesToArray()['KODE_PESANAN'] ?? $id) . '.pdf'
        );
    }

    /**
     * ======================================================
     * UPDATE STATUS CEPAT
     * ======================================================
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'STATUS' => 'required|in:MENUNGGU,DIPROSES,SELESAI,DIBATALKAN'
        ]);

        $pesanan = Pesanan::findOrFail($id);

        $pesanan->update([
            'STATUS' => $request->STATUS
        ]);

        return redirect()
            ->route('pesanan.index')
            ->with(
                'success',
                'Status pesanan berhasil diperbarui.'
            );
    }

    /**
     * ======================================================
     * LAPORAN PESANAN
     * ======================================================
     */
    public function laporan()
    {
        $pesanan = Pesanan::with([
            'pelanggan'
        ])
        ->orderBy('TANGGAL_PESANAN', 'DESC')
        ->get();

        return view(
            'admin.laporan.index',
            compact('pesanan')
        );
    }

} 
    



