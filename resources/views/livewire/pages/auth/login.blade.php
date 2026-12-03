<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.app_public')] class extends Component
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

<div class="row justify-content-center py-3 py-md-5">
    <div class="col-12 col-md-8 col-lg-6 col-xl-5">
        <section class="auth-card card border-0 rounded-4 shadow-sm">
            <header class="auth-card__header">
                <span class="auth-card__header-icon" aria-hidden="true">
                    <i class="bi bi-person-check"></i>
                </span>
                <div>
                    <span class="auth-card__eyebrow">{{ __('auth.login_eyebrow') }}</span>
                    <h1 class="auth-card__title mt-2 mb-1">{{ __('auth.login_title') }}</h1>
                    <p class="auth-card__description mb-0">{{ __('auth.login_description') }}</p>
                </div>
            </header>
            <div class="card-body p-4 p-md-5">
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form wire:submit="login" novalidate>
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">{{ __('Email') }}</label>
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
                            class="form-control form-control-lg @error('form.email') is-invalid @enderror"
                        >
                        <div id="email-error" aria-live="polite">
                            <x-input-error :messages="$errors->get('form.email')" class="mt-2" />
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center gap-2">
                            <label for="password" class="form-label fw-semibold">{{ __('Password') }}</label>
                            @if (Route::has('password.request'))
                                <a class="small fw-semibold text-primary" href="{{ route('password.request') }}" wire:navigate>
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
                            class="form-control form-control-lg @error('form.password') is-invalid @enderror"
                        >
                        <div id="password-error" aria-live="polite">
                            <x-input-error :messages="$errors->get('form.password')" class="mt-2" />
                        </div>
                    </div>

                    <div class="form-check mb-4">
                        <input wire:model="form.remember" id="remember" type="checkbox" class="form-check-input" name="remember">
                        <label for="remember" class="form-check-label text-muted">{{ __('Remember me') }}</label>
                    </div>

                    <button
                        type="submit"
                        wire:loading.attr="disabled"
                        wire:target="login"
                        class="btn btn-primary btn-lg w-100"
                    >
                        <span wire:loading.remove wire:target="login">{{ __('Log in') }}</span>
                        <span wire:loading wire:target="login">
                            <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>
                            {{ __('auth.login_loading') }}
                        </span>
                    </button>
                </form>

                <p class="auth-card__footer text-center text-muted mb-0 mt-4 pt-4">
                    {{ __('auth.no_account') }}
                    <a href="{{ route('register') }}" wire:navigate class="fw-semibold text-primary">
                        {{ __('Register') }}
                    </a>
                </p>
            </div>
        </section>
    </div>
</div>
