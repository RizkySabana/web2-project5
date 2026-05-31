<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            KondisiSeeder::class,   // kondisi dulu sebelum kategori
            KategoriSeeder::class,
        ]);
    }
}