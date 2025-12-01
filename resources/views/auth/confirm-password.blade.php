<x-guest-layout>
    <div class="mb-6">
        <div class="w-16 h-16 mx-auto bg-gradient-to-br from-yellow-100 to-orange-100 rounded-full flex items-center justify-center text-3xl mb-4">
            🛡️
        </div>
        <h2 class="text-2xl font-bold text-gray-800 mb-2 text-center">Confirmar Senha</h2>
        <p class="text-gray-600 text-sm text-center">
            Esta é uma área segura da aplicação. Por favor, confirme sua senha antes de continuar.
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <!-- Password -->
        <div class="mb-6">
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

        <div class="flex justify-end mt-6">
            <button type="submit" class="w-full bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-semibold py-3 px-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-200">
                Confirmar
            </button>
        </div>
    </form>
</x-guest-layout>
