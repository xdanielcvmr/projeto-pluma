<?php

namespace Database\Seeders;

use App\Models\User;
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
    // 1. Cria um usuário para VOCÊ testar (Autor)
    \App\Models\User::factory()->create([
        'name' => 'Daniel Autor',
        'email' => 'teste@teste.com',
        'password' => bcrypt('12345678'), // Senha fácil
        'is_author' => true,
    ]);

    // 2. Cria 20 livros aleatórios com autores aleatórios
    \App\Models\Book::factory(20)->create();
}
}
