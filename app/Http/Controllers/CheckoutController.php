<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Models\DetailPesanan;

class CheckoutController extends Controller
{
    /**
     * Halaman Checkout
     */
    public function index()
{
    $cart = session()->get('cart', []);

    $total = 0;

    foreach ($cart as $item) {
        $total += $item['harga'] * $item['qty'];
    }

    return view('front.checkout', compact('cart', 'total'));
}

    /**
     * Simpan Checkout
     */
    public function store(Request $request)
{
    $request->validate([
        'nama' => 'required',
        'email' => 'required|email',
        'telepon' => 'required',
        'alamat' => 'required',
        'metode_pembayaran' => 'required'
    ]);

    $cart = session()->get('cart', []);

    if (count($cart) == 0) {
        return redirect()->route('cart');
    }

    DB::beginTransaction();

    try {

        $pelanggan = new Pelanggan();

        $pelanggan->NAMA = $request->nama;
        $pelanggan->EMAIL = $request->email;
        $pelanggan->TELEPON = $request->telepon;
        $pelanggan->ALAMAT = $request->alamat;

        $pelanggan->save();

        // Hitung total
        $total = 0;

        foreach ($cart as $item) {
            $total += $item['harga'] * $item['qty'];
        }

        // Simpan pesanan
       $pesanan = Pesanan::create([
    'PELANGGAN_ID'      => $pelanggan->ID,
    'KODE_PESANAN'      => 'ORD-' . now()->format('YmdHis'),
    'TANGGAL_PESANAN'   => now(),
    'TOTAL_HARGA'       => $total,
    'STATUS'            => 'MENUNGGU',
    'METODE_PEMBAYARAN' => $request->metode_pembayaran
]);

        // Simpan detail pesanan
        foreach ($cart as $item) {

            DetailPesanan::create([
                'PESANAN_ID' => $pesanan->ID,
                'MENU_ID'    => $item['id'],
                'JUMLAH'     => $item['qty'],
                'HARGA'      => $item['harga'],
                'SUBTOTAL'   => $item['harga'] * $item['qty']
            ]);

        }

        DB::commit();

        session()->forget('cart');

        return redirect()->route('pesanan.nota', $pesanan->ID);

    } catch (\Exception $e) {

        DB::rollBack();

        return back()->with('error', $e->getMessage());

    }
}
            
        }
        
    
    
