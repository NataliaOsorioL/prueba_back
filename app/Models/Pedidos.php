<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pedidos extends Model
{
    use HasFactory;

    protected $fillable = [
        'cliente_id',
        'fecha',
        'total',
    ];

   
    public function cliente()
    {
        return $this->belongsTo(Clientes::class, 'cliente_id');
    }

    
    public function detalles()
    {
        return $this->hasMany(PedidosDetalles::class, 'pedido_id');
    }
}