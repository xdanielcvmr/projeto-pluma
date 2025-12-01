<x-guest-layout>
    <div class="mb-6">
        <div class="w-16 h-16 mx-auto bg-gradient-to-br from-green-100 to-emerald-100 rounded-full flex items-center justify-center text-3xl mb-4">
            🔑
        </div>
        <h2 class="text-2xl font-bold text-gray-800 mb-2 text-center">Redefinir Senha</h2>
        <p class="text-gray-600 text-sm text-center">
            Crie uma nova senha para sua conta
        </p>
    </div>

    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div class="mb-4">
            <label class="block text-sm font-semibold text-gray-700 mb-2" for="email">
                Email
            </label>
            <input id="email"
                   class="block mt-1 w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200"
                   type="email"
                   name="email"
                   :value="old('email', $request->email)"
                   required
                   autofocus
                   autocomplete="username"
                   placeholder="seu@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mb-4">
            <label class="block text-sm font-semibold text-gray-700 mb-2" for="password">
                Nova Senha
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
        <div class="mb-6">
            <label class="block text-sm font-semibold text-gray-700 mb-2" for="password_confirmation">
                Confirmar Nova Senha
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

        <div class="flex items-center justify-end mt-6">
            <button type="submit" class="w-full bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white font-semibold py-3 px-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-200">
                Redefinir Senha
            </button>
        </div>
    </form>

    <div class="mt-6 text-center">
        <a href="{{ route('login') }}" class="text-sm text-purple-600 hover:text-purple-700 font-medium transition-colors">
            ← Voltar para o login
        </a>
    </div>
</x-guest-layout>
