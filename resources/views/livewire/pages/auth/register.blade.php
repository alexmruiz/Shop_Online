<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.app_public')] class extends Component
{
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Handle an incoming registration request.
     */
    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        event(new Registered($user = User::create($validated)));

        Auth::login($user);

        session()->flash('success', 'Bienvenido, ' . Auth::user()->name . '!');

        $this->redirect(route('home'));

    }
}; ?>

<div class="row justify-content-center py-3 py-md-5">
    <div class="col-12 col-md-8 col-lg-6 col-xl-5">
        <section class="auth-card card border-0 rounded-4 shadow-sm">
            <header class="auth-card__header">
                <span class="auth-card__header-icon" aria-hidden="true">
                    <i class="bi bi-person-plus"></i>
                </span>
                <div>
                    <span class="auth-card__eyebrow">{{ __('header.register') }}</span>
                    <h1 class="auth-card__title mt-2 mb-1">{{ __('Register') }}</h1>
                    <p class="auth-card__description mb-0">{{ __('home.guest_purchase_notice') }}</p>
                </div>
            </header>
            <div class="card-body p-4 p-md-5">
                <form wire:submit="register" novalidate>
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">{{ __('Name') }}</label>
                        <input wire:model.blur="name" id="name" class="form-control form-control-lg @error('name') is-invalid @enderror" type="text" name="name" required autofocus autocomplete="name">
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">{{ __('Email') }}</label>
                        <input wire:model.blur="email" id="email" class="form-control form-control-lg @error('email') is-invalid @enderror" type="email" name="email" required autocomplete="username">
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">{{ __('Password') }}</label>
                        <input wire:model.blur="password" id="password" class="form-control form-control-lg @error('password') is-invalid @enderror" type="password" name="password" required autocomplete="new-password">
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label fw-semibold">{{ __('Confirm Password') }}</label>
                        <input wire:model.blur="password_confirmation" id="password_confirmation" class="form-control form-control-lg @error('password_confirmation') is-invalid @enderror" type="password" name="password_confirmation" required autocomplete="new-password">
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>

                    <button type="submit" wire:loading.attr="disabled" wire:target="register" class="btn btn-primary btn-lg w-100">
                        <span wire:loading.remove wire:target="register">{{ __('Register') }}</span>
                        <span wire:loading wire:target="register">
                            <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>
                            {{ __('Register') }}
                        </span>
                    </button>
                </form>

                <p class="auth-card__footer text-center text-muted mb-0 mt-4 pt-4">
                    {{ __('Already registered?') }}
                    <a href="{{ route('login') }}" wire:navigate class="fw-semibold text-primary">{{ __('Log in') }}</a>
                </p>
            </div>
        </section>
    </div>
</div>
