<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BooksSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('books')->insert([

            [
                'title' => 'Libro 1',
                'description' => 'Descripcion libro 1',
                'author_id' => 1,
                'editorial_id' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ],

            [
                'title' => 'Libro 2',
                'description' => 'Descripcion libro 2',
                'author_id' => 2,
                'editorial_id' => 2,
                'created_at' => now(),
                'updated_at' => now()
            ],

            [
                'title' => 'Libro 3',
                'description' => 'Descripcion libro 3',
                'author_id' => 3,
                'editorial_id' => 3,
                'created_at' => now(),
                'updated_at' => now()
            ],

            [
                'title' => 'Libro 4',
                'description' => 'Descripcion libro 4',
                'author_id' => 4,
                'editorial_id' => 4,
                'created_at' => now(),
                'updated_at' => now()
            ],

            [
                'title' => 'Libro 5',
                'description' => 'Descripcion libro 5',
                'author_id' => 5,
                'editorial_id' => 5,
                'created_at' => now(),
                'updated_at' => now()
            ],

            [
                'title' => 'Libro 6',
                'description' => 'Descripcion libro 6',
                'author_id' => 6,
                'editorial_id' => 6,
                'created_at' => now(),
                'updated_at' => now()
            ],

            [
                'title' => 'Libro 7',
                'description' => 'Descripcion libro 7',
                'author_id' => 7,
                'editorial_id' => 7,
                'created_at' => now(),
                'updated_at' => now()
            ],

            [
                'title' => 'Libro 8',
                'description' => 'Descripcion libro 8',
                'author_id' => 8,
                'editorial_id' => 8,
                'created_at' => now(),
                'updated_at' => now()
            ],

            [
                'title' => 'Libro 9',
                'description' => 'Descripcion libro 9',
                'author_id' => 9,
                'editorial_id' => 9,
                'created_at' => now(),
                'updated_at' => now()
            ],

            [
                'title' => 'Libro 10',
                'description' => 'Descripcion libro 10',
                'author_id' => 10,
                'editorial_id' => 10,
                'created_at' => now(),
                'updated_at' => now()
            ],

        ]);
    }
}
