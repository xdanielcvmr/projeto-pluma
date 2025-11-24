<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // Cria o usuário salvando se é Autor ou não
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            // O campo checkbox vem como '1' se marcado, ou null se não marcado
            'is_author' => $request->has('is_author'),
        ]);

        event(new Registered($user));

        Auth::login($user);

        // LÓGICA DE REDIRECIONAMENTO INTELIGENTE
        if ($user->is_author) {
            // Se for autor, vai para o Painel de Gestão
            return redirect('/dashboard');
        }

        // Se for leitor, vai para a Home/Vitrine
        return redirect('/');
    }
}