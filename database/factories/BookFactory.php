<?php

namespace Database\Factories; // <--- Tem que ser exatamente assim

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Book; // <--- Importante

class BookFactory extends Factory // <--- Tem que ser BookFactory (Maiúsculo)
{
    protected $model = Book::class; // <--- Força a ligação inversa também

    public function definition(): array
    {
        return [
            'user_id' => \App\Models\User::factory(),
            'title' => fake()->sentence(3),
            'description' => fake()->paragraph(),
            'price' => fake()->randomFloat(2, 10, 100),
            'cover_image' => null,
            'type' => fake()->randomElement(['physical', 'digital']),
            'stock_quantity' => fake()->numberBetween(0, 50),
        ];
    }
}