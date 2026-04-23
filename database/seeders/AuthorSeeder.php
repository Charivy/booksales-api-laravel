<?php

namespace Database\Seeders;

use App\Models\Author;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AuthorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Author::create([
            'name' => 'Tere Liye',
            'bio' => 'Penulis produktif asal Indonesia yang dikenal dengan gaya bahasa yang menyentuh dan genre yang sangat beragam, mulai dari drama keluarga hingga fantasi petualangan dunia paralel.',
        ]);

        Author::create([
            'name' => 'J.K. Rowling',
            'bio' => 'Penulis asal Inggris yang mendunia lewat seri Harry Potter. Ia dianggap sebagai salah satu penulis tersukses di dunia yang berhasil membangkitkan minat baca anak-anak secara global.',
        ]);

        Author::create([
            'name' => 'Haruki Murakami',
            'bio' => 'Sastrawan ternama dari Jepang yang terkenal dengan gaya penulisan surrealisme dan magical realism. Karya-karyanya sering mengeksplorasi tema kesepian dan alam bawah sadar.',
        ]);

        Author::create([
            'name' => 'Dee Lestari',
            'bio' => 'Penyanyi sekaligus penulis asal Indonesia yang mempopulerkan seri Supernova. Ia dikenal memiliki riset yang mendalam dalam setiap bukunya, menggabungkan sains, spiritualitas, dan seni.',
        ]);

        Author::create([
            'name' => 'Agatha Christie',
            'bio' => 'Dikenal sebagai "Ratu Misteri", ia adalah penulis fiksi detektif paling legendaris. Dua karakternya yang paling ikonik adalah Hercule Poirot dan Miss Marple.',
        ]);
    }
}
