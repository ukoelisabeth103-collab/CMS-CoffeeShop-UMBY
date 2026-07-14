<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    /**
     * Menampilkan seluruh data pelanggan
     */
    public function index()
    {
        // Menggunakan kolom kapital 'ID' untuk sorting, disesuaikan dengan skema Oracle
        // Variabel diubah menjadi $pelanggan (tanpa 's') agar sinkron dengan file view index
        $pelanggan = Pelanggan::orderBy('ID', 'desc')->paginate(10);

        return view('admin.pelanggan.index', compact('pelanggan'));
    }

    /**
     * Form tambah pelanggan
     */
    public function create()
    {
        return view('admin.pelanggan.create');
    }

    /**
     * Simpan pelanggan ke Oracle Database
     */
    public function store(Request $request)
    {
        // 1. Validasi Input Form (Nama field dari form html disarankan tetap huruf kecil)
        $request->validate([
            'nama'     => 'required|max:100',
            'email'    => 'required|email',
            'telepon'  => 'required|max:20',
            'alamat'   => 'required'
        ]);

        // 2. Simpan ke database dengan mapping kolom KAPITAL sesuai $fillable di model
        Pelanggan::create([
            'NAMA'     => $request->nama,
            'EMAIL'    => $request->email,
            'TELEPON'  => $request->telepon,
            'ALAMAT'   => $request->alamat,
        ]);

        return redirect()
            ->route('pelanggan.index')
            ->with('success', 'Pelanggan baru berhasil ditambahkan.');
    }

    /**
     * Detail pelanggan
     * Menggunakan $id secara manual untuk menghindari error Route Model Binding pada Oracle
     */
    public function show($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);

        return view('admin.pelanggan.show', compact('pelanggan'));
    }

    /**
     * Form edit pelanggan
     */
    public function edit($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);

        return view('admin.pelanggan.edit', compact('pelanggan'));
    }

    /**
     * Update data pelanggan di Oracle Database
     */
    public function update(Request $request, $id)
    {
        $pelanggan = Pelanggan::findOrFail($id);

        // 1. Validasi Input Form
        $request->validate([
            'nama'     => 'required|max:100',
            'email'    => 'required|email',
            'telepon'  => 'required|max:20',
            'alamat'   => 'required'
        ]);

        // 2. Update dengan mapping kolom KAPITAL
        $pelanggan->update([
            'NAMA'     => $request->nama,
            'EMAIL'    => $request->email,
            'TELEPON'  => $request->telepon,
            'ALAMAT'   => $request->alamat,
        ]);

        return redirect()
            ->route('pelanggan.index')
            ->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    /**
     * Hapus pelanggan
     */
    public function destroy($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);
        $pelanggan->delete();

        return redirect()
            ->route('pelanggan.index')
            ->with('success', 'Data pelanggan berhasil dihapus.');
    }
}