<?php

namespace App\Models;

use Yajra\Oci8\Eloquent\OracleEloquent as Model;

class Menu extends Model
{
    protected $connection = 'oracle';

    protected $table = 'MENUS';

    protected $primaryKey = 'ID';

    public $timestamps = true;

    const CREATED_AT = 'CREATED_AT';
    const UPDATED_AT = 'UPDATED_AT';

    protected $fillable = [
        'NAMA_MENU',
        'KATEGORI_ID',
        'HARGA',
        'DESKRIPSI',
        'GAMBAR',
        'STATUS'
    ];

    protected $casts = [
        'ID' => 'integer',
        'KATEGORI_ID' => 'integer',
        'HARGA' => 'decimal:2',
        'CREATED_AT' => 'datetime',
        'UPDATED_AT' => 'datetime',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'KATEGORI_ID', 'ID');
    }

    public function detailPesanan()
    {
        return $this->hasMany(DetailPesanan::class, 'MENU_ID', 'ID');
    }
}