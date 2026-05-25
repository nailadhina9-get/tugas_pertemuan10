<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Kategori::create([
            'nama_kategori' => 'Programming',
            'deskripsi' => 'Kategori buku programming',
            'icon' => 'code-slash',
            'warna' => 'primary'
        ]);

        \App\Models\Kategori::create([
            'nama_kategori' => 'Database',
            'deskripsi' => 'Kategori buku database',
            'icon' => 'database',
            'warna' => 'success'
        ]);

        \App\Models\Kategori::create([
            'nama_kategori' => 'Web Design',
            'deskripsi' => 'Kategori buku web design',
            'icon' => 'palette',
            'warna' => 'info'
        ]);

        \App\Models\Kategori::create([
            'nama_kategori' => 'Networking',
            'deskripsi' => 'Kategori buku networking',
            'icon' => 'wifi',
            'warna' => 'warning'
        ]);

        \App\Models\Kategori::create([
            'nama_kategori' => 'Data Science',
            'deskripsi' => 'Kategori buku data science',
            'icon' => 'graph-up',
            'warna' => 'danger'
        ]);
    }
}