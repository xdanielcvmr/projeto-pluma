<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    /**
     * MOSTRAR PERFIL: Exibe biografia e lista de livros de um autor específico.
     */
    public function show(string $id)
    {
        // 1. Busca o usuário pelo ID
        $author = User::findOrFail($id);

        // 2. Verifica se ele é realmente um autor (regra de negócio)
        if (!$author->is_author) {
            // Se tentar acessar o perfil de um leitor comum, volta para a home
            return redirect()->route('books.index')->with('error', 'Este usuário não é um autor.');
        }

        // 3. Carrega os livros desse autor para mostrar na tela
        // (O 'load' é mais eficiente que fazer outra consulta)
        $author->load('books');

        return view('authors.profile', compact('author'));
    }
}