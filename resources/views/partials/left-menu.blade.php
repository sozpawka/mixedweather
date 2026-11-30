<aside class="left-menu">
    <ul>
        @if(request()->routeIs('admin.*'))
            <li class="{{ request()->routeIs('admin.news.*') ? 'active' : '' }}"><a href="{{ route('admin.news.index') }}">Новости</a></li>
            <li class="{{ request()->routeIs('admin.photos.*') ? 'active' : '' }}"><a href="{{ route('admin.photos.index') }}">Заявки на фото</a></li>
            <li class="{{ request()->routeIs('admin.feedback.*') ? 'active' : '' }}"><a href="{{ route('admin.feedback.index') }}">Обратная связь</a></li>
            <li class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}"><a href="{{ route('admin.users.index') }}">Пользователи</a></li>
        @else
            <li class="{{ request()->is('/') ? 'active' : '' }}"><a href="{{ url('/') }}">Главная</a> </li>
            <li class="{{ request()->is('tomorrow') ? 'active' : '' }}"><a href="{{ url('/tomorrow') }}">На завтра</a> </li>
            <li class="{{ request()->is('3days') ? 'active' : '' }}"><a href="{{ url('/3days') }}">На три дня</a> </li>
            <li class="{{ request()->is('week') ? 'active' : '' }}"><a href="{{ url('/week') }}">На неделю</a> </li>
            <li class="{{ request()->is('month') ? 'active' : '' }}"><a href="{{ url('/month') }}">На месяц</a> </li>
            <li class="{{ request()->is('map') ? 'active' : '' }}"><a href="{{ url('/map') }}">На карте</a> </li>
        @endif
    </ul>
</aside>
