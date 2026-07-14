<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Yajra\Oci8\Eloquent\OracleEloquent as Model;

class Kategori extends Model
{
    use HasFactory;
    protected $connection = 'oracle';

    protected $table = 'KATEGORI';

    protected $primaryKey = 'ID';

    public $incrementing = true;

    protected $keyType = 'int';

    public $timestamps = true;

    const CREATED_AT = 'CREATED_AT';
    const UPDATED_AT = 'UPDATED_AT';

    protected $fillable = [
        'NAMA_KATEGORI'
    ];

    public function menu()
    {
        return $this->hasMany(Menu::class, 'KATEGORI_ID', 'ID');
    }
}