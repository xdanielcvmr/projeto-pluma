<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Meus Pedidos - Pluma</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans text-gray-800">

    <!-- BARRA DE NAVEGAÇÃO COM LOGOUT -->
    <nav class="bg-white shadow p-4 mb-8">
        <div class="container mx-auto flex justify-between items-center">
            <div class="flex items-center space-x-4">
                <a href="/" class="text-xl font-bold text-purple-700">📚 Pluma</a>
                <a href="/" class="text-sm text-gray-500 hover:text-purple-600">Ir para a Loja</a>
            </div>
            
            <div class="flex items-center">
                <span class="text-gray-500 text-sm mr-4">Olá, <strong>{{ Auth::user()->name }}</strong></span>
                
                <!-- Botão Sair -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-red-500 hover:text-red-700 font-bold text-sm border border-red-200 px-3 py-1 rounded hover:bg-red-50 transition">
                        Sair
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- CONTEÚDO PRINCIPAL -->
    <div class="container mx-auto p-8 max-w-4xl">
        <h1 class="text-3xl font-bold mb-8 text-gray-800">Meus Pedidos</h1>
        
        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-4 rounded mb-6 border-l-4 border-green-500 shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        @forelse($orders as $order)
            <div class="bg-white rounded-lg shadow-md mb-6 overflow-hidden border border-gray-100">
                <div class="bg-gray-50 p-4 border-b flex justify-between items-center">
                    <div>
                        <span class="font-bold text-gray-700">Pedido #{{ $order->id }}</span>
                        <span class="text-sm text-gray-500 ml-2">• {{ $order->created_at->format('d/m/Y \à\s H:i') }}</span>
                    </div>
                    <span class="bg-green-100 text-green-800 text-xs font-bold px-3 py-1 rounded-full uppercase">
                        {{ $order->status }}
                    </span>
                </div>
                
                <div class="p-6">
                    @foreach($order->items as $item)
                        <div class="flex justify-between items-center mb-3 last:mb-0">
                            <div class="flex items-center">
                                <div class="w-10 h-14 bg-gray-200 rounded mr-4 flex-shrink-0 flex items-center justify-center text-xs text-gray-400">
                                    <!-- Mini Capa -->
                                    @if($item->book->cover_image)
                                        <img src="{{ asset('storage/' . $item->book->cover_image) }}" class="w-full h-full object-cover rounded">
                                    @else
                                        📖
                                    @endif
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-800">{{ $item->book->title }}</h3>
                                    <p class="text-xs text-gray-500">Autor: {{ $item->book->author->name }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="text-gray-600 text-sm block">{{ $item->quantity }}x R$ {{ number_format($item->price, 2, ',', '.') }}</span>
                            </div>
                        </div>
                    @endforeach
                    
                    <div class="border-t pt-4 mt-4 flex justify-between items-center">
                        <span class="text-gray-600 font-bold">Total Pago ({{ $order->payment_method == 'pix' ? 'PIX' : 'Cartão' }})</span>
                        <span class="text-xl font-bold text-purple-700">R$ {{ number_format($order->total_price, 2, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-16 bg-white rounded-lg shadow">
                <p class="text-gray-500 text-lg mb-4">Você ainda não fez nenhuma compra.</p>
                <a href="/" class="text-purple-600 font-bold hover:underline bg-purple-50 px-4 py-2 rounded-full">
                    Ir para a Vitrine
                </a>
            </div>
        @endforelse
    </div>

</body>
</html>