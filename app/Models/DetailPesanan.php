<?php

namespace App\Models;

use Yajra\Oci8\Eloquent\OracleEloquent as Model;

class DetailPesanan extends Model
{
    protected $connection = 'oracle';

    protected $table = 'DETAIL_PESANAN';

    protected $primaryKey = 'ID';

    public $timestamps = true;

    const CREATED_AT = 'CREATED_AT';
    const UPDATED_AT = 'UPDATED_AT';

    protected $fillable = [
        'PESANAN_ID',
        'MENU_ID',
        'JUMLAH',
        'HARGA',
        'SUBTOTAL'
    ];

    protected $casts = [
        'HARGA' => 'decimal:2',
        'SUBTOTAL' => 'decimal:2'
    ];

    public function pesanan()
{
    return $this->belongsTo(
        Pesanan::class,
        'pesanan_id',
        'id'
    );
}

public function menu()
{
    return $this->belongsTo(
        Menu::class,
        'menu_id',
        'id'
    );
}
}