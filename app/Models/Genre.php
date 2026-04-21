<?php

namespace App\Models;

class Genre
{
    public static function all()
    {
        return [
            ['id' => 1, 'nama' => 'Sci-Fi'],
            ['id' => 2, 'nama' => 'Horror'],
            ['id' => 3, 'nama' => 'Romance'],
            ['id' => 4, 'nama' => 'Adventure'],
            ['id' => 5, 'nama' => 'Mystery'],
        ];
    }
}