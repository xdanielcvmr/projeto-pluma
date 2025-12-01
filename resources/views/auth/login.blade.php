<x-guest-layout>
    <!-- Status da Sessão -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-2">Bem-vindo de volta!</h2>
        <p class="text-gray-600 text-sm">Entre para continuar explorando obras incríveis</p>
    </div>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email -->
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
                   autofocus
                   autocomplete="username"
                   placeholder="seu@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Senha -->
        <div class="mb-4">
            <label class="block text-sm font-semibold text-gray-700 mb-2" for="password">
                Senha
            </label>
            <input id="password"
                   class="block mt-1 w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200"
                   type="password"
                   name="password"
                   required
                   autocomplete="current-password"
                   placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Lembrar de mim -->
        <div class="flex items-center justify-between mb-6">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me"
                       type="checkbox"
                       class="rounded border-gray-300 text-purple-600 shadow-sm focus:ring-purple-500 w-4 h-4"
                       name="remember">
                <span class="ml-2 text-sm text-gray-600">Lembrar de mim</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm text-purple-600 hover:text-purple-700 font-medium transition-colors" href="{{ route('password.request') }}">
                    Esqueceu a senha?
                </a>
            @endif
        </div>

        <button type="submit" class="w-full bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-semibold py-3 px-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-200">
            Entrar
        </button>

        <!-- Área de Cadastro -->
        <div class="mt-6 pt-6 border-t border-gray-200 text-center">
            <p class="text-sm text-gray-600 mb-2">
                Ainda não tem uma conta?
            </p>
            <a href="{{ route('register') }}" class="text-purple-600 hover:text-purple-700 font-semibold transition-colors">
                Criar nova conta →
            </a>
        </div>
    </form>
</x-guest-layout>
