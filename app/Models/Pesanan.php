<?php

namespace App\Models;

use Yajra\Oci8\Eloquent\OracleEloquent as Model;

class Pesanan extends Model
{
    // Koneksi ke database Oracle sesuai config/database.php
    protected $connection = 'oracle';

    // Nama tabel di database Oracle
    protected $table = 'PESANAN';

    // Primary Key tabel
    protected $primaryKey = 'ID';

    // Set true jika ID auto-increment menggunakan sequence & trigger
    public $incrementing = true;

    protected $keyType = 'int';

    public $timestamps = true;

    // Menentukan nama kolom timestamp dalam huruf kapital sesuai standar Oracle Anda
    const CREATED_AT = 'CREATED_AT';
    const UPDATED_AT = 'UPDATED_AT';

    // Kolom-kolom yang diizinkan untuk pengisian massal (Mass Assignment)
    protected $fillable = [
        'PELANGGAN_ID',
        'KODE_PESANAN',
        'TANGGAL_PESANAN',
        'TOTAL_HARGA',
        'STATUS',
        'METODE_PEMBAYARAN'
    ];

    // Konversi tipe data kolom saat diakses oleh Eloquent
    protected $casts = [
        'ID'              => 'integer',
        'PELANGGAN_ID'    => 'integer',
        'TANGGAL_PESANAN' => 'datetime',
        'TOTAL_HARGA'     => 'decimal:2'
    ];

    /**
     * Relasi ke model Pelanggan (Many-to-One)
     *Pastikan menggunakan nama kolom KAPITAL agar sesuai dengan skema Oracle
     */
    public function pelanggan()
    {
        return $this->belongsTo(
            Pelanggan::class,
            'PELANGGAN_ID', // Foreign key di tabel PESANAN
            'ID'           // Local key di tabel PELANGGAN
        );
    }

    /**
     * Relasi ke model DetailPesanan (One-to-Many)
     * Pastikan menggunakan nama kolom KAPITAL agar sesuai dengan skema Oracle
     */
    public function detail()
    {
        return $this->hasMany(
            DetailPesanan::class,
            'PESANAN_ID', // Foreign key di tabel DETAIL_PESANAN
            'ID'          // Local key di tabel PESANAN
        );  
    }

    /**
     * Accessor Pembantu untuk mengambil data pelanggan secara instan
     * Diperbaiki menggunakan variabel uppercase $this->PELANGGAN_ID
     */
    public function getPelangganDataAttribute()
    {
        if (!$this->PELANGGAN_ID) {
            return null;
        }
        return Pelanggan::find($this->PELANGGAN_ID);
    }
}