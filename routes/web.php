<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;

/*
|--------------------------------------------------------------------------
| ROTAS PÚBLICAS (Abertas para todos)
|--------------------------------------------------------------------------
*/
Route::get('/', [BookController::class, 'index'])->name('home');
Route::get('/livros/{book}', [BookController::class, 'show'])->name('books.show');
Route::get('/autor/{id}', [AuthorController::class, 'show'])->name('authors.profile');
Route::get('/livros', [BookController::class, 'index'])->name('books.index');

/*
|--------------------------------------------------------------------------
| ROTAS PROTEGIDAS (Apenas Logado)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // --- ÁREA DE VENDAS (Leitores e Autores acessam) ---
    Route::get('/meus-pedidos', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/comprar/{book}', [OrderController::class, 'create'])->name('orders.checkout');
    Route::post('/comprar', [OrderController::class, 'store'])->name('orders.store');

    // --- ÁREA DE GESTÃO (EXCLUSIVA PARA AUTORES) ---
    // Aqui aplicamos o middleware 'author' que criamos.
    // Se não for autor, o sistema chuta para fora.
    Route::middleware(['author'])->group(function () {
        
        // Dashboard (Painel com os livros do autor)
        Route::get('/dashboard', function () {
            $myBooks = Illuminate\Support\Facades\Auth::user()->books;
            return view('dashboard', compact('myBooks'));
        })->name('dashboard');

        // Gestão de Livros
        Route::get('/painel/novo-livro', [BookController::class, 'create'])->name('books.create');
        Route::post('/painel/livros', [BookController::class, 'store'])->name('books.store');
        Route::get('/painel/livros/{id}/editar', [BookController::class, 'edit'])->name('books.edit');
        Route::put('/painel/livros/{id}', [BookController::class, 'update'])->name('books.update');
        Route::delete('/painel/livros/{id}', [BookController::class, 'destroy'])->name('books.destroy');

        // Gestão de Categorias
        Route::resource('/painel/categorias', CategoryController::class)->names([
            'index' => 'categories.index',
            'create' => 'categories.create',
            'store' => 'categories.store',
            'show' => 'categories.show',
            'edit' => 'categories.edit',
            'update' => 'categories.update',
            'destroy' => 'categories.destroy',
        ]);
    });

    // --- PERFIL (Qualquer usuário pode editar sua senha) ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';