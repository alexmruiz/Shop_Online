<header class="public-header sticky-top">
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            @php($catalogRoute = auth()->check() ? 'home' : 'start')

            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route($catalogRoute) }}">
                <span class="public-header__brand-mark" aria-hidden="true">
                    <i class="bi bi-bag-heart-fill"></i>
                </span>
                <span class="public-header__brand-copy">
                    <span class="public-header__brand-name">AmR</span>
                    <span class="public-header__brand-description">{{ __('header.shop') }}</span>
                </span>
            </a>

            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#publicNavbar"
                aria-controls="publicNavbar"
                aria-expanded="false"
                aria-label="{{ __('header.toggle_navigation') }}"
            >
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="publicNavbar">
                <ul class="navbar-nav me-auto mb-3 mb-lg-0">
                    <li class="nav-item">
                        <a
                            class="nav-link"
                            href="{{ route($catalogRoute) }}"
                            @if (request()->routeIs($catalogRoute)) aria-current="page" @endif
                        >
                            {{ __('header.catalog') }}
                        </a>
                    </li>
                    @auth
                        <li class="nav-item">
                            <a
                                class="nav-link"
                                href="{{ route('favorites') }}"
                                @if (request()->routeIs('favorites')) aria-current="page" @endif
                            >
                                <i class="bi bi-heart me-1" aria-hidden="true"></i>
                                {{ __('header.favorites') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a
                                class="nav-link"
                                href="{{ route('cart') }}"
                                @if (request()->routeIs('cart')) aria-current="page" @endif
                            >
                                <i class="bi bi-basket3 me-1" aria-hidden="true"></i>
                                {{ __('header.cart') }}
                            </a>
                        </li>
                    @endauth
                </ul>

                <div class="public-header__actions d-flex flex-column flex-lg-row align-items-stretch align-items-lg-center gap-2 gap-lg-3">
                    <livewire:header.select-currency />

                    <div class="dropdown">
                        <button
                            class="btn public-header__utility-button dropdown-toggle"
                            type="button"
                            id="languageMenu"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                            aria-label="{{ __('header.language') }}"
                        >
                            <i class="bi bi-globe2 me-1" aria-hidden="true"></i>
                            {{ strtoupper(app()->getLocale()) }}
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="languageMenu">
                            <li>
                                <a class="dropdown-item" href="{{ route('setLang', ['locale' => 'es']) }}">
                                    {{ __('header.spanish') }}
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('setLang', ['locale' => 'en']) }}">
                                    {{ __('header.english') }}
                                </a>
                            </li>
                        </ul>
                    </div>

                    @guest
                        @if (Route::has('login'))
                            <div class="public-header__guest-actions d-flex gap-2">
                                <a class="btn public-header__login-button" href="{{ route('login') }}">
                                    {{ __('header.login') }}
                                </a>
                                @if (Route::has('register'))
                                    <a class="btn public-header__register-button" href="{{ route('register') }}">
                                        {{ __('header.register') }}
                                    </a>
                                @endif
                            </div>
                        @endif
                    @endguest

                    @auth
                        <div class="dropdown">
                            <button
                                class="btn public-header__account-button dropdown-toggle"
                                type="button"
                                id="userMenu"
                                data-bs-toggle="dropdown"
                                aria-expanded="false"
                            >
                                <i class="bi bi-person-circle me-2" aria-hidden="true"></i>
                                <span>{{ Auth::user()->name }}</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userMenu">
                                <li>
                                    <a class="dropdown-item" href="{{ route('profile') }}">
                                        <i class="bi bi-person me-2" aria-hidden="true"></i>{{ __('header.profile') }}
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('myOrders') }}">
                                        <i class="bi bi-receipt me-2" aria-hidden="true"></i>{{ __('header.my_orders') }}
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="bi bi-box-arrow-right me-2" aria-hidden="true"></i>{{ __('header.logout') }}
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </nav>
</header>
