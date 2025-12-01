<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel do Autor - Pluma</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    <style>
        body { font-family: 'Inter', sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .card-hover { transition: all 0.3s ease; }
        .card-hover:hover { transform: translateY(-4px); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04); }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 via-purple-50 to-indigo-50 min-h-screen font-sans text-gray-800">

    <!-- Barra de Navegação Moderna -->
    <nav class="bg-white/80 backdrop-blur-lg shadow-lg border-b border-purple-100 sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-8">
                <a href="/" class="flex items-center space-x-2 group">
                    <span class="text-3xl group-hover:scale-110 transition-transform">📚</span>
                    <span class="text-2xl font-bold bg-gradient-to-r from-purple-600 to-indigo-600 bg-clip-text text-transparent">Pluma</span>
                </a>
                <a href="/" class="text-gray-600 hover:text-purple-600 font-medium transition-colors flex items-center space-x-1">
                    <span>Ir para a Vitrine</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            </div>

            <div class="flex items-center space-x-4">
                <div class="flex items-center space-x-3 bg-gradient-to-r from-purple-50 to-indigo-50 px-4 py-2 rounded-full">
                    <div class="w-8 h-8 bg-gradient-to-br from-purple-500 to-indigo-500 rounded-full flex items-center justify-center text-white font-semibold text-sm">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <span class="text-gray-700 font-medium">Olá, <strong class="text-purple-600">{{ Auth::user()->name }}</strong></span>
                </div>

                <!-- Botão de Logout -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="bg-red-50 hover:bg-red-100 text-red-600 hover:text-red-700 font-semibold border border-red-200 px-4 py-2 rounded-lg transition-all duration-200 hover:shadow-md">
                        Sair
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Conteúdo Principal -->
    <div class="container mx-auto px-4 py-10 max-w-7xl">

        <!-- Cabeçalho e Ações Rápidas -->
        <div class="mb-10">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6">
                <div>
                    <h1 class="text-4xl font-bold text-gray-800 mb-2">Gerenciar Suas Obras</h1>
                    <p class="text-gray-600">Gerencie seus livros e categorias de forma simples e intuitiva</p>
                </div>

                <div class="flex flex-wrap gap-3 mt-4 md:mt-0">
                    <a href="{{ route('categories.index') }}" class="bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white font-semibold py-3 px-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-200 flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path>
                        </svg>
                        <span>Gerenciar Categorias</span>
                    </a>
                    <a href="{{ route('books.create') }}" class="bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-semibold py-3 px-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-200 flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        <span>Novo Livro</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Mensagens de Sucesso -->
        @if(session('success'))
            <div class="bg-gradient-to-r from-green-50 to-emerald-50 border-l-4 border-green-500 text-green-800 p-4 mb-6 rounded-r-lg shadow-md flex items-center space-x-3">
                <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        @endif

        <!-- Tabela de Livros -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">
            @if($myBooks->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full leading-normal">
                        <thead class="bg-gradient-to-r from-purple-50 to-indigo-50">
                            <tr>
                                <th class="px-6 py-4 border-b border-purple-100 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Capa</th>
                                <th class="px-6 py-4 border-b border-purple-100 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Título</th>
                                <th class="px-6 py-4 border-b border-purple-100 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Preço</th>
                                <th class="px-6 py-4 border-b border-purple-100 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Tipo</th>
                                <th class="px-6 py-4 border-b border-purple-100 text-right text-xs font-semibold text-gray-700 uppercase tracking-wider">Ações</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($myBooks as $book)
                            <tr class="hover:bg-gradient-to-r hover:from-purple-50/50 hover:to-indigo-50/50 transition-colors duration-150">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex-shrink-0 w-16 h-16 rounded-lg overflow-hidden shadow-md">
                                        @if($book->cover_image)
                                            <img class="w-full h-full object-cover" src="{{ $book->cover_image_url }}" alt="{{ $book->title }}" />
                                        @else
                                            <div class="w-full h-full bg-gradient-to-br from-purple-200 to-indigo-200 flex items-center justify-center text-2xl">📖</div>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-gray-900 font-semibold text-sm">{{ $book->title }}</p>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <p class="text-green-600 font-bold text-lg">R$ {{ number_format($book->price, 2, ',', '.') }}</p>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $book->type === 'digital' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800' }}">
                                        {{ $book->type === 'digital' ? '📱 Digital' : '📚 Físico' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex items-center justify-end space-x-3">
                                        <a href="{{ route('books.show', $book->id) }}" class="text-indigo-600 hover:text-indigo-900 transition-colors" title="Ver na Loja">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                            </svg>
                                        </a>
                                        <a href="{{ route('books.edit', $book->id) }}" class="text-blue-600 hover:text-blue-900 transition-colors">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h5m-1-8V9a2 2 0 012-2h2a2 2 0 012 2v1m-6 4h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                            </svg>
                                        </a>
                                        <form action="{{ route('books.destroy', $book->id) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir este livro?');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900 transition-colors">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-16 text-center">
                    <div class="mb-6">
                        <div class="w-24 h-24 mx-auto bg-gradient-to-br from-purple-100 to-indigo-100 rounded-full flex items-center justify-center text-5xl mb-4">
                            📚
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800 mb-2">Nenhum livro publicado ainda</h3>
                        <p class="text-gray-600 mb-6">Comece a compartilhar suas obras com o mundo!</p>
                    </div>
                    <a href="{{ route('books.create') }}" class="inline-flex items-center space-x-2 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-semibold py-3 px-8 rounded-xl shadow-lg hover:shadow-xl transition-all duration-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        <span>Publicar Primeiro Livro</span>
                    </a>
                </div>
            @endif
        </div>
    </div>

</body>
</html>
