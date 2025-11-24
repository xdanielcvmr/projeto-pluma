<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Nova Categoria - Pluma</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans text-gray-800">
    <div class="min-h-screen flex items-center justify-center px-4">
        <div class="max-w-md w-full bg-white p-8 rounded-lg shadow-lg">
            <h1 class="text-2xl font-bold mb-6 text-gray-800">Nova Categoria</h1>
            
            <!-- ROTA CORRETA: categories.store -->
            <form action="{{ route('categories.store') }}" method="POST">
                @csrf
                
                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Nome da Categoria</label>
                    <input type="text" name="name" required class="w-full border border-gray-300 p-3 rounded focus:outline-none focus:border-blue-500" placeholder="Ex: Ficção Científica">
                    
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-between items-center">
                    <a href="{{ route('categories.index') }}" class="text-gray-500 hover:underline">Cancelar</a>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded transition">
                        Salvar Categoria
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>