<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        // Autenticar al usuario
        $this->form->authenticate();

        // Obtener el usuario autenticado
        $user = Auth::user();

        // Regenerar la sesión
        Session::regenerate();

        // Verificar el rol y redirigir
        if ($user && trim($user->role) === 'admin') {
            $this->redirect(route('dashboard'));
        } else {
            $this->redirect(route('home'));
        }
    }
}; ?>

<div>
    <div class="mb-8">
        <span class="inline-flex items-center gap-2 rounded-full bg-cyan-50 px-3 py-1 text-xs font-semibold uppercase tracking-wider text-cyan-800">
            <span class="h-1.5 w-1.5 rounded-full bg-cyan-500"></span>
            {{ __('auth.login_eyebrow') }}
        </span>
        <h1 class="mt-5 text-3xl font-bold tracking-tight text-slate-900">{{ __('auth.login_title') }}</h1>
        <p class="mt-2 text-sm leading-6 text-slate-600">{{ __('auth.login_description') }}</p>
    </div>

    <x-auth-session-status class="mb-5" :status="session('status')" />

    <form wire:submit="login" class="space-y-5" novalidate>
        <div>
            <label for="email" class="mb-2 block text-sm font-medium text-slate-700">{{ __('Email') }}</label>
            <input
                wire:model.blur="form.email"
                id="email"
                name="email"
                type="email"
                required
                autofocus
                autocomplete="username"
                placeholder="{{ __('auth.email_placeholder') }}"
                aria-invalid="{{ $errors->has('form.email') ? 'true' : 'false' }}"
                aria-describedby="email-error"
                class="block w-full rounded-xl border px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:ring-4 {{ $errors->has('form.email') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-100' : 'border-slate-200 focus:border-cyan-500 focus:ring-cyan-100' }}"
            />
            <div id="email-error" aria-live="polite">
                <x-input-error :messages="$errors->get('form.email')" class="mt-2" />
            </div>
        </div>

        <div>
            <div class="mb-2 flex items-center justify-between gap-3">
                <label for="password" class="block text-sm font-medium text-slate-700">{{ __('Password') }}</label>
                @if (Route::has('password.request'))
                    <a class="text-xs font-semibold text-cyan-700 transition hover:text-cyan-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cyan-600" href="{{ route('password.request') }}" wire:navigate>
                        {{ __('Forgot your password?') }}
                    </a>
                @endif
            </div>
            <input
                wire:model.blur="form.password"
                id="password"
                name="password"
                type="password"
                required
                autocomplete="current-password"
                aria-invalid="{{ $errors->has('form.password') ? 'true' : 'false' }}"
                aria-describedby="password-error"
                class="block w-full rounded-xl border px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:ring-4 {{ $errors->has('form.password') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-100' : 'border-slate-200 focus:border-cyan-500 focus:ring-cyan-100' }}"
            />
            <div id="password-error" aria-live="polite">
                <x-input-error :messages="$errors->get('form.password')" class="mt-2" />
            </div>
        </div>

        <div class="flex items-center justify-between pt-1">
            <label for="remember" class="inline-flex cursor-pointer items-center gap-2.5 text-sm text-slate-600">
                <input wire:model="form.remember" id="remember" type="checkbox" class="h-4 w-4 rounded border-slate-300 text-cyan-700 shadow-sm focus:ring-cyan-600" name="remember">
                <span>{{ __('Remember me') }}</span>
            </label>
        </div>

        <button
            type="submit"
            wire:loading.attr="disabled"
            wire:target="login"
            class="flex w-full items-center justify-center rounded-xl bg-slate-900 px-4 py-3.5 text-sm font-semibold text-white shadow-lg shadow-slate-900/15 transition hover:bg-slate-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-900 disabled:cursor-wait disabled:opacity-70"
        >
            <span wire:loading.remove wire:target="login">{{ __('Log in') }}</span>
            <span wire:loading wire:target="login">{{ __('auth.login_loading') }}</span>
        </button>
    </form>

    <p class="mt-7 border-t border-slate-100 pt-6 text-center text-sm text-slate-600">
        {{ __('auth.no_account') }}
        <a href="{{ route('register') }}" wire:navigate class="font-semibold text-cyan-700 transition hover:text-cyan-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cyan-600">
            {{ __('Register') }}
        </a>
    </p>
</div>
