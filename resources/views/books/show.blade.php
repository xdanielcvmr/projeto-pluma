<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>{{ $book->title }} - Pluma</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans text-gray-800">
    <nav class="bg-white shadow p-4 mb-8">
        <div class="container mx-auto">
            <a href="/" class="text-purple-600 font-bold hover:underline">← Voltar para a Vitrine</a>
        </div>
    </nav>

    <div class="container mx-auto px-4 max-w-5xl">
        <div class="bg-white rounded-xl shadow-lg overflow-hidden flex flex-col md:flex-row">
            <!-- Capa -->
            <div class="md:w-1/3 bg-gray-200 min-h-[400px]">
                @if($book->cover_image)
                    <img src="{{ asset('storage/' . $book->cover_image) }}" class="w-full h-full object-cover">
                @else
                    <div class="flex items-center justify-center h-full text-gray-400">Sem Capa</div>
                @endif
            </div>

            <!-- Info -->
            <div class="md:w-2/3 p-8 md:p-12 flex flex-col justify-center">
                <div class="mb-4">
                    <h1 class="text-4xl font-bold text-gray-900 mb-2">{{ $book->title }}</h1>
                    <p class="text-lg text-gray-600">Autor: <a href="{{ route('authors.profile', $book->author->id) }}" class="text-purple-600 hover:underline font-semibold">{{ $book->author->name }}</a></p>
                </div>

                <div class="text-3xl font-bold text-green-600 mb-6">
                    R$ {{ number_format($book->price, 2, ',', '.') }}
                </div>

                <div class="prose text-gray-700 mb-8">
                    <h3 class="font-bold text-gray-900">Sinopse</h3>
                    <p>{{ $book->description }}</p>
                </div>

                @if($book->type == 'physical' && $book->stock_quantity <= 0)
                    <button disabled class="bg-gray-300 text-gray-500 font-bold py-4 px-8 rounded cursor-not-allowed">
                        Esgotado
                    </button>
                @else
                    <a href="{{ route('orders.checkout', $book->id) }}" class="bg-purple-600 hover:bg-purple-700 text-white text-center font-bold py-4 px-8 rounded-lg text-lg shadow-lg transition transform hover:scale-105">
                        Comprar Agora
                    </a>
                @endif
            </div>
        </div>
    </div>
</body>
</html>