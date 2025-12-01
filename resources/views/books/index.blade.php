<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pluma - Vitrine</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 via-purple-50 to-indigo-50 min-h-screen font-sans text-gray-800">
    <!-- Navegação Moderna -->
    <nav class="bg-white/80 backdrop-blur-lg shadow-lg border-b border-purple-100 sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <a href="/" class="flex items-center space-x-2 group">
                    <span class="text-3xl group-hover:scale-110 transition-transform">📚</span>
                    <span class="text-2xl font-bold bg-gradient-to-r from-purple-600 to-indigo-600 bg-clip-text text-transparent">Pluma</span>
                </a>
                <div class="flex items-center space-x-4">
                    @auth
                        <div class="flex items-center space-x-3 bg-gradient-to-r from-purple-50 to-indigo-50 px-4 py-2 rounded-full">
                            <div class="w-8 h-8 bg-gradient-to-br from-purple-500 to-indigo-500 rounded-full flex items-center justify-center text-white font-semibold text-sm">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <span class="text-gray-700 font-medium text-sm">Olá, <strong class="text-purple-600">{{ Auth::user()->name }}</strong></span>
                        </div>

                        @if(Auth::user()->is_author)
                            <a href="/dashboard" class="bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-semibold px-4 py-2 rounded-lg shadow-md hover:shadow-lg transition-all duration-200">
                                Meu Painel
                            </a>
                        @endif

                        <a href="{{ route('orders.index') }}" class="text-gray-600 hover:text-purple-600 font-medium transition-colors">
                            Meus Pedidos
                        </a>

                        <form method="POST" action="{{ route('logout') }}" class="inline-block">
                            @csrf
                            <button type="submit" class="bg-red-50 hover:bg-red-100 text-red-600 hover:text-red-700 font-semibold border border-red-200 px-4 py-2 rounded-lg transition-all duration-200 hover:shadow-md">
                                Sair
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-purple-600 font-semibold hover:text-purple-700 transition-colors">Entrar</a>
                        <a href="{{ route('register') }}" class="bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-semibold px-6 py-2 rounded-lg shadow-md hover:shadow-lg transition-all duration-200">
                            Cadastrar
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-12 max-w-7xl">
        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-5xl font-bold text-gray-800 mb-4 bg-gradient-to-r from-purple-600 to-indigo-600 bg-clip-text text-transparent">
                Vitrine de Obras Independentes
            </h1>
            <p class="text-gray-600 text-lg">Descubra obras incríveis de autores nacionais</p>
        </div>

        <!-- Grid de Livros -->
        @if($books->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($books as $book)
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 flex flex-col border border-gray-100 group">
                        <!-- Capa -->
                        <div class="h-64 bg-gradient-to-br from-purple-100 to-indigo-100 flex items-center justify-center overflow-hidden relative">
                            @if($book->cover_image)
                                <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" class="h-full w-full object-cover group-hover:scale-110 transition-transform duration-300" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                                <span class="text-gray-400 text-6xl" style="display: none;">📖</span>
                            @else
                                <span class="text-gray-400 text-6xl">📖</span>
                            @endif
                            <div class="absolute top-3 right-3">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $book->type === 'digital' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800' }}">
                                    {{ $book->type === 'digital' ? '📱 Digital' : '📚 Físico' }}
                                </span>
                            </div>
                        </div>

                        <!-- Conteúdo -->
                        <div class="p-6 flex-grow flex flex-col justify-between">
                            <div>
                                <div class="flex justify-between items-start mb-3">
                                    <span class="text-2xl font-bold text-green-600">R$ {{ number_format($book->price, 2, ',', '.') }}</span>
                                </div>
                                <h2 class="text-xl font-bold mb-2 text-gray-900 leading-tight line-clamp-2">{{ $book->title }}</h2>
                                <p class="text-gray-600 text-sm mb-4 line-clamp-3">{{ Str::limit($book->description, 100) }}</p>
                                <p class="text-sm text-gray-500 mb-4">
                                    Por <span class="font-semibold text-purple-600">{{ explode(' ', $book->author->name)[0] }}</span>
                                </p>
                            </div>
                            <a href="{{ route('books.show', $book->id) }}" class="block w-full text-center bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-semibold py-3 rounded-xl transition-all duration-200 shadow-md hover:shadow-lg">
                                Ver Detalhes
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-20">
                <div class="w-24 h-24 mx-auto bg-gradient-to-br from-purple-100 to-indigo-100 rounded-full flex items-center justify-center text-5xl mb-6">
                    📚
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-2">Nenhum livro disponível</h3>
                <p class="text-gray-600">Aguarde enquanto nossos autores publicam suas obras!</p>
            </div>
        @endif
    </div>
    
    <!-- Footer Simples -->
    <footer class="bg-white border-t border-purple-50 mt-12 py-8">
        <div class="container mx-auto px-4 text-center text-gray-400 text-sm">
            <p>&copy; {{ date('Y') }} Projeto Pluma. Valorizando a literatura independente.</p>
        </div>
    </footer>
</body>
</html>