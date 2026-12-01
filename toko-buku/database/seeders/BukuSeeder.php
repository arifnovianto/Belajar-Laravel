<?php

namespace Database\Seeders;

use App\Models\Buku;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        Buku::create(['judul' => 'Laravel untuk Pemula',   'pengarang' => 'Budi Santoso', 'harga' => 85000,  'stok' => 10]);
        Buku::create(['judul' => 'PHP Modern',             'pengarang' => 'Arif Novianto','harga' => 75000,  'stok' => 5]);
        Buku::create(['judul' => 'Belajar Database',       'pengarang' => 'Citra Dewi',   'harga' => 95000,  'stok' => 8]);
        Buku::create(['judul' => 'JavaScript Dasar',       'pengarang' => 'Dodi Pratama', 'harga' => 70000,  'stok' => 15]);
    }
}
