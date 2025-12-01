<x-guest-layout>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-2">Criar conta</h2>
        <p class="text-gray-600 text-sm">Junte-se à nossa comunidade de leitores e autores</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div class="mb-4">
            <label class="block text-sm font-semibold text-gray-700 mb-2" for="name">
                Nome Completo
            </label>
            <input id="name"
                   class="block mt-1 w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200"
                   type="text"
                   name="name"
                   :value="old('name')"
                   required
                   autofocus
                   autocomplete="name"
                   placeholder="Seu nome completo" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mb-4">
            <label class="block text-sm font-semibold text-gray-700 mb-2" for="email">
                Email
            </label>
            <input id="email"
                   class="block mt-1 w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200"
                   type="email"
                   name="email"
                   :value="old('email')"
                   required
                   autocomplete="username"
                   placeholder="seu@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mb-4">
            <label class="block text-sm font-semibold text-gray-700 mb-2" for="password">
                Senha
            </label>
            <input id="password"
                   class="block mt-1 w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200"
                   type="password"
                   name="password"
                   required
                   autocomplete="new-password"
                   placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mb-4">
            <label class="block text-sm font-semibold text-gray-700 mb-2" for="password_confirmation">
                Confirmar Senha
            </label>
            <input id="password_confirmation"
                   class="block mt-1 w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200"
                   type="password"
                   name="password_confirmation"
                   required
                   autocomplete="new-password"
                   placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <!-- Checkbox para Autor -->
        <div class="mb-6 p-4 bg-gradient-to-r from-purple-50 to-indigo-50 rounded-xl border border-purple-100">
            <label for="is_author" class="inline-flex items-start cursor-pointer">
                <input id="is_author"
                       type="checkbox"
                       class="rounded border-gray-300 text-purple-600 shadow-sm focus:ring-purple-500 w-5 h-5 mt-0.5"
                       name="is_author"
                       value="1">
                <div class="ml-3">
                    <span class="text-sm font-semibold text-gray-800 block">Sou um escritor e quero vender minhas obras</span>
                    <p class="text-xs text-gray-600 mt-1">Marque apenas se você pretende publicar livros. Leitores não precisam marcar.</p>
                </div>
            </label>
        </div>

        <button type="submit" class="w-full bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-semibold py-3 px-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-200 mb-4">
            Criar Conta
        </button>

        <div class="text-center pt-4 border-t border-gray-200">
            <p class="text-sm text-gray-600 mb-2">
                Já tem uma conta?
            </p>
            <a class="text-purple-600 hover:text-purple-700 font-semibold transition-colors" href="{{ route('login') }}">
                Fazer login →
            </a>
        </div>
    </form>
</x-guest-layout>
