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
    public function run(): void
    {
        Book::create([
            'name' => 'Bumi',
            'description' => 'Mengisahkan petualangan Raib, seorang remaja perempuan yang bisa menghilang, di dunia paralel yang penuh dengan teknologi canggih dan kekuatan magis.',
        ]);

        Book::create([
            'name' => 'Laskar Pelangi',
            'description' => 'Cerita inspiratif tentang perjuangan sepuluh anak di Belitung dalam menempuh pendidikan di sekolah yang sangat sederhana namun penuh semangat.',
        ]);

        Book::create([
            'name' => 'The Alchemist',
            'description' => 'Sebuah fabel tentang Santiago, seorang anak gembala Spanyol yang melakukan perjalanan jauh ke Mesir demi mengejar mimpi dan mencari harta karun.',
        ]);

        Book::create([
            'name' => 'Laut Bercerita',
            'description' => 'Novel sejarah yang mengisahkan perjuangan aktivis mahasiswa di era Orde Baru serta kepedihan keluarga yang kehilangan orang tercinta karena penghilangan paksa.',
        ]);

        Book::create([
            'name' => 'Atomic Habits',
            'description' => 'Buku non-fiksi yang menjelaskan bagaimana perubahan kecil (1%) setiap hari dapat membentuk kebiasaan baik dan memberikan dampak besar dalam hidup.',
        ]);
    }
}
