<x-guest-layout>
    <div class="mb-6">
        <div class="w-16 h-16 mx-auto bg-gradient-to-br from-purple-100 to-indigo-100 rounded-full flex items-center justify-center text-3xl mb-4">
            🔒
        </div>
        <h2 class="text-2xl font-bold text-gray-800 mb-2 text-center">Esqueceu sua senha?</h2>
        <p class="text-gray-600 text-sm text-center">
            Sem problemas! Informe seu email e enviaremos um link para redefinir sua senha.
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div class="mb-6">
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
                   placeholder="seu@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-6">
            <button type="submit" class="block w-full text-center bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-semibold py-3 rounded-xl transition-all duration-200 shadow-md hover:shadow-lg">
                Enviar Link de Redefinição
            </button>
        </div>
    </form>

    <div class="mt-6 text-center">
        <a href="{{ route('login') }}" class="text-sm text-purple-600 hover:text-purple-700 font-medium transition-colors">
            ← Voltar para o login
        </a>
    </div>
</x-guest-layout>
