<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $book->title }} - Pluma</title>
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
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden border border-gray-100">
            <div class="flex flex-col md:flex-row">
                <!-- Capa -->
                <div class="md:w-2/5 bg-gradient-to-br from-purple-100 to-indigo-100 min-h-[500px] flex items-center justify-center p-8">
                    @php
                        $hasCover = !empty($book->cover_image) && !empty($book->cover_image_url);
                    @endphp
                    @if($hasCover)
                        <img src="{{ $book->cover_image_url }}" alt="{{ $book->title }}" class="w-full h-full object-contain rounded-lg shadow-xl" onerror="this.onerror=null; this.style.display='none'; document.getElementById('cover-placeholder-error').style.display='block';">
                        <div id="cover-placeholder-error" class="text-center" style="display: none;">
                            <span class="text-9xl text-gray-400">📖</span>
                            <p class="text-gray-500 mt-4">Erro ao carregar imagem</p>
                            <p class="text-xs text-gray-400 mt-2">URL: {{ $book->cover_image_url }}</p>
                        </div>
                    @else
                        <div class="text-center">
                            <span class="text-9xl text-gray-400">📖</span>
                            <p class="text-gray-500 mt-4">Sem Capa</p>
                            @if(config('app.debug'))
                                <p class="text-xs text-gray-400 mt-2">Debug: cover_image={{ $book->cover_image ?? 'null' }}, url={{ $book->cover_image_url ?? 'null' }}</p>
                            @endif
                        </div>
                    @endif
                </div>

                <!-- Informações -->
                <div class="md:w-3/5 p-8 md:p-12 flex flex-col justify-between">
                    <div>
                        <!-- Badge e Preço -->
                        <div class="flex items-center justify-between mb-6">
                            <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold {{ $book->type === 'digital' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800' }}">
                                {{ $book->type === 'digital' ? '📱 Digital' : '📚 Físico' }}
                            </span>
                            <div class="text-right">
                                <p class="text-sm text-gray-500 mb-1">Preço</p>
                                <p class="text-4xl font-bold text-green-600">R$ {{ number_format($book->price, 2, ',', '.') }}</p>
                            </div>
                        </div>

                        <!-- Título e Autor -->
                        <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4 leading-tight">{{ $book->title }}</h1>
                        <div class="mb-8">
                            <p class="text-lg text-gray-600 mb-2">
                                Por <a href="{{ route('authors.profile', $book->author->id) }}" class="text-purple-600 hover:text-purple-700 font-semibold hover:underline transition-colors">{{ $book->author->name }}</a>
                            </p>
                            @if($book->type == 'physical')
                                <p class="text-sm text-gray-500">
                                    @if($book->stock_quantity > 0)
                                        <span class="text-green-600 font-semibold">✓ Em estoque ({{ $book->stock_quantity }} unidades)</span>
                                    @else
                                        <span class="text-red-600 font-semibold">✗ Esgotado</span>
                                    @endif
                                </p>
                            @endif
                        </div>

                        <!-- Sinopse -->
                        <div class="mb-8">
                            <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                                <svg class="w-6 h-6 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                </svg>
                                Sinopse
                            </h3>
                            <p class="text-gray-700 leading-relaxed text-lg whitespace-pre-line">{{ $book->description }}</p>
                        </div>
                    </div>

                    <!-- Botão de Compra -->
                    <div class="pt-6 border-t border-gray-200">
                        @if($book->type == 'physical' && $book->stock_quantity <= 0)
                            <button disabled class="w-full bg-gray-300 text-gray-500 font-semibold py-4 px-8 rounded-xl cursor-not-allowed text-lg">
                                Esgotado
                            </button>
                        @else
                            @auth
                                <a href="{{ route('orders.checkout', $book->id) }}" class="block w-full text-center bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-semibold py-4 px-8 rounded-xl text-lg shadow-lg hover:shadow-xl transition-all duration-200 transform hover:scale-105">
                                    Comprar Agora
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="block w-full text-center bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-semibold py-4 px-8 rounded-xl text-lg shadow-lg hover:shadow-xl transition-all duration-200">
                                    Entrar para Comprar
                                </a>
                            @endauth
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
