<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo Livro - Pluma</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 via-purple-50 to-indigo-50 min-h-screen font-sans text-gray-800">
    <div class="max-w-4xl mx-auto py-12 px-4">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-4xl font-bold text-gray-800 mb-2 bg-gradient-to-r from-purple-600 to-indigo-600 bg-clip-text text-transparent">
                        Publicar Nova Obra
                    </h1>
                    <p class="text-gray-600">Compartilhe sua obra com o mundo</p>
                </div>
                <a href="/dashboard" class="text-gray-600 hover:text-purple-600 font-medium transition-colors flex items-center space-x-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    <span>Voltar</span>
                </a>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-xl p-8 md:p-12 border border-gray-100">
            <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Título -->
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Título <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="title" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200"
                           placeholder="Digite o título da obra">
                </div>

                <!-- Sinopse -->
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Sinopse <span class="text-red-500">*</span>
                    </label>
                    <textarea name="description" rows="6" required
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200 resize-none"
                              placeholder="Descreva sua obra..."></textarea>
                </div>

                <!-- Preço e Tipo -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Preço (R$) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="price" step="0.01" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200"
                               placeholder="0.00">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Tipo <span class="text-red-500">*</span>
                        </label>
                        <select name="type" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200">
                            <option value="physical">📚 Físico</option>
                            <option value="digital">📱 Digital</option>
                        </select>
                    </div>
                </div>

                <!-- Estoque (se físico) -->
                <div class="mb-6" id="stock-field" style="display: none;">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Quantidade em Estoque
                    </label>
                    <input type="number" name="stock_quantity" min="0"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200"
                           placeholder="0">
                    <p class="text-xs text-gray-500 mt-2">Apenas para livros físicos</p>
                </div>

                <!-- Capa -->
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Capa da Obra
                    </label>
                    <div class="mt-2 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:border-purple-400 transition-colors" id="cover-upload-area">
                        <div class="space-y-1 text-center" id="upload-placeholder">
                            <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <div class="flex text-sm text-gray-600">
                                <label class="relative cursor-pointer bg-white rounded-md font-medium text-purple-600 hover:text-purple-500 focus-within:outline-none">
                                    <span>Selecione uma imagem</span>
                                    <input type="file" name="cover_image" id="cover_image" accept="image/*" class="sr-only">
                                </label>
                                <p class="pl-1">ou arraste e solte</p>
                            </div>
                            <p class="text-xs text-gray-500">PNG, JPG até 2MB</p>
                        </div>
                        <div id="image-preview" class="hidden">
                            <img id="preview-img" src="" alt="Preview" class="max-h-64 rounded-lg shadow-lg">
                            <button type="button" id="remove-image" class="mt-2 text-sm text-red-600 hover:text-red-700 font-medium">Remover imagem</button>
                        </div>
                    </div>
                </div>

                <!-- Arquivo (se digital) -->
                <div class="mb-8" id="file-field" style="display: none;">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Arquivo Digital (PDF ou EPUB) <span class="text-red-500">*</span>
                    </label>
                    <input type="file" name="file_path" accept=".pdf,.epub"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200">
                    <p class="text-xs text-gray-500 mt-2">Apenas para livros digitais</p>
                </div>

                <!-- Botões -->
                <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
                    <a href="/dashboard" class="px-6 py-3 text-gray-600 hover:text-gray-800 font-semibold rounded-lg transition-colors">
                        Cancelar
                    </a>
                    <button type="submit" class="bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-semibold py-3 px-8 rounded-xl shadow-lg hover:shadow-xl transition-all duration-200">
                        Publicar Obra
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Mostrar/ocultar campos baseado no tipo
        document.querySelector('select[name="type"]').addEventListener('change', function() {
            const stockField = document.getElementById('stock-field');
            const fileField = document.getElementById('file-field');

            if (this.value === 'physical') {
                stockField.style.display = 'block';
                fileField.style.display = 'none';
            } else {
                stockField.style.display = 'none';
                fileField.style.display = 'block';
            }
        });

        // Trigger inicial
        document.querySelector('select[name="type"]').dispatchEvent(new Event('change'));

        // Preview da imagem de capa
        const coverImageInput = document.getElementById('cover_image');
        const uploadPlaceholder = document.getElementById('upload-placeholder');
        const imagePreview = document.getElementById('image-preview');
        const previewImg = document.getElementById('preview-img');
        const removeImageBtn = document.getElementById('remove-image');
        const coverUploadArea = document.getElementById('cover-upload-area');

        coverImageInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    uploadPlaceholder.classList.add('hidden');
                    imagePreview.classList.remove('hidden');
                    coverUploadArea.classList.remove('border-dashed');
                    coverUploadArea.classList.add('border-solid', 'border-purple-400');
                };
                reader.readAsDataURL(file);
            }
        });

        removeImageBtn.addEventListener('click', function() {
            coverImageInput.value = '';
            uploadPlaceholder.classList.remove('hidden');
            imagePreview.classList.add('hidden');
            coverUploadArea.classList.remove('border-solid', 'border-purple-400');
            coverUploadArea.classList.add('border-dashed');
        });

        // Drag and drop
        coverUploadArea.addEventListener('dragover', function(e) {
            e.preventDefault();
            coverUploadArea.classList.add('border-purple-500', 'bg-purple-50');
        });

        coverUploadArea.addEventListener('dragleave', function(e) {
            e.preventDefault();
            coverUploadArea.classList.remove('border-purple-500', 'bg-purple-50');
        });

        coverUploadArea.addEventListener('drop', function(e) {
            e.preventDefault();
            coverUploadArea.classList.remove('border-purple-500', 'bg-purple-50');
            const files = e.dataTransfer.files;
            if (files.length > 0 && files[0].type.startsWith('image/')) {
                coverImageInput.files = files;
                coverImageInput.dispatchEvent(new Event('change'));
            }
        });
    </script>
</body>
</html>
