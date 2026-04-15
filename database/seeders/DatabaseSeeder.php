<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Buku;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::factory()->admin()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);

        // Create regular users
        User::factory()->user()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);

        User::factory()->user()->count(5)->create();

        // sample buku data
        $books = [
            ['judul' => 'Belajar Laravel', 'penulis' => 'Andi', 'penerbit' => 'TechPress', 'tahun' => 2022, 'stok' => 5],
            ['judul' => 'Pemrograman PHP', 'penulis' => 'Budi', 'penerbit' => 'CodeHouse', 'tahun' => 2020, 'stok' => 3],
            ['judul' => 'Algoritma & Struktur Data', 'penulis' => 'Citra', 'penerbit' => 'EduBooks', 'tahun' => 2019, 'stok' => 4],
            ['judul' => 'Desain Database', 'penulis' => 'Dewi', 'penerbit' => 'DBPress', 'tahun' => 2021, 'stok' => 2],
            ['judul' => 'Pemrograman Berorientasi Objek', 'penulis' => 'Eko', 'penerbit' => 'ProgPub', 'tahun' => 2018, 'stok' => 6],
        ];

        foreach ($books as $b) {
            Buku::create($b);
        }
    }
}
