<x-guest-layout>
    <div class="mb-6">
        <div class="w-16 h-16 mx-auto bg-gradient-to-br from-blue-100 to-indigo-100 rounded-full flex items-center justify-center text-3xl mb-4">
            ✉️
        </div>
        <h2 class="text-2xl font-bold text-gray-800 mb-2 text-center">Verificar Email</h2>
    </div>

    <div class="mb-6 p-4 bg-blue-50 border-l-4 border-blue-500 rounded-r-lg">
        <p class="text-sm text-gray-700 leading-relaxed">
            Obrigado por se cadastrar! Antes de começar, verifique seu endereço de email clicando no link que acabamos de enviar. Se você não recebeu o email, podemos enviar outro.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-6 p-4 bg-gradient-to-r from-green-50 to-emerald-50 border-l-4 border-green-500 rounded-r-lg flex items-center space-x-3">
            <svg class="w-6 h-6 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <p class="text-sm font-medium text-green-800">
                Um novo link de verificação foi enviado para o endereço de email que você forneceu durante o cadastro.
            </p>
        </div>
    @endif

    <div class="mt-6 space-y-4">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="w-full bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-semibold py-3 px-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-200">
                Reenviar Email de Verificação
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full text-center text-gray-600 hover:text-gray-800 font-medium py-2 transition-colors">
                Sair
            </button>
        </form>
    </div>
</x-guest-layout>
