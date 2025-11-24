<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::all();
        return view('books.index', compact('books'));
    }

    public function show(string $id)
    {
        $book = Book::findOrFail($id);
        return view('books.show', compact('book'));
    }

    public function create()
    {
        return view('books.create');
    }

    public function store(Request $request)
    {
        // 1. Validação
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'type' => 'required|in:physical,digital',
            'cover_image' => 'nullable|image|max:2048',
            'file_path' => 'required_if:type,digital|file|mimes:pdf,epub|max:10240',
            'stock_quantity' => 'nullable|integer|min:0',
        ]);

        // 2. Uploads
        $coverPath = null;
        if ($request->hasFile('cover_image')) {
            $coverPath = $request->file('cover_image')->store('covers', 'public');
        }

        $filePath = null;
        if ($request->hasFile('file_path')) {
            $filePath = $request->file('file_path')->store('books_files', 'public');
        }

        // 3. Salvar Manualmente (Garante que o user_id seja salvo)
        $book = new Book();
        $book->user_id = Auth::id(); // <--- O PULO DO GATO
        $book->title = $request->title;
        $book->description = $request->description;
        $book->price = $request->price;
        $book->type = $request->type;
        $book->stock_quantity = $request->stock_quantity ?? 0;
        $book->cover_image = $coverPath;
        $book->file_path = $filePath;
        
        $book->save();

        return redirect()->route('books.index')->with('success', 'Livro cadastrado com sucesso!');
    }

    public function edit(string $id)
    {
        $book = Book::findOrFail($id);
        if ($book->user_id !== Auth::id()) {
            return redirect()->route('books.index')->with('error', 'Sem permissão.');
        }
        return view('books.edit', compact('book'));
    }

    public function update(Request $request, string $id)
    {
        $book = Book::findOrFail($id);
        if ($book->user_id !== Auth::id()) { abort(403); }

        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'price' => 'required',
        ]);

        $book->title = $request->title;
        $book->description = $request->description;
        $book->price = $request->price;
        
        if ($request->has('stock_quantity')) {
            $book->stock_quantity = $request->stock_quantity;
        }

        if ($request->hasFile('cover_image')) {
            $book->cover_image = $request->file('cover_image')->store('covers', 'public');
        }

        $book->save();

        return redirect()->route('books.index')->with('success', 'Atualizado!');
    }

    public function destroy(string $id)
    {
        $book = Book::findOrFail($id);
        if ($book->user_id !== Auth::id()) { abort(403); }
        $book->delete();
        return redirect()->route('books.index')->with('success', 'Removido.');
    }
}