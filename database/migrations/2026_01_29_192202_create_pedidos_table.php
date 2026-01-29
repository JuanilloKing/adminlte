<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
{
    Schema::create('pedidos', function (Blueprint $table) {
        $table->id();
        // Relación con clientes (Asegúrate de que la tabla 'clientes' exista)
        $table->foreignId('cliente_id')->constrained('clientes')->onDelete('cascade');
        $table->string('numero_pedido')->unique();
        $table->date('fecha');
        $table->decimal('total', 10, 2);
        $table->enum('estado', ['Pendiente', 'Pagado', 'Cancelado'])->default('Pendiente');
        $table->text('notas')->nullable();
        $table->softDeletes();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};
