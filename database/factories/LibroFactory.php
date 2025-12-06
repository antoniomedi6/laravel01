<?php

namespace Database\Factories;

use App\Models\Author;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Libro>
 */
class LibroFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $autores = Author::all();
        return [
            //
            'titulo' => fake()->unique()->sentence(3, true),
            'descripcion' => fake()->text(30),
            'editorial' => fake()->randomElement(['Editorial 1', 'Editorial 2', 'Editorial 3']),
            'valoraciones' => fake()->randomElement(['Bueno', 'Regular', 'Malo']),
            'author_id' => fake()->randomElement($autores)
        ];
    }
}