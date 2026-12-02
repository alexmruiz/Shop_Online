<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-900 antialiased">
        <main class="relative flex min-h-screen items-center justify-center overflow-hidden bg-slate-50 px-4 py-10 sm:px-6">
            <div aria-hidden="true" class="pointer-events-none absolute -left-32 -top-32 h-80 w-80 rounded-full bg-cyan-100/70 blur-3xl"></div>
            <div aria-hidden="true" class="pointer-events-none absolute -bottom-40 -right-24 h-96 w-96 rounded-full bg-indigo-100/70 blur-3xl"></div>

            <div class="relative w-full max-w-lg">
                <a href="/" wire:navigate class="mb-8 flex items-center justify-center gap-3 text-slate-900">
                    <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-slate-900 shadow-lg shadow-slate-900/15">
                        <x-application-logo class="h-7 w-7 fill-current text-white" />
                    </span>
                    <span class="text-xl font-bold tracking-tight">Tienda AmR</span>
                </a>

                <section class="rounded-3xl border border-white/80 bg-white/90 p-6 shadow-xl shadow-slate-900/5 backdrop-blur sm:p-10">
                    {{ $slot }}
                </section>

                <p class="mt-6 text-center text-xs text-slate-500">
                    {{ __('All rights reserved.') }} &copy; {{ date('Y') }} Tienda AmR
                </p>
            </div>
        </main>
    </body>
</html>
