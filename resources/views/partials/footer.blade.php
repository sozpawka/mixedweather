<footer class="footer">
    <div class="footer-inner">
        @unless(request()->routeIs('admin.*'))
            <div class="footer-top">
                <nav class="footer-nav">
                    <a class="{{ request()->is('agreement') ? 'active' : '' }}" href="{{ url('/agreement') }}">Соглашение</a>
                    <a class="{{ request()->is('privacy') ? 'active' : '' }}" href="{{ url('/privacy') }}">Конфиденциальность</a>
                    <a class="{{ request()->is('sources') ? 'active' : '' }}" href="{{ url('/sources') }}">Источники</a>
                    <a class="{{ request()->is('news/suggest') ? 'active' : '' }}" href="{{ url('/news/suggest') }}">Предложить новость</a>
                    <a class="{{ request()->is('news') ? 'active' : '' }}" href="{{ url('/news') }}">Все новости</a>
                </nav>
            </div>
            <div class="footer-line"></div>
        @endunless
        <div class="footer-bottom">
            <a href="{{ url('/') }}" class="footer-bottom-left">
                <img src="{{ asset('img/logo.png') }}" alt="logo">
                <span>MixedWeather</span>
            </a>
            <p>© 2026 Погода в России</p>
        </div>
    </div>
</footer>
