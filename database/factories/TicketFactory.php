<?php

namespace Database\Factories;

use App\Models\Cliente;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Ticket>
 */
class TicketFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'numero_factura' => 'FACT-' . $this->faker->unique()->numerify('######'),
            'cliente_id' => Cliente::inRandomOrder()->first()?->id ?? Cliente::factory(),
            'fecha' => $this->faker->dateTime(),
            'total' => $this->faker->randomFloat(2, 100, 5000),
            'estado' => $this->faker->randomElement(['Pagada', 'Pendiente', 'Cancelada']),
        ];
    }
}
