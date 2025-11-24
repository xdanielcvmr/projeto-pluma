<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * MEUS PEDIDOS: Lista o histórico de compras do usuário logado.
     */
    public function index()
    {
        // Busca pedidos do usuário logado, ordenando do mais recente para o mais antigo
        $orders = Auth::user()->orders()->with('items.book')->latest()->get();

        return view('orders.index', compact('orders'));
    }

    /**
     * CHECKOUT: Mostra a tela de confirmação de compra para um livro específico.
     * (Simulando um "Comprar Agora" direto, sem carrinho complexo por enquanto)
     */
    public function create(string $bookId)
    {
        $book = Book::findOrFail($bookId);
        return view('orders.checkout', compact('book'));
    }

    /**
     * FINALIZAR COMPRA: Processa o pagamento e salva no banco.
     */
    public function store(Request $request)
    {
        // 1. Validação
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'quantity' => 'required|integer|min:1',
            'payment_method' => 'required|string', // ex: pix
        ]);

        $book = Book::findOrFail($request->book_id);
        $totalPrice = $book->price * $request->quantity;

        // 2. Transação de Banco de Dados (Tudo ou Nada)
        // Usamos DB::transaction para garantir que, se der erro ao salvar o item,
        // ele não cria o pedido pela metade.
        DB::transaction(function () use ($request, $book, $totalPrice) {
            
            // A. Cria o Pedido Geral
            $order = Order::create([
                'user_id' => Auth::id(),
                'total_price' => $totalPrice,
                'status' => 'paid', // Simplificado: Já nasce pago para o MVP
                'payment_method' => $request->payment_method,
            ]);

            // B. Cria o Item do Pedido
            OrderItem::create([
                'order_id' => $order->id,
                'book_id' => $book->id,
                'price' => $book->price, // Salva o preço da época da compra
                'quantity' => $request->quantity,
            ]);

            // C. Baixa no Estoque (Apenas se for livro físico)
            if ($book->type === 'physical') {
                $book->decrement('stock_quantity', $request->quantity);
            }
        });

        return redirect()->route('orders.index')->with('success', 'Compra realizada com sucesso!');
    }
}