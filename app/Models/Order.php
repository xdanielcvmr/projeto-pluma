<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'total_price',
        'status',         // pending, paid, canceled
        'payment_method', // pix, card
    ];

    // Relação: O pedido pertence a um Usuário
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relação: O pedido tem muitos itens
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}