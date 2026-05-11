<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AuthorsSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('authors')->insert([
            ['name' => 'Gabriel Garcia Marquez', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Mario Vargas Llosa', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Julio Cortazar', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Jorge Luis Borges', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Isabel Allende', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Pablo Neruda', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Carlos Fuentes', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Octavio Paz', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Miguel de Cervantes', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Laura Restrepo', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
