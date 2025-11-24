<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    // AQUI ESTAVA O ERRO: removemos o "HasApiTokens"
    use HasFactory, Notifiable;

    /**
     * Os atributos que podem ser preenchidos (mass assignable).
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        // Nossos campos personalizados
        'is_author',
        'biography',
        'pix_key',
    ];

    /**
     * Atributos ocultos (senha, token).
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casts de atributos.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_author' => 'boolean',
    ];

    // --- RELAÇÕES ---

    // Relação: Um usuário (autor) tem muitos livros
    public function books()
    {
        return $this->hasMany(Book::class);
    }

    // Relação: Um usuário (leitor) tem muitos pedidos
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}