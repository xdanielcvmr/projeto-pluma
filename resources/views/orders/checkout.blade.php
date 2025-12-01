<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finalizar Compra - Pluma</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 via-purple-50 to-indigo-50 min-h-screen font-sans text-gray-800 flex items-center justify-center p-4 py-12">
    <div class="max-w-2xl w-full">
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden border border-gray-100">
            <!-- Header -->
            <div class="bg-gradient-to-r from-purple-600 to-indigo-600 p-8 text-white text-center">
                <div class="w-16 h-16 mx-auto bg-white/20 rounded-full flex items-center justify-center text-3xl mb-4">
                    🛒
                </div>
                <h1 class="text-3xl font-bold mb-2">Confirmação de Pedido</h1>
                <p class="text-purple-100">Finalize sua compra em poucos passos</p>
            </div>

            <!-- Conteúdo -->
            <div class="p-8">
                <!-- Informações do Livro -->
                <div class="mb-8 p-6 bg-gradient-to-r from-purple-50 to-indigo-50 rounded-xl border border-purple-100">
                    <div class="flex items-start space-x-4">
                        <div class="w-24 h-32 bg-gradient-to-br from-purple-100 to-indigo-100 rounded-lg flex-shrink-0 flex items-center justify-center overflow-hidden shadow-md">
                            @if($book->cover_image)
                                <img src="{{ $book->cover_image_url }}" class="w-full h-full object-cover">
                            @else
                                <span class="text-4xl text-gray-400">📖</span>
                            @endif
                        </div>
                        <div class="flex-1">
                            <h2 class="text-2xl font-bold text-gray-900 mb-2">{{ $book->title }}</h2>
                            <p class="text-gray-600 mb-3">Por <span class="font-semibold text-purple-600">{{ $book->author->name }}</span></p>
                            <p class="text-gray-700 text-sm line-clamp-3">{{ Str::limit($book->description, 150) }}</p>
                        </div>
                    </div>
                </div>

                <!-- Preço -->
                <div class="border-2 border-purple-200 rounded-xl p-6 mb-8 bg-gradient-to-r from-green-50 to-emerald-50">
                    <div class="flex justify-between items-center">
                        <span class="text-xl font-semibold text-gray-700">Total a Pagar:</span>
                        <span class="text-4xl font-bold text-green-600">R$ {{ number_format($book->price, 2, ',', '.') }}</span>
                    </div>
                </div>

                <!-- Formulário -->
                <form action="{{ route('orders.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="book_id" value="{{ $book->id }}">

                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Quantidade
                        </label>
                        <input type="number" name="quantity" value="1" min="1"
                               class="w-32 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent text-center font-semibold transition-all duration-200">
                    </div>

                    <div class="mb-8">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Método de Pagamento <span class="text-red-500">*</span>
                        </label>
                        <select name="payment_method" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200 font-medium">
                            <option value="pix">💳 PIX (Pagamento Instantâneo)</option>
                            <option value="card">💳 Cartão de Crédito</option>
                        </select>
                    </div>

                    <div class="flex space-x-4">
                        <a href="{{ route('books.show', $book->id) }}" class="flex-1 text-center px-6 py-3 text-gray-600 hover:text-gray-800 font-semibold rounded-xl border border-gray-300 hover:bg-gray-50 transition-all duration-200">
                            Voltar
                        </a>
                        <button type="submit" class="flex-1 bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white font-semibold py-3 px-8 rounded-xl shadow-lg hover:shadow-xl transition-all duration-200 text-lg">
                            Confirmar Pagamento
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
