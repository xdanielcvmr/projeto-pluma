<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Editar Livro - Pluma</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans text-gray-800">

    <div class="max-w-3xl mx-auto py-10 px-4">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-blue-700">Editar Obra</h1>
            <a href="/dashboard" class="text-gray-500 hover:underline">Cancelar e Voltar</a>
        </div>

        <div class="bg-white p-8 rounded-lg shadow-lg">
            <form action="{{ route('books.update', $book->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT') <!-- Transforma em atualização -->

                <!-- Título -->
                <div class="mb-6">
                    <label class="block font-bold mb-2">Título</label>
                    <input type="text" name="title" value="{{ $book->title }}" required class="w-full border border-gray-300 p-3 rounded focus:outline-none focus:border-blue-500">
                </div>

                <!-- Sinopse -->
                <div class="mb-6">
                    <label class="block font-bold mb-2">Sinopse</label>
                    <textarea name="description" rows="4" required class="w-full border border-gray-300 p-3 rounded focus:outline-none focus:border-blue-500">{{ $book->description }}</textarea>
                </div>

                <!-- Preço e Estoque -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block font-bold mb-2">Preço (R$)</label>
                        <input type="number" name="price" step="0.01" value="{{ $book->price }}" required class="w-full border border-gray-300 p-3 rounded focus:outline-none focus:border-blue-500">
                    </div>
                    
                    <!-- O CAMPO NOVO QUE FALTAVA: ESTOQUE -->
                    <div>
                        <label class="block font-bold mb-2">Quantidade em Estoque</label>
                        <input type="number" name="stock_quantity" value="{{ $book->stock_quantity }}" class="w-full border border-gray-300 p-3 rounded focus:outline-none focus:border-blue-500">
                        <p class="text-xs text-gray-500 mt-1">Relevante apenas para livros físicos.</p>
                    </div>
                </div>

                <!-- Capa -->
                <div class="mb-8">
                    <label class="block font-bold mb-2">Trocar Capa (Opcional)</label>
                    @if($book->cover_image)
                        <div class="mb-2">
                            <p class="text-sm text-gray-500">Capa atual:</p>
                            <img src="{{ asset('storage/' . $book->cover_image) }}" class="h-20 w-auto rounded shadow-sm">
                        </div>
                    @endif
                    <input type="file" name="cover_image" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                </div>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-lg transition text-lg shadow">
                    Salvar Alterações
                </button>
            </form>

            <!-- Zona de Perigo (Excluir) -->
            <div class="mt-10 pt-10 border-t border-gray-200">
                <h3 class="text-red-600 font-bold mb-4">Zona de Perigo</h3>
                <form action="{{ route('books.destroy', $book->id) }}" method="POST" onsubmit="return confirm('Tem certeza? Essa ação não pode ser desfeita.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-600 hover:text-red-800 underline text-sm">
                        Excluir esta obra permanentemente
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>