<?php

namespace App\Models;

class Author
{
    public static function all()
    {
        return [
            ['id' => 1, 'nama' => 'Tere Liye'],
            ['id' => 2, 'nama' => 'Dee Lestari'],
            ['id' => 3, 'nama' => 'Andrea Hirata'],
            ['id' => 4, 'nama' => 'Pramoedya Ananta Toer'],
            ['id' => 5, 'nama' => 'Fiersa Besari'],
        ];
    }
}