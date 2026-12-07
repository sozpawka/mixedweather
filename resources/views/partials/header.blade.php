<header class="header">
    <div class="header-inner">
        <a href="{{ url('/') }}" class="header-left">
            <img src="{{ asset('img/logo.png') }}" alt="logo">
            <span class="header-title">MixedWeather</span>
        </a>
        <div class="header-spacer"></div>
        <div class="header-center-right">
            @if(request()->routeIs('admin.*'))
                <span class="header-title header-admin-title">Админ-панель</span>
            @endif
            <div class="header-search">
                <input type="text" placeholder="Впишите город для поиска">
                <button class="search-btn"><img src="{{ asset('img/png/search.png') }}" alt="search"></button>
                <div class="search-dropdown" id="searchDropdown"></div>
            </div>
            <div class="header-right">
                <div class="fav-wrapper">
                    <button class="fav-btn"><img src="{{ asset('img/png/'.($favOpen ? 'arrow-down' : 'star').'.png') }}" class="fav-icon" alt="star"><span> В избранное </span></button>
                    <div class="favorites-dropdown" id="favoritesDropdown"@if($favOpen) style="display:flex"@endif>
                        <div class="fav-not-login" id="favNotLogin"@auth style="display:none"@endauth>
                            <p>Сначала нужно войти</p>
                            <button class="fav-login-btn">Войти</button>
                        </div>
                        <div class="fav-logged" id="favLogged"@if($favOpen) style="display:block"@endif>
                            <form class="fav-add-city" method="POST" action="{{ route('favorites.store') }}">
                                @csrf
                                <button class="fav-add-btn">+</button>
                                <input type="text" name="city" required minlength="2" maxlength="100" placeholder="Впишите город для добавления" value="{{ $errors->hasBag('favorites') ? old('city') : '' }}">
                            </form>
                            @if($errors->hasBag('favorites'))
                                <div class="auth-errors fav-message">
                                    @foreach($errors->getBag('favorites')->all() as $message)
                                        <p>{{ $message }}</p>
                                    @endforeach
                                </div>
                            @elseif(session('favorites_status'))
                                <div class="fav-status">{{ session('favorites_status') }}</div>
                            @endif
                            @unless($favoriteCities->contains(fn ($city) => $city->is_current))
                                <form method="POST" action="{{ route('favorites.current') }}">
                                    @csrf
                                    <button class="fav-current-btn">★ Добавить «{{ $currentCity['name'] }}»</button>
                                </form>
                            @endunless
                            <div class="fav-city-list">
                                @foreach($favoriteCities as $favoriteCity)
                                    <div class="fav-city{{ $favoriteCity->is_current ? ' active' : '' }}">
                                        <a href="{{ url('/') }}?{{ http_build_query(['name' => $favoriteCity->name, 'lat' => $favoriteCity->lat, 'lon' => $favoriteCity->lon]) }}">{{ $favoriteCity->name }}</a>
                                        <form method="POST" action="{{ route('favorites.destroy', $favoriteCity) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="fav-city-remove" title="Удалить из избранного">×</button>
                                        </form>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                <button class="burger-btn">≡</button><button class="profile-btn" id="profileBtn">
                    <img src="{{ asset('img/png/profile.png') }}" alt="profile">
                    <span class="profile-text">Войти</span>
                </button>
            </div>
        </div>
    </div>
    <div class="login-overlay" id="loginOverlay"@if($authModal) style="display:flex"@endif>
        <div class="settings-modal" id="settingsModal">
            <button class="modal-close">×</button>
            <h3>Настройки</h3>
            <div class="setting-item">
                <span>Тема</span>
                <div class="profile-options">
                    <button class="theme-btn{{ $theme === 'light' ? ' active' : '' }}">Светлая</button>
                    <button class="theme-btn{{ $theme === 'dark' ? ' active' : '' }}">Тёмная</button>
                </div>
            </div>
            <div class="profile-divider"></div>
            <div class="setting-item">
                <span>Температура</span>
                <div class="profile-options">
                    <button class="temp-btn{{ $tempUnit === 'C' ? ' active' : '' }}">°C</button>
                    <button class="temp-btn{{ $tempUnit === 'F' ? ' active' : '' }}">°F</button>
                </div>
            </div>
            <div class="settings-not-logged" id="settingsNotLogged">
                <p class="settings-info">Хотите сохранить настройки?</p>
                <button class="login-submit">Войти</button>
                <button class="register-btn">Регистрация</button>
            </div>
            <div class="settings-logged" id="settingsLogged">
                <button class="logout-btn">Выйти</button>
                @if($isAdmin)
                    @if(request()->routeIs('admin.*'))
                        <a href="{{ url('/') }}" class="login-submit" style="display:flex;align-items:center;justify-content:center;text-decoration:none;">На сайт</a>
                    @else
                        <a href="{{ route('admin.news.index') }}" class="login-submit" style="display:flex;align-items:center;justify-content:center;text-decoration:none;">Админ-панель</a>
                    @endif
                @endif
            </div>
        </div>
        <div class="login-modal"@if($authModal === 'login') style="display:flex"@endif>
            <button class="modal-close">×</button>
            <h3>Войти</h3>
            <form class="login-form" method="POST" action="{{ route('login') }}">
                @csrf
                @if($errors->hasBag('login'))
                    <div class="auth-errors">
                        @foreach($errors->getBag('login')->all() as $message)
                            <p>{{ $message }}</p>
                        @endforeach
                    </div>
                @endif
                <input type="email" name="email" required maxlength="255" placeholder="Почта" value="{{ $errors->hasBag('login') ? old('email') : '' }}">
                <input type="password" name="password" required placeholder="Пароль">
                <button class="login-submit">Войти</button>
            </form>
            <button class="register-btn">Регистрация</button>
            <div class="social-login">
                <img src="{{ asset('img/svg/vk.svg') }}" alt="vk">
                <img src="{{ asset('img/svg/ok.svg') }}" alt="ok">
            </div>
            <div class="forgot-password">Забыли пароль от профиля?</div>
        </div>
        <div class="register-modal" id="registerModal"@if($authModal === 'register') style="display:flex"@endif>
            <button class="modal-close">×</button>
            <h3>Регистрация</h3>
            <form class="register-form" method="POST" action="{{ route('register') }}">
                @csrf
                @if($errors->hasBag('register'))
                    <div class="auth-errors">
                        @foreach($errors->getBag('register')->all() as $message)
                            <p>{{ $message }}</p>
                        @endforeach
                    </div>
                @endif
                <input type="text" name="name" required maxlength="100" placeholder="Имя" value="{{ $errors->hasBag('register') ? old('name') : '' }}">
                <input type="email" name="email" required maxlength="255" placeholder="Почта" value="{{ $errors->hasBag('register') ? old('email') : '' }}">
                <input type="password" name="password" required minlength="8" pattern="(?=.*[A-Za-z])(?=.*\d)[!-~]{8,}" title="Минимум 8 символов: латинские буквы и цифры, без русских букв и пробелов" placeholder="Пароль">
                <input type="password" name="password_confirmation" required minlength="8" placeholder="Повторите пароль">
                <button class="register-submit">Зарегистрироваться</button>
            </form>
            <button class="back-login">Назад</button>
        </div>
        <div class="forgot-password-modal" id="forgotPasswordModal"@if($authModal === 'forgot') style="display:flex"@endif>
            <button class="modal-close">×</button>
            <h3>Восстановление доступа</h3>
            <form class="forgot-password-form" method="POST" action="{{ route('recovery.send') }}">
                @csrf
                @if($errors->hasBag('forgot'))
                    <div class="auth-errors">
                        @foreach($errors->getBag('forgot')->all() as $message)
                            <p>{{ $message }}</p>
                        @endforeach
                    </div>
                @endif
                <input type="email" name="email" required maxlength="255" placeholder="Электронная почта" value="{{ $errors->hasBag('forgot') ? old('email') : '' }}">
                <button class="login-submit">Получить код</button>
            </form>
        </div>
        <div class="code-modal" id="codeModal"@if($authModal === 'code') style="display:flex"@endif>
            <button class="modal-close">×</button>
            <h3>Введите код из почты</h3>
            <form class="code-form" method="POST" action="{{ route('recovery.verify') }}">
                @csrf
                @if($errors->hasBag('code'))
                    <div class="auth-errors">
                        @foreach($errors->getBag('code')->all() as $message)
                            <p>{{ $message }}</p>
                        @endforeach
                    </div>
                @endif
                <input type="text" name="code" required pattern="\d{6}" title="Код состоит из 6 цифр" placeholder="Код из почты" inputmode="numeric" maxlength="6" autocomplete="one-time-code">
                <button class="login-submit">Подтвердить</button>
            </form>
        </div>
        <div class="forgot-password-modal" id="resetPasswordModal"@if($authModal === 'reset') style="display:flex"@endif>
            <button class="modal-close">×</button>
            <h3>Новый пароль</h3>
            <form class="forgot-password-form" method="POST" action="{{ route('recovery.reset') }}">
                @csrf
                @if($errors->hasBag('reset'))
                    <div class="auth-errors">
                        @foreach($errors->getBag('reset')->all() as $message)
                            <p>{{ $message }}</p>
                        @endforeach
                    </div>
                @endif
                <input type="password" name="password" required minlength="8" pattern="(?=.*[A-Za-z])(?=.*\d)[!-~]{8,}" title="Минимум 8 символов: латинские буквы и цифры, без русских букв и пробелов" placeholder="Новый пароль">
                <input type="password" name="password_confirmation" required minlength="8" placeholder="Повторите пароль">
                <button class="login-submit">Сохранить пароль</button>
            </form>
        </div>
    </div>
    <form id="logoutForm" method="POST" action="{{ route('logout') }}" hidden>
        @csrf
    </form>
</header>
