@extends('layouts.app')

@section('title', 'Админ-панель — Пользователи')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pagination.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('js/admin.js') }}"></script>
@endpush

@section('content')
@php $userErrors = $errors->hasBag('user_create'); @endphp
<main class="main">
    <section class="admin-section">
        <div class="admin-title-row">
            <h2>Пользователи</h2>
            <div class="admin-title-right">
                @include('admin.partials.filter', ['route' => 'admin.users.index', 'name' => 'role', 'status' => $role, 'options' => ['all' => 'Все пользователи', 'admin' => 'Администраторы', 'user' => 'Пользователи']])
                <button type="button" class="upload-photo-btn" data-modal-open="createUser">Добавить пользователя</button>
            </div>
        </div>

        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width:22%">Имя</th>
                    <th style="width:30%">Почта</th>
                    <th style="width:14%">Роль</th>
                    <th style="width:16%">Регистрация</th>
                    <th style="width:18%">Действия</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $item)
                    @php $isAdminUser = $item->role?->name === 'admin'; @endphp
                    <tr>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->email }}</td>
                        <td>{{ $isAdminUser ? 'Администратор' : 'Пользователь' }}</td>
                        <td>{{ $item->created_at->format('d.m.Y') }}</td>
                        <td>
                            @if(! $isAdminUser)
                                <div class="admin-actions">
                                    <form method="POST" action="{{ route('admin.users.destroy', $item) }}" onsubmit="return confirm('Удалить пользователя? Его новости, обращения и фотографии останутся на сайте.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="upload-photo-btn admin-danger">Удалить</button>
                                    </form>
                                </div>
                            @else
                                —
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        {{ $users->links('partials.pagination') }}
    </section>
</main>

<dialog class="admin-modal admin-modal-narrow" id="createUser"@if($userErrors) data-open @endif>
    <div class="news-box admin-detail">
        <h2 class="news-title">Добавить пользователя</h2>
        <div class="feedback-form-box">
            <form method="POST" action="{{ route('admin.users.store') }}">
                @csrf
                <input type="text" name="name" placeholder="Имя" value="{{ $userErrors ? old('name') : '' }}">
                @error('name', 'user_create')<div class="field-error">{{ $message }}</div>@enderror
                <input type="email" name="email" placeholder="Почта" value="{{ $userErrors ? old('email') : '' }}">
                @error('email', 'user_create')<div class="field-error">{{ $message }}</div>@enderror
                <input type="password" name="password" placeholder="Пароль (минимум 8 символов)">
                @error('password', 'user_create')<div class="field-error">{{ $message }}</div>@enderror
                <select name="role">
                    <option value="user"@selected(! $userErrors || old('role') !== 'admin')>Пользователь</option>
                    <option value="admin"@selected($userErrors && old('role') === 'admin')>Администратор</option>
                </select>
                @error('role', 'user_create')<div class="field-error">{{ $message }}</div>@enderror
                <button type="submit">Создать пользователя</button>
            </form>
        </div>
    </div>
</dialog>
@endsection
