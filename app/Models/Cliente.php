<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cliente extends Model
{
    use SoftDeletes;
    /** @use HasFactory<\Database\Factories\ClienteFactory> */
    use HasFactory;

    protected $fillable = [
        'nombre',
        'apellidos',
        'email',
        'telefono',
        'direccion',
        'foto'
    ];

    public $timestamps = true;

    // Relaciones
    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    public function pedidos()
    {
        return $this->hasMany(Pedido::class);
    }
}
