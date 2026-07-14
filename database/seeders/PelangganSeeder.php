<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pelanggan;

class PelangganSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama' => 'Budi Santoso',
                'email' => 'budi@gmail.com',
                'telepon' => '081234567890',
                'alamat' => 'Cirebon',
            ],
            [
                'nama' => 'Siti Rahma',
                'email' => 'siti@gmail.com',
                'telepon' => '081298765432',
                'alamat' => 'Bandung',
            ],
            [
                'nama' => 'Andi Wijaya',
                'email' => 'andi@gmail.com',
                'telepon' => '081377788899',
                'alamat' => 'Jakarta',
            ],
            [
                'nama' => 'Dewi Lestari',
                'email' => 'dewi@gmail.com',
                'telepon' => '081355566677',
                'alamat' => 'Semarang',
            ],
            [
                'nama' => 'Rudi Hartono',
                'email' => 'rudi@gmail.com',
                'telepon' => '081322233344',
                'alamat' => 'Surabaya',
            ],
        ];

        foreach ($data as $pelanggan) {
            Pelanggan::create($pelanggan);
        }
    }
}