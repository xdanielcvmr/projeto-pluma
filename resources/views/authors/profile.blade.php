<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil do Autor - Pluma</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 via-purple-50 to-indigo-50 min-h-screen font-sans text-gray-800">
    <!-- Navegação -->
    <nav class="bg-white/80 backdrop-blur-lg shadow-lg border-b border-purple-100 sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4">
            <a href="/" class="inline-flex items-center space-x-2 text-purple-600 hover:text-purple-700 font-semibold transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                <span>Voltar para a Vitrine</span>
            </a>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-12 max-w-6xl">
        <!-- Cabeçalho do Autor -->
        <div class="bg-white rounded-2xl shadow-xl p-8 md:p-12 mb-8 border border-gray-100">
            <div class="flex flex-col md:flex-row items-center md:items-start gap-8">
                <div class="w-32 h-32 bg-gradient-to-br from-purple-500 to-indigo-500 rounded-full flex items-center justify-center text-5xl font-bold text-white shadow-lg">
                    {{ strtoupper(substr($author->name, 0, 1)) }}
                </div>
                <div class="text-center md:text-left flex-1">
                    <div class="flex items-center justify-center md:justify-start space-x-3 mb-4">
                        <h1 class="text-4xl font-bold text-gray-900">{{ $author->name }}</h1>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                            </svg>
                            Autor Verificado
                        </span>
                    </div>

                    <div class="mt-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-3 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            Biografia
                        </h3>
                        <p class="text-gray-700 leading-relaxed text-lg">
                            {{ $author->biography ?? 'Este autor ainda não escreveu uma biografia sobre si mesmo.' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lista de Livros -->
        <div class="mb-6">
            <h2 class="text-3xl font-bold text-gray-800 mb-2 bg-gradient-to-r from-purple-600 to-indigo-600 bg-clip-text text-transparent">
                Obras Publicadas
            </h2>
            <p class="text-gray-600">Descubra todas as obras deste autor</p>
        </div>

        @if($author->books->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($author->books as $book)
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 flex flex-col border border-gray-100 group">
                        <div class="h-56 bg-gradient-to-br from-purple-100 to-indigo-100 flex items-center justify-center overflow-hidden relative">
                            @if($book->cover_image)
                                <img src="{{ $book->cover_image_url }}" class="h-full w-full object-cover group-hover:scale-110 transition-transform duration-300">
                            @else
                                <span class="text-gray-400 text-6xl">📖</span>
                            @endif
                            <div class="absolute top-3 right-3">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $book->type === 'digital' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800' }}">
                                    {{ $book->type === 'digital' ? '📱 Digital' : '📚 Físico' }}
                                </span>
                            </div>
                        </div>
                        <div class="p-5 flex-grow flex flex-col justify-between">
                            <div>
                                <h3 class="font-bold text-lg mb-2 text-gray-900 leading-tight line-clamp-2">{{ $book->title }}</h3>
                                <p class="text-2xl font-bold text-green-600 mb-3">R$ {{ number_format($book->price, 2, ',', '.') }}</p>
                            </div>
                            <a href="{{ route('books.show', $book->id) }}" class="block w-full text-center bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-semibold py-3 rounded-xl transition-all duration-200 shadow-md hover:shadow-lg">
                                Ver Obra
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-2xl shadow-xl p-16 text-center border border-gray-100">
                <div class="w-24 h-24 mx-auto bg-gradient-to-br from-purple-100 to-indigo-100 rounded-full flex items-center justify-center text-5xl mb-6">
                    📚
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-2">Nenhuma obra publicada</h3>
                <p class="text-gray-600">Este autor ainda não publicou livros nesta plataforma.</p>
            </div>
        @endif
    </div>
</body>
</html>
