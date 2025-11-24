<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'book_id',
        'price',
        'quantity',
    ];

    // Relação: O item pertence a um Pedido
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Relação: O item se refere a um Livro
    public function book()
    {
        return $this->belongsTo(Book::class);
    }
}