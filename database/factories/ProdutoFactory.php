<?php

namespace Database\Factories;

use App\Models\Produto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Produto>
 */
class ProdutoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nome' => $this->faker->word(),
            'marca' => $this->faker->company(),
            'descricao' => $this->faker->sentence(),
            'preco' => $this->faker->randomFloat(2, 10, 500),
            'estoque' => $this->faker->numberBetween(0, 100),
            'categoria' => $this->faker->randomElement(['Perfume', 'Loção', 'Desodorante', 'Kit']),
            'imagem' => $this->faker->imageUrl(400, 400, 'products', true),
            
        ];
    }
}
