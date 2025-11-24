<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Painel do Autor - Pluma</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans text-gray-800">

    <!-- Barra de Navegação -->
    <nav class="bg-white shadow-md">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-8">
                <a href="/" class="text-2xl font-bold text-purple-700">📚 Pluma Painel</a>
                <a href="/" class="text-gray-500 hover:text-purple-600">Ir para a Vitrine</a>
            </div>
            
            <div class="flex items-center space-x-4">
                <span class="text-gray-600">Olá, <strong>{{ Auth::user()->name }}</strong></span>
                
                <!-- Botão de Logout -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-red-500 hover:text-red-700 font-bold border border-red-200 px-3 py-1 rounded hover:bg-red-50 transition">
                        Sair
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Conteúdo Principal -->
    <div class="container mx-auto px-4 py-10">
        
        <!-- Cabeçalho e Ações Rápidas -->
        <div class="flex flex-col md:flex-row justify-between items-center mb-10">
            <h1 class="text-3xl font-bold text-gray-800 mb-4 md:mb-0">Gerenciar Suas Obras</h1>
            
            <div class="space-x-3">
                <a href="{{ route('categories.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded shadow transition">
                    📂 Gerenciar Categorias
                </a>
                <a href="{{ route('books.create') }}" class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded shadow transition">
                    + Novo Livro
                </a>
            </div>
        </div>

        <!-- Mensagens de Sucesso -->
        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        <!-- Tabela de Livros -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            @if($myBooks->count() > 0)
                <table class="min-w-full leading-normal">
                    <thead>
                        <tr>
                            <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-50 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Capa</th>
                            <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-50 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Título</th>
                            <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-50 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Preço</th>
                            <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-50 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tipo</th>
                            <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-50 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($myBooks as $book)
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-4 border-b border-gray-200 bg-white text-sm">
                                <div class="flex-shrink-0 w-10 h-10">
                                    @if($book->cover_image)
                                        <img class="w-full h-full rounded object-cover" src="{{ asset('storage/' . $book->cover_image) }}" alt="" />
                                    @else
                                        <div class="w-full h-full rounded bg-gray-200 flex items-center justify-center">📖</div>
                                    @endif
                                </div>
                            </td>
                            <td class="px-5 py-4 border-b border-gray-200 bg-white text-sm">
                                <p class="text-gray-900 whitespace-no-wrap font-bold">{{ $book->title }}</p>
                            </td>
                            <td class="px-5 py-4 border-b border-gray-200 bg-white text-sm">
                                <p class="text-green-600 font-bold whitespace-no-wrap">R$ {{ number_format($book->price, 2, ',', '.') }}</p>
                            </td>
                            <td class="px-5 py-4 border-b border-gray-200 bg-white text-sm">
                                <span class="relative inline-block px-3 py-1 font-semibold text-purple-900 leading-tight">
                                    <span aria-hidden class="absolute inset-0 bg-purple-200 opacity-50 rounded-full"></span>
                                    <span class="relative text-xs uppercase">{{ $book->type }}</span>
                                </span>
                            </td>
                            <td class="px-5 py-4 border-b border-gray-200 bg-white text-sm text-right">
                                <div class="flex items-center justify-end space-x-4">
                                    <a href="{{ route('books.show', $book->id) }}" class="text-gray-500 hover:text-blue-600" title="Ver na Loja">👁️ Ver</a>
                                    
                                    <a href="{{ route('books.edit', $book->id) }}" class="text-blue-600 hover:text-blue-900 font-bold">Editar</a>
                                    
                                    <form action="{{ route('books.destroy', $book->id) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir este livro?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900 font-bold">Excluir</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="p-10 text-center">
                    <p class="text-gray-500 text-lg mb-4">Você ainda não publicou nenhum livro.</p>
                    <a href="{{ route('books.create') }}" class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-3 px-6 rounded shadow transition">
                        Começar a Publicar Agora
                    </a>
                </div>
            @endif
        </div>
    </div>

</body>
</html>