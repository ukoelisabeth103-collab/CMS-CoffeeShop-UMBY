<?php

namespace App\Models;

use Yajra\Oci8\Eloquent\OracleEloquent as Model;

class Pelanggan extends Model
{
    protected $connection = 'oracle';

    protected $table = 'PELANGGAN';

    protected $primaryKey = 'ID';

    public $incrementing = true;

    protected $keyType = 'int';

    public $timestamps = true;

    const CREATED_AT = 'CREATED_AT';
    const UPDATED_AT = 'UPDATED_AT';

    protected $guarded = [];

    public function pesanan()
{
    return $this->hasMany(
        Pesanan::class,
        'pelanggan_id',
        'id'
    );
}
}