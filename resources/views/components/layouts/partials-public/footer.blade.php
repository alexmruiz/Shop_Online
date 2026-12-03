@php($catalogRoute = auth()->check() ? 'home' : 'start')

<footer class="public-footer mt-auto">
    <div class="container">
        <div class="row g-4 py-5">
            <div class="col-12 col-lg-5">
                <a class="public-footer__brand" href="{{ route($catalogRoute) }}">
                    <span class="public-footer__brand-mark" aria-hidden="true">
                        <i class="bi bi-bag-heart-fill"></i>
                    </span>
                    <span>
                        <strong>AmR</strong>
                        <small>{{ __('header.shop') }}</small>
                    </span>
                </a>
                <p class="public-footer__description mt-3 mb-0">{{ __('footer.description') }}</p>
            </div>

            <div class="col-6 col-lg-2">
                <h2 class="public-footer__title">{{ __('footer.navigation') }}</h2>
                <ul class="list-unstyled public-footer__links mb-0">
                    <li><a href="{{ route($catalogRoute) }}">{{ __('header.catalog') }}</a></li>
                    @auth
                        <li><a href="{{ route('favorites') }}">{{ __('header.favorites') }}</a></li>
                        <li><a href="{{ route('cart') }}">{{ __('header.cart') }}</a></li>
                    @endauth
                </ul>
            </div>

            <div class="col-6 col-lg-2">
                <h2 class="public-footer__title">{{ __('footer.help') }}</h2>
                <ul class="list-unstyled public-footer__links mb-0">
                    <li><a href="mailto:{{ __('footer.email') }}">{{ __('footer.email_label') }}</a></li>
                    <li><span>{{ __('footer.hours') }}</span></li>
                    <li><span>{{ __('footer.location') }}</span></li>
                </ul>
            </div>

            <div class="col-12 col-lg-3">
                <h2 class="public-footer__title">{{ __('footer.contact') }}</h2>
                <a class="public-footer__contact" href="mailto:{{ __('footer.email') }}">
                    <i class="bi bi-envelope me-2" aria-hidden="true"></i>{{ __('footer.email') }}
                </a>
                <p class="public-footer__contact mb-0">
                    <i class="bi bi-geo-alt me-2" aria-hidden="true"></i>{{ __('footer.location') }}
                </p>
            </div>
        </div>

        <div class="public-footer__bottom d-flex flex-column flex-md-row justify-content-between gap-2 py-3">
            <span>&copy; {{ date('Y') }} AmR. {{ __('footer.rights') }}</span>
            <span>{{ __('footer.tagline') }}</span>
        </div>
    </div>
</footer>
