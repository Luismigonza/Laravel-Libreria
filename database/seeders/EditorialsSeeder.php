<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EditorialsSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('editorials')->insert([
            ['name' => 'Planeta', 'description' => 'Editorial internacional', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Norma', 'description' => 'Editorial colombiana', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Santillana', 'description' => 'Editorial educativa', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Alfaguara', 'description' => 'Editorial literaria', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Anagrama', 'description' => 'Editorial española', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Penguin Random House', 'description' => 'Editorial global', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Tusquets', 'description' => 'Editorial narrativa', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Minotauro', 'description' => 'Editorial ciencia ficción', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Debolsillo', 'description' => 'Editorial económica', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Seix Barral', 'description' => 'Editorial clásica', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
