<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Pluma - Vitrine</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans text-gray-800">
    <nav class="bg-white shadow p-4 mb-8">
        <div class="container mx-auto flex justify-between items-center">
            <a href="/" class="text-2xl font-bold text-purple-700">📚 Projeto Pluma</a>
            <div class="space-x-4">
                <!-- ... dentro da tag <nav> ... -->
<div class="space-x-4 flex items-center">
    @auth
        <span class="text-gray-500 text-sm mr-2">Olá, {{ Auth::user()->name }}</span>
        
        @if(Auth::user()->is_author)
            <a href="/dashboard" class="text-purple-600 hover:text-purple-800 font-bold">Meu Painel</a>
        @endif
        
        <a href="{{ route('orders.index') }}" class="text-gray-600 hover:text-purple-600">Meus Pedidos</a>
        
        <!-- BOTÃO DE SAIR -->
        <form method="POST" action="{{ route('logout') }}" class="inline-block ml-4">
            @csrf
            <button type="submit" class="text-red-500 hover:text-red-700 font-bold border border-red-200 px-3 py-1 rounded hover:bg-red-50 transition text-sm">
                Sair
            </button>
        </form>
    @else
        <a href="{{ route('login') }}" class="text-purple-600 font-bold hover:underline">Entrar</a>
        <a href="{{ route('register') }}" class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700">Cadastrar</a>
    @endauth
</div>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 pb-10">
        <h1 class="text-3xl font-bold mb-6 text-center text-gray-800">Vitrine de Obras Independentes</h1>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($books as $book)
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition duration-300 flex flex-col">
                    <div class="h-48 bg-gray-200 flex items-center justify-center">
                        @if($book->cover_image)
                            <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" class="h-full w-full object-cover">
                        @else
                            <span class="text-gray-400 text-4xl">📖</span>
                        @endif
                    </div>
                    <div class="p-6 flex-grow flex flex-col justify-between">
                        <div>
                            <div class="flex justify-between items-start mb-2">
                                <span class="bg-purple-100 text-purple-800 text-xs font-bold px-2 py-1 rounded uppercase">{{ $book->type }}</span>
                                <span class="text-green-600 font-bold">R$ {{ number_format($book->price, 2, ',', '.') }}</span>
                            </div>
                            <h2 class="text-xl font-bold mb-2 text-gray-900 leading-tight">{{ $book->title }}</h2>
                            <p class="text-gray-600 text-sm mb-4">{{ Str::limit($book->description, 80) }}</p>
                        </div>
                        <a href="{{ route('books.show', $book->id) }}" class="block w-full text-center bg-gray-800 hover:bg-gray-900 text-white font-bold py-2 rounded transition">
                            Ver Detalhes
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>