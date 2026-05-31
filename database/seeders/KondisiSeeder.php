<?php
namespace Database\Seeders;

use App\Models\Kondisi;
use Illuminate\Database\Seeder;

class KondisiSeeder extends Seeder
{
    public function run(): void
    {
        $data = ['Baik', 'Rusak Ringan', 'Rusak Berat'];

        foreach ($data as $nama) {
            Kondisi::updateOrCreate(['nama' => $nama]);
        }
    }
}