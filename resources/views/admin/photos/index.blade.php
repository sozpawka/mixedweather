@extends('layouts.app')

@section('title', 'Админ-панель — Заявки на фото')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pagination.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('js/admin.js') }}"></script>
@endpush

@section('content')
@php $photoErrors = $errors->hasBag('photo_create'); @endphp
<main class="main">
    <section class="admin-section">
        <div class="admin-title-row">
            <h2>Заявки на фото</h2>
            <div class="admin-title-right">
                @include('admin.partials.filter', ['route' => 'admin.photos.index', 'options' => ['all' => 'Все заявки', 'pending' => 'На рассмотрении', 'approved' => 'Опубликованные', 'rejected' => 'Отклонённые']])
                <button type="button" class="upload-photo-btn" data-modal-open="createPhoto">Добавить фото</button>
            </div>
        </div>

        @if($photos->isEmpty())
            <div class="weather-error">Заявок с таким статусом нет.</div>
        @else
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width:26%">Фото</th>
                        <th style="width:24%">Автор</th>
                        <th style="width:14%">Статус</th>
                        <th style="width:12%">Дата</th>
                        <th style="width:24%">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($photos as $item)
                        @php $state = $item->status?->name; @endphp
                        <tr>
                            <td><a href="{{ asset($item->image_path) }}" target="_blank"><img class="admin-thumb admin-thumb-large" src="{{ asset($item->image_path) }}" alt=""></a></td>
                            <td>
                                {{ $item->user?->name ?? $item->name ?? '—' }}
                                @if($item->user?->email ?? $item->email)
                                    <div class="admin-news-text">{{ $item->user?->email ?? $item->email }}</div>
                                @endif
                            </td>
                            <td><span class="admin-status admin-status-{{ $state }}">{{ ['pending' => 'На рассмотрении', 'approved' => 'Опубликована', 'rejected' => 'Отклонена'][$state] ?? '—' }}</span></td>
                            <td>{{ $item->created_at->format('d.m.Y') }}<br>{{ $item->created_at->format('H:i') }}</td>
                            <td>
                                <div class="admin-actions">
                                    @if($state !== 'approved')
                                        <form method="POST" action="{{ route('admin.photos.approve', $item) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="upload-photo-btn admin-success">Опубликовать</button>
                                        </form>
                                    @endif
                                    @if($state === 'pending')
                                        <form method="POST" action="{{ route('admin.photos.reject', $item) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="upload-photo-btn admin-danger">Отклонить</button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('admin.photos.destroy', $item) }}" onsubmit="return confirm('Удалить фотографию?')">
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
            {{ $photos->links('partials.pagination') }}
        @endif
    </section>
</main>

<dialog class="admin-modal" id="createPhoto"@if($photoErrors) data-open @endif>
    <div class="news-box">
        <div class="upload-image-box">
            <label for="createPhotoFile">
                <img src="{{ asset('img/jpg/upload.jpg') }}" class="upload-preview" id="createPhotoPreview" alt="upload">
            </label>
            <input type="file" id="createPhotoFile" name="photo" form="createPhotoForm" accept="image/*" data-preview="createPhotoPreview" style="display:none;">
            @error('photo', 'photo_create')<div class="field-error">{{ $message }}</div>@enderror
        </div>
        <div class="feedback-form-box">
            <h2 class="news-title">Добавить фотографию</h2>
            <div class="admin-detail-text">Выберите фото, нажав на картинку слева. Оно сразу появится в галерее на главной странице.</div>
            <form id="createPhotoForm" method="POST" action="{{ route('admin.photos.store') }}" enctype="multipart/form-data">
                @csrf
                <button type="submit">Опубликовать фото</button>
            </form>
        </div>
    </div>
</dialog>
@endsection
