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
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            
            // Chave Estrangeira: O livro pertence a um Usuário (Autor)
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            // Chave Estrangeira: O livro pertence a uma Categoria (opcional por enquanto, mas recomendado)
            // $table->foreignId('category_id')->nullable()->constrained()->onDelete('set null');

            $table->string('title');
            $table->text('description');
            $table->decimal('price', 10, 2); // Preço com 2 casas decimais (10,2)
            $table->string('cover_image')->nullable(); // Caminho da imagem
            
            // Tipo: Físico ou Digital
            $table->enum('type', ['physical', 'digital']);
            
            // Se for digital, onde está o arquivo?
            $table->string('file_path')->nullable();
            
            // Se for físico, quantos tem no estoque?
            $table->integer('stock_quantity')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
