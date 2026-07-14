<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;

class CartController extends Controller
{
    /**
     * Halaman Keranjang
     */
    public function index()
    {
        $cart = session()->get('cart', []);

        return view('front.cart', compact('cart'));
    }

    /**
     * Tambah Menu ke Keranjang
     */
    public function add($id)
    {
        $menu = Menu::findOrFail($id);

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {

            $cart[$id]['qty']++;

        } else {

            $cart[$id] = [

                'id' => $menu->id,
                'nama_menu' => $menu->nama_menu,
                'harga' => $menu->harga,
                'gambar' => $menu->gambar,
                'qty' => 1

            ];

        }

        session()->put('cart', $cart);

        return redirect()->back()
            ->with('success', 'Menu berhasil ditambahkan ke keranjang.');
    }

    /**
     * Tambah Qty
     */
    public function increase($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {

            $cart[$id]['qty']++;

        }

        session()->put('cart', $cart);

        return redirect()->back();
    }

    /**
     * Kurangi Qty
     */
    public function decrease($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {

            if ($cart[$id]['qty'] > 1) {

                $cart[$id]['qty']--;

            } else {

                unset($cart[$id]);

            }

        }

        session()->put('cart', $cart);

        return redirect()->back();
    }

    /**
     * Hapus Item
     */
    public function remove($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {

            unset($cart[$id]);

        }

        session()->put('cart', $cart);

        return redirect()->back();
    }

    /**
     * Kosongkan Keranjang
     */
    public function clear()
    {
        session()->forget('cart');

        return redirect()->back();
    }
}