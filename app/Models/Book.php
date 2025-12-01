<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Book extends Model
{
    use HasFactory;

    // OPÇÃO NUCLEAR: O array vazio significa "Não proteja nada, deixe passar tudo"
    protected $guarded = [];

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Retorna a URL completa da imagem de capa
     */
    public function getCoverImageUrlAttribute()
    {
        if (empty($this->cover_image)) {
            return null;
        }

        // Verifica se o arquivo existe antes de retornar a URL
        if (!Storage::disk('public')->exists($this->cover_image)) {
            return null;
        }

        // Usa asset() que é mais confiável para URLs públicas
        // Storage::url() pode ter problemas com APP_URL em alguns casos
        return asset('storage/' . $this->cover_image);
    }
}
