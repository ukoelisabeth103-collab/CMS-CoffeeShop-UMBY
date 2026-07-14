<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Menampilkan halaman kontak (Contact Us)
     */
    public function index()
    {
        // Mengarah ke file resources/views/front/contact.blade.php
        return view('front.contact');
    }

    /**
     * Menangani kiriman pesan dari form kontak
     */
    public function sendMessage(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email',
            'pesan' => 'required|string',
        ]);

        // Logika tambahan (misal simpan ke db atau kirim email) bisa ditaruh di sini
        
        return redirect()->back()->with('success', 'Pesan Anda berhasil dikirim!');
    }
}