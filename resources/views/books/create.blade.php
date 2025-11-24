<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Novo Livro - Pluma</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans text-gray-800">
    <div class="max-w-3xl mx-auto py-10 px-4">
        <h1 class="text-3xl font-bold text-purple-700 mb-6">Publicar Nova Obra</h1>
        
        <div class="bg-white p-8 rounded-lg shadow-lg">
            <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-4">
                    <label class="block font-bold mb-2">Título</label>
                    <input type="text" name="title" required class="w-full border p-3 rounded">
                </div>
                <div class="mb-4">
                    <label class="block font-bold mb-2">Sinopse</label>
                    <textarea name="description" rows="4" required class="w-full border p-3 rounded"></textarea>
                </div>
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block font-bold mb-2">Preço (R$)</label>
                        <input type="number" name="price" step="0.01" required class="w-full border p-3 rounded">
                    </div>
                    <div>
                        <label class="block font-bold mb-2">Tipo</label>
                        <select name="type" class="w-full border p-3 rounded">
                            <option value="physical">Físico</option>
                            <option value="digital">Digital</option>
                        </select>
                    </div>
                </div>
                <div class="mb-6">
                    <label class="block font-bold mb-2">Capa</label>
                    <input type="file" name="cover_image" class="w-full">
                </div>
                <div class="flex justify-between">
                    <a href="/dashboard" class="text-gray-500 mt-4 block">Cancelar</a>
                    <button type="submit" class="bg-purple-600 text-white font-bold py-3 px-6 rounded">Publicar</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>