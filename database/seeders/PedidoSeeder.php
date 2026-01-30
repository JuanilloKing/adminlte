<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PedidoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $clientes = \App\Models\Cliente::all();
        
        if ($clientes->isEmpty()) {
            return;
        }

        for ($i = 0; $i < 4; $i++) {
            \App\Models\Pedido::factory()->create([
                'cliente_id' => $clientes->random()->id,
            ]);
        }
    }
}
