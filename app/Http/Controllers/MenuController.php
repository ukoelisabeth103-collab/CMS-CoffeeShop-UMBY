<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Kategori; 
use Illuminate\Support\Facades\File;

class MenuController extends Controller
{
    // =========================================================
    // SECTION: FRONTEND (Kebutuhan Pengunjung / Pelanggan)
    // =========================================================

    /**
     * Menampilkan Halaman Utama / Beranda Depan (Home)
     */
    public function index()
    {
        $menus = Menu::orderBy('ID', 'asc')->take(4)->get();
        return view('front.home', compact('menus'));
    }

    /**
     * Menampilkan Halaman Semua Menu + Fitur Pencarian & Paginasi
     */
    public function allMenu(Request $request)
    {
        $query = Menu::query();

        if ($request->has('search') && $request->search != '') {
            $query->where('NAMA_MENU', 'LIKE', '%' . $request->search . '%');
        }

        $menus = $query->orderBy('ID', 'asc')->paginate(9);
        return view('front.menu', compact('menus'));
    }

    /**
     * Fitur Menambahkan Item ke dalam Session Keranjang (Cart)
     */
    public function addToCart($id)
    {
        $menu = Menu::findOrFail($id);
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['qty']++;
        } else {
            $cart[$id] = [
                'id'        => $menu->attributesToArray()['ID'] ?? $menu->ID,
                'nama_menu' => $menu->NAMA_MENU,
                'harga'     => $menu->HARGA,
                'gambar'    => $menu->GAMBAR,
                'qty'       => 1
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Menu berhasil ditambahkan ke keranjang.');
    }


    // =========================================================
    // SECTION: BACKEND ADMIN (Kebutuhan Manajemen Menu CRUD)
    // =========================================================

    /**
     * Menampilkan halaman daftar menu di dashboard admin (Indeks Admin)
     */
    public function adminIndex()
    {
        // Menggunakan nama method adminIndex karena di routes didefinisikan manual
        $menus = Menu::with('kategori')->orderBy('ID', 'desc')->paginate(10);
        return view('admin.menu.index', compact('menus'));
    }

    /**
     * Menampilkan form untuk menambah menu baru
     */
    public function create()
    {
        $kategoris = Kategori::orderBy('NAMA_KATEGORI', 'asc')->get();
        return view('admin.menu.create', compact('kategoris'));
    }

    /**
     * Menyimpan data menu baru dari form admin ke database Oracle
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_menu'   => 'required|string|max:255',
            'kategori_id' => 'required|integer',
            'harga'       => 'required|numeric|min:0',
            'deskripsi'   => 'required|string',
            'gambar'      => 'required|image|mimes:jpeg,png,jpg|max:2048', 
            'status'      => 'required|string|max:20' 
        ]);

        $namaGambar = null;
        if ($request->hasFile('gambar')) {
            $namaGambar = time() . '.' . $request->gambar->extension();
            $request->gambar->move(public_path('images'), $namaGambar);
        }

        Menu::create([
            'NAMA_MENU'   => $request->nama_menu,
            'KATEGORI_ID' => $request->kategori_id,
            'HARGA'       => $request->harga,
            'DESKRIPSI'   => $request->deskripsi,
            'GAMBAR'      => $namaGambar,
            'STATUS'      => $request->status,
        ]);

        return redirect()->route('menu.index')->with('success', 'Menu kopi baru berhasil ditambahkan!');
    }

    /**
     * Menampilkan detail menu kopi (Sisi Admin)
     */
    public function show($id)
    {
        $menu = Menu::with('kategori')->findOrFail($id);
        return view('admin.menu.show', compact('menu'));
    }

    /**
     * Menampilkan halaman edit form menu kopi
     */
    public function edit($id)
    {
        $menu = Menu::findOrFail($id);
        $kategoris = Kategori::orderBy('NAMA_KATEGORI', 'asc')->get();
        
        return view('admin.menu.edit', compact('menu', 'kategoris'));
    }

    /**
     * Memperbarui data menu kopi di database Oracle
     */
    public function update(Request $request, $id)
    {
        $menu = Menu::findOrFail($id);

        $request->validate([
            'nama_menu'   => 'required|string|max:255',
            'kategori_id' => 'required|integer',
            'harga'       => 'required|numeric|min:0',
            'deskripsi'   => 'required|string',
            'gambar'      => 'nullable|image|mimes:jpeg,png,jpg|max:2048', 
            'status'      => 'required|string|max:20'
        ]);

        $namaGambar = $menu->GAMBAR;

        // Jika admin mengunggah gambar baru, ganti gambar lama
        if ($request->hasFile('gambar')) {
            // Hapus fisik gambar lama jika ada di public/images
            if ($menu->GAMBAR && File::exists(public_path('images/' . $menu->GAMBAR))) {
                File::delete(public_path('images/' . $menu->GAMBAR));
            }

            $namaGambar = time() . '.' . $request->gambar->extension();
            $request->gambar->move(public_path('images'), $namaGambar);
        }

        $menu->update([
            'NAMA_MENU'   => $request->nama_menu,
            'KATEGORI_ID' => $request->kategori_id,
            'HARGA'       => $request->harga,
            'DESKRIPSI'   => $request->deskripsi,
            'GAMBAR'      => $namaGambar,
            'STATUS'      => $request->status,
        ]);

        return redirect()->route('menu.index')->with('success', 'Data menu kopi berhasil diperbarui.');
    }

    /**
     * Menghapus menu kopi dari database Oracle
     */
    public function destroy($id)
    {
        $menu = Menu::findOrFail($id);

        // Hapus file gambar yang tersimpan di server
        if ($menu->GAMBAR && File::exists(public_path('images/' . $menu->GAMBAR))) {
            File::delete(public_path('images/' . $menu->GAMBAR));
        }

        $menu->delete();

        return redirect()->route('menu.index')->with('success', 'Menu kopi berhasil dihapus dari database.');
    }
}