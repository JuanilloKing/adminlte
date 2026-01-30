<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Pedido>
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
            'numero_pedido' => $this->faker->unique()->numerify('PED-#####'),
            'fecha' => $this->faker->dateTimeBetween('-2 months', 'now'),
            'total' => $this->faker->randomFloat(2, 100, 5000),
            'estado' => $this->faker->randomElement(['Pendiente', 'Pagado', 'Cancelado']),
            'notas' => $this->faker->optional()->sentence(),
        ];
    }
}
