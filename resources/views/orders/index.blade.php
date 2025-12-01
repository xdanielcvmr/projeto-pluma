<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meus Pedidos - Pluma</title>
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
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-4">
                    <a href="/" class="flex items-center space-x-2 group">
                        <span class="text-2xl group-hover:scale-110 transition-transform">📚</span>
                        <span class="text-xl font-bold bg-gradient-to-r from-purple-600 to-indigo-600 bg-clip-text text-transparent">Pluma</span>
                    </a>
                    <a href="/" class="text-gray-600 hover:text-purple-600 font-medium transition-colors text-sm">Ir para a Loja</a>
                </div>

                <div class="flex items-center space-x-4">
                    <div class="flex items-center space-x-3 bg-gradient-to-r from-purple-50 to-indigo-50 px-4 py-2 rounded-full">
                        <div class="w-8 h-8 bg-gradient-to-br from-purple-500 to-indigo-500 rounded-full flex items-center justify-center text-white font-semibold text-sm">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <span class="text-gray-700 font-medium text-sm">Olá, <strong class="text-purple-600">{{ Auth::user()->name }}</strong></span>
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="bg-red-50 hover:bg-red-100 text-red-600 hover:text-red-700 font-semibold border border-red-200 px-4 py-2 rounded-lg transition-all duration-200 hover:shadow-md">
                            Sair
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-12 max-w-5xl">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-gray-800 mb-2 bg-gradient-to-r from-purple-600 to-indigo-600 bg-clip-text text-transparent">
                Meus Pedidos
            </h1>
            <p class="text-gray-600">Acompanhe todas as suas compras</p>
        </div>

        @if(session('success'))
            <div class="bg-gradient-to-r from-green-50 to-emerald-50 border-l-4 border-green-500 text-green-800 p-4 mb-6 rounded-r-lg shadow-md flex items-center space-x-3">
                <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        @endif

        @forelse($orders as $order)
            <div class="bg-white rounded-2xl shadow-xl mb-6 overflow-hidden border border-gray-100 hover:shadow-2xl transition-all duration-300">
                <!-- Header do Pedido -->
                <div class="bg-gradient-to-r from-purple-50 to-indigo-50 p-6 border-b border-purple-100">
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center space-y-2 md:space-y-0">
                        <div>
                            <span class="text-lg font-bold text-gray-800">Pedido #{{ $order->id }}</span>
                            <span class="text-sm text-gray-500 ml-2">• {{ $order->created_at->format('d/m/Y \à\s H:i') }}</span>
                        </div>
                        <span class="inline-flex items-center px-4 py-2 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>
                </div>

                <!-- Itens do Pedido -->
                <div class="p-6">
                    <div class="space-y-4 mb-6">
                        @foreach($order->items as $item)
                            <div class="flex justify-between items-center p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                                <div class="flex items-center space-x-4 flex-1">
                                    <div class="w-16 h-24 bg-gradient-to-br from-purple-100 to-indigo-100 rounded-lg flex-shrink-0 flex items-center justify-center overflow-hidden shadow-md">
                                        @if($item->book->cover_image)
                                            <img src="{{ $item->book->cover_image_url }}" class="w-full h-full object-cover">
                                        @else
                                            <span class="text-2xl text-gray-400">📖</span>
                                        @endif
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="font-bold text-gray-900 text-lg mb-1">{{ $item->book->title }}</h3>
                                        <p class="text-sm text-gray-600">Por <span class="font-semibold text-purple-600">{{ $item->book->author->name }}</span></p>
                                        <p class="text-xs text-gray-500 mt-1">Quantidade: {{ $item->quantity }}</p>
                                    </div>
                                </div>
                                <div class="text-right ml-4">
                                    <p class="text-gray-600 text-sm mb-1">{{ $item->quantity }}x R$ {{ number_format($item->price, 2, ',', '.') }}</p>
                                    <p class="text-lg font-bold text-green-600">R$ {{ number_format($item->quantity * $item->price, 2, ',', '.') }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Total -->
                    <div class="border-t-2 border-purple-100 pt-6 flex justify-between items-center bg-gradient-to-r from-purple-50 to-indigo-50 p-4 rounded-lg">
                        <div>
                            <span class="text-gray-600 font-semibold block mb-1">Método de Pagamento</span>
                            <span class="text-sm text-gray-500">{{ $order->payment_method == 'pix' ? '💳 PIX' : '💳 Cartão de Crédito' }}</span>
                        </div>
                        <div class="text-right">
                            <span class="text-gray-600 font-semibold block mb-1">Total Pago</span>
                            <span class="text-3xl font-bold text-purple-600">R$ {{ number_format($order->total_price, 2, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl shadow-xl p-16 text-center border border-gray-100">
                <div class="w-24 h-24 mx-auto bg-gradient-to-br from-purple-100 to-indigo-100 rounded-full flex items-center justify-center text-5xl mb-6">
                    🛒
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-2">Nenhum pedido ainda</h3>
                <p class="text-gray-600 mb-8">Comece a explorar nossa vitrine de obras!</p>
                <a href="/" class="inline-flex items-center space-x-2 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-semibold py-3 px-8 rounded-xl shadow-lg hover:shadow-xl transition-all duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                    <span>Ir para a Vitrine</span>
                </a>
            </div>
        @endforelse
    </div>
</body>
</html>
