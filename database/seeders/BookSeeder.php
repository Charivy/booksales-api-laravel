<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void{
        Book::create([
            'title' => 'Bumi',
            'description' => 'Mengisahkan petualangan Raib, seorang remaja perempuan yang bisa menghilang...',
            'price' => 95000,
            'stock' => 10,
            'cover_photo' => 'bumi.jpg',
            'genre_id' => 1, // Pastikan id genre ini sudah ada di tabel genres
            'author_id' => 1 // Pastikan id author ini sudah ada di tabel authors
        ]);

        Book::create([
            'title' => 'Laskar Pelangi',
            'description' => 'Cerita inspiratif tentang perjuangan sepuluh anak di Belitung...',
            'price' => 85000,
            'stock' => 15,
            'cover_photo' => 'laskar_pelangi.jpg',
            'genre_id' => 2,
            'author_id' => 2
        ]);

        Book::create([
            'title' => 'The Alchemist',
            'description' => 'Sebuah fabel tentang Santiago, seorang anak gembala Spanyol...',
            'price' => 75000,
            'stock' => 5,
            'cover_photo' => 'alchemist.jpg',
            'genre_id' => 1,
            'author_id' => 3
        ]);

        Book::create([
            'title' => 'Laut Bercerita',
            'description' => 'Novel sejarah yang mengisahkan perjuangan aktivis mahasiswa...',
            'price' => 110000,
            'stock' => 8,
            'cover_photo' => 'laut_bercerita.jpg',
            'genre_id' => 2,
            'author_id' => 4
        ]);

        Book::create([
            'title' => 'Atomic Habits',
            'description' => 'Buku non-fiksi yang menjelaskan bagaimana perubahan kecil...',
            'price' => 125000,
            'stock' => 20,
            'cover_photo' => 'atomic_habits.jpg',
            'genre_id' => 3,
            'author_id' => 5
        ]);
    }
}