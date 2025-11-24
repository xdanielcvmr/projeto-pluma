<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Finalizar Compra - Pluma</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-sans text-gray-800 flex items-center justify-center min-h-screen p-4">
    <div class="bg-white rounded-xl shadow-lg max-w-2xl w-full overflow-hidden">
        <div class="bg-purple-600 p-6 text-white text-center">
            <h1 class="text-2xl font-bold">Confirmação de Pedido</h1>
        </div>
        <div class="p-8">
            <h2 class="text-xl font-bold mb-2">{{ $book->title }}</h2>
            <p class="text-gray-600 mb-6">{{ Str::limit($book->description, 100) }}</p>
            
            <div class="border-t border-b py-4 mb-6 flex justify-between items-center">
                <span class="font-bold text-gray-600">Total a Pagar:</span>
                <span class="text-3xl font-bold text-green-600">R$ {{ number_format($book->price, 2, ',', '.') }}</span>
            </div>

            <form action="{{ route('orders.store') }}" method="POST">
                @csrf
                <input type="hidden" name="book_id" value="{{ $book->id }}">
                
                <div class="mb-4">
                    <label class="block font-bold mb-2">Quantidade</label>
                    <input type="number" name="quantity" value="1" min="1" class="w-24 border p-2 rounded text-center">
                </div>

                <div class="mb-6">
                    <label class="block font-bold mb-2">Pagamento</label>
                    <select name="payment_method" class="w-full border p-2 rounded">
                        <option value="pix">PIX</option>
                        <option value="card">Cartão de Crédito</option>
                    </select>
                </div>

                <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-4 rounded-lg text-lg">
                    Confirmar Pagamento
                </button>
            </form>
        </div>
    </div>
</body>
</html>