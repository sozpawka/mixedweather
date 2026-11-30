@extends('layouts.app')

@section('title', 'Админ-панель — Новости')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/news.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pagination.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('js/admin.js') }}"></script>
@endpush

@section('content')
@php $createErrors = $errors->hasBag('news_create'); @endphp
<main class="main">
    <section class="admin-section">
        <div class="admin-title-row">
            <h2>Новости</h2>
            <div class="admin-title-right">
                @include('admin.partials.filter', ['route' => 'admin.news.index', 'options' => ['all' => 'Все новости', 'pending' => 'На рассмотрении', 'approved' => 'Опубликованные', 'rejected' => 'Отклонённые']])
                <button type="button" class="upload-photo-btn" data-modal-open="createNews">Добавить новость</button>
            </div>
        </div>

        @if($news->isEmpty())
            <div class="weather-error">Новостей с таким статусом нет.</div>
        @else
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width:15%">Фото</th>
                        <th style="width:27%">Новость</th>
                        <th style="width:15%">Автор</th>
                        <th style="width:10%">Статус</th>
                        <th style="width:9%">Дата</th>
                        <th style="width:24%">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($news as $item)
                        @php $state = $item->status?->name; @endphp
                        <tr>
                            <td><img class="admin-thumb" src="{{ asset($item->image_path ?? 'img/jpg/news.jpg') }}" alt=""></td>
                            <td>
                                <div class="admin-news-title">{{ $item->title }}</div>
                                <div class="admin-news-text">{{ \Illuminate\Support\Str::limit($item->content, 90) }}</div>
                            </td>
                            <td>
                                {{ $item->user?->name ?? $item->name ?? 'Администратор' }}
                                @if($item->user?->email ?? $item->email)
                                    <div class="admin-news-text">{{ $item->user?->email ?? $item->email }}</div>
                                @endif
                            </td>
                            <td><span class="admin-status admin-status-{{ $state }}">{{ ['pending' => 'На рассмотрении', 'approved' => 'Опубликована', 'rejected' => 'Отклонена'][$state] ?? '—' }}</span></td>
                            <td>{{ $item->created_at->format('d.m.Y') }}<br>{{ $item->created_at->format('H:i') }}</td>
                            <td>
                                <div class="admin-actions">
                                    <button type="button" class="upload-photo-btn" data-modal-open="editNews{{ $item->id }}">Изменить</button>
                                    @if($state !== 'approved')
                                        <form method="POST" action="{{ route('admin.news.approve', $item) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="upload-photo-btn admin-success">Опубликовать</button>
                                        </form>
                                    @endif
                                    @if($state === 'pending')
                                        <form method="POST" action="{{ route('admin.news.reject', $item) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="upload-photo-btn admin-danger">Отклонить</button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('admin.news.destroy', $item) }}" onsubmit="return confirm('Удалить новость?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="upload-photo-btn admin-danger">Удалить</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $news->links('partials.pagination') }}
        @endif
    </section>
</main>

<dialog class="admin-modal" id="createNews"@if($createErrors) data-open @endif>
    <div class="news-box">
        <div class="upload-image-box">
            <label for="createImage">
                <img src="{{ asset('img/jpg/upload.jpg') }}" class="upload-preview" id="createPreview" alt="upload">
            </label>
            <input type="file" id="createImage" name="image" form="createNewsForm" accept="image/*" data-preview="createPreview" style="display:none;">
            @error('image', 'news_create')<div class="field-error">{{ $message }}</div>@enderror
        </div>
        <div class="feedback-form-box">
            <h2 class="news-title">Создать новость</h2>
            <form id="createNewsForm" method="POST" action="{{ route('admin.news.store') }}" enctype="multipart/form-data">
                @csrf
                <input type="text" name="title" placeholder="Заголовок новости" value="{{ $createErrors ? old('title') : '' }}">
                @error('title', 'news_create')<div class="field-error">{{ $message }}</div>@enderror
                <textarea name="content" placeholder="Описание новости">{{ $createErrors ? old('content') : '' }}</textarea>
                @error('content', 'news_create')<div class="field-error">{{ $message }}</div>@enderror
                <button type="submit">Опубликовать новость</button>
            </form>
        </div>
    </div>
</dialog>

@foreach($news as $item)
    @php
        $bag = 'news_edit_'.$item->id;
        $editErrors = $errors->hasBag($bag);
    @endphp
    <dialog class="admin-modal" id="editNews{{ $item->id }}"@if($editErrors) data-open @endif>
        <div class="news-box">
            <div class="upload-image-box">
                <label for="editImage{{ $item->id }}">
                    <img src="{{ asset($item->image_path ?? 'img/jpg/news.jpg') }}" class="upload-preview" id="editPreview{{ $item->id }}" alt="upload">
                </label>
                <input type="file" id="editImage{{ $item->id }}" name="image" form="editNewsForm{{ $item->id }}" accept="image/*" data-preview="editPreview{{ $item->id }}" style="display:none;">
                @error('image', $bag)<div class="field-error">{{ $message }}</div>@enderror
            </div>
            <div class="feedback-form-box">
                <h2 class="news-title">Изменить новость</h2>
                <form id="editNewsForm{{ $item->id }}" method="POST" action="{{ route('admin.news.update', $item) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <input type="text" name="title" placeholder="Заголовок новости" value="{{ $editErrors ? old('title') : $item->title }}">
                    @error('title', $bag)<div class="field-error">{{ $message }}</div>@enderror
                    <textarea name="content" placeholder="Описание новости">{{ $editErrors ? old('content') : $item->content }}</textarea>
                    @error('content', $bag)<div class="field-error">{{ $message }}</div>@enderror
                    <button type="submit">Сохранить изменения</button>
                </form>
            </div>
        </div>
    </dialog>
@endforeach
@endsection
