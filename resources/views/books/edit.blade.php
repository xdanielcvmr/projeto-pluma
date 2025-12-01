<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Livro - Pluma</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 via-purple-50 to-indigo-50 min-h-screen font-sans text-gray-800">
    <div class="max-w-4xl mx-auto py-12 px-4">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-4xl font-bold text-gray-800 mb-2 bg-gradient-to-r from-purple-600 to-indigo-600 bg-clip-text text-transparent">
                        Editar Obra
                    </h1>
                    <p class="text-gray-600">Atualize as informações da sua obra</p>
                </div>
                <a href="/dashboard" class="text-gray-600 hover:text-purple-600 font-medium transition-colors flex items-center space-x-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    <span>Voltar</span>
                </a>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-xl p-8 md:p-12 border border-gray-100">
            <form action="{{ route('books.update', $book->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Título -->
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Título <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="title" value="{{ $book->title }}" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200">
                </div>

                <!-- Sinopse -->
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Sinopse <span class="text-red-500">*</span>
                    </label>
                    <textarea name="description" rows="6" required
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200 resize-none">{{ $book->description }}</textarea>
                </div>

                <!-- Preço e Estoque -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Preço (R$) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="price" step="0.01" value="{{ $book->price }}" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Quantidade em Estoque
                        </label>
                        <input type="number" name="stock_quantity" value="{{ $book->stock_quantity }}" min="0"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200">
                        <p class="text-xs text-gray-500 mt-2">Relevante apenas para livros físicos</p>
                    </div>
                </div>

                <!-- Capa -->
                <div class="mb-8">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Trocar Capa (Opcional)
                    </label>
                    @if($book->cover_image)
                        <div class="mb-4 p-4 bg-gray-50 rounded-lg">
                            <p class="text-sm text-gray-600 mb-2">Capa atual:</p>
                            <img src="{{ $book->cover_image_url }}" class="h-32 w-auto rounded-lg shadow-md">
                        </div>
                    @endif
                    <input type="file" name="cover_image" accept="image/*"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200">
                </div>

                <!-- Botão Salvar -->
                <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200 mb-8">
                    <a href="/dashboard" class="px-6 py-3 text-gray-600 hover:text-gray-800 font-semibold rounded-lg transition-colors">
                        Cancelar
                    </a>
                    <button type="submit" class="bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-semibold py-3 px-8 rounded-xl shadow-lg hover:shadow-xl transition-all duration-200">
                        Salvar Alterações
                    </button>
                </div>
            </form>

            <!-- Zona de Perigo -->
            <div class="pt-8 border-t-2 border-red-200 bg-red-50 rounded-lg p-6">
                <div class="flex items-center space-x-2 mb-4">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                    <h3 class="text-red-600 font-bold text-lg">Zona de Perigo</h3>
                </div>
                <p class="text-sm text-gray-600 mb-4">Uma vez excluída, esta obra não poderá ser recuperada. Esta ação é permanente.</p>
                <form action="{{ route('books.destroy', $book->id) }}" method="POST" onsubmit="return confirm('Tem certeza? Essa ação não pode ser desfeita.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-semibold py-2 px-6 rounded-lg transition-colors duration-200">
                        Excluir esta obra permanentemente
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
