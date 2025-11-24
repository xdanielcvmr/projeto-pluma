<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Perfil do Autor - Pluma</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans text-gray-800">

    <!-- Navbar Simplificada -->
    <nav class="bg-white shadow p-4 mb-8">
        <div class="container mx-auto">
            <a href="/" class="text-purple-600 font-bold hover:underline">← Voltar para a Vitrine</a>
        </div>
    </nav>

    <div class="container mx-auto px-4 max-w-5xl">
        
        <!-- Cabeçalho do Autor -->
        <div class="bg-white rounded-lg shadow-lg p-8 mb-8 flex flex-col md:flex-row items-center md:items-start gap-8">
            <div class="w-32 h-32 bg-purple-100 rounded-full flex items-center justify-center text-4xl shadow-inner font-bold text-purple-600">
                <!-- Pega a primeira letra do nome -->
                {{ substr($author->name, 0, 1) }}
            </div>
            <div class="text-center md:text-left">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $author->name }}</h1>
                <span class="bg-blue-100 text-blue-800 text-xs font-bold px-2 py-1 rounded uppercase">Autor Verificado</span>
                
                <h3 class="text-lg font-bold text-gray-700 mt-6 mb-2">Biografia</h3>
                <p class="text-gray-600 leading-relaxed max-w-2xl">
                    {{ $author->biography ?? 'Este autor ainda não escreveu uma biografia sobre si mesmo.' }}
                </p>
            </div>
        </div>

        <!-- Lista de Livros Deste Autor -->
        <h2 class="text-2xl font-bold text-gray-800 mb-6 border-b pb-2">Obras publicadas</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 pb-10">
            @forelse($author->books as $book)
                <div class="bg-white rounded-lg shadow hover:shadow-md transition overflow-hidden flex flex-col">
                    <div class="h-40 bg-gray-200 flex items-center justify-center">
                         @if($book->cover_image)
                            <img src="{{ asset('storage/' . $book->cover_image) }}" class="h-full w-full object-cover">
                        @else
                            <span class="text-gray-400 text-2xl">📖</span>
                        @endif
                    </div>
                    <div class="p-4 flex-grow">
                        <h3 class="font-bold text-lg mb-1 leading-tight">{{ $book->title }}</h3>
                        <span class="text-green-600 font-bold text-sm">R$ {{ number_format($book->price, 2, ',', '.') }}</span>
                    </div>
                    <a href="{{ route('books.show', $book->id) }}" class="block w-full text-center bg-gray-50 hover:bg-gray-100 text-purple-600 font-bold py-3 border-t transition">
                        Ver Obra
                    </a>
                </div>
            @empty
                <div class="col-span-full text-center py-10 text-gray-500 bg-white rounded-lg shadow">
                    <p>Este autor ainda não publicou livros nesta plataforma.</p>
                </div>
            @endforelse
        </div>

    </div>
</body>
</html>