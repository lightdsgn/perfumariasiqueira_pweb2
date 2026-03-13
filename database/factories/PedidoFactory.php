<?php

namespace Database\Factories;

use App\Models\Pedido;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pedido>
 */
class PedidoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'cliente_id' => $this->faker->randomElement([1, 2, 3, 4, 5]),
            'data_pedido' => $this->faker->date(),
            'valor_total' => $this->faker->randomFloat(2, 10, 1000),    
            'status' => $this->faker->randomElement(['Pendente', 'Pago','Enviado', 'Entregue', 'Cancelado']),

        ];
    }
}
