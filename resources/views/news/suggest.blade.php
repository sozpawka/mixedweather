@extends('layouts.app')

@section('title', 'MixedWeather — Предложить новость')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/docs.css') }}">
    <link rel="stylesheet" href="{{ asset('css/news.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('js/news.js') }}"></script>
@endpush

@section('content')
@php $newsErrors = $errors->hasBag('news'); @endphp
<main class="main">
    <section class="weather-section news-section">
        <section class="feedback-section news-form-section">
            <div class="news-box">
                <div class="upload-image-box">
                    <label for="newsImage">
                        <img src="{{ asset('img/jpg/upload.jpg') }}" class="upload-preview" id="preview" alt="upload">
                    </label>
                    <input type="file" id="newsImage" name="image" form="newsForm" accept="image/*" style="display:none;">
                    @error('image', 'news')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="feedback-form-box">
                    <h2 class="news-title">Создать новость</h2>
                    <form id="newsForm" method="POST" action="{{ route('news.store') }}" enctype="multipart/form-data">
                        @csrf
                        <input type="text" name="name" required maxlength="100" placeholder="Введите ваше имя" value="{{ auth()->check() ? auth()->user()->name : ($newsErrors ? old('name') : '') }}"@auth readonly @endauth>
                        @error('name', 'news')<div class="field-error">{{ $message }}</div>@enderror
                        <input type="email" name="email" required maxlength="255" placeholder="Введите вашу почту" value="{{ auth()->check() ? auth()->user()->email : ($newsErrors ? old('email') : '') }}"@auth readonly @endauth>
                        @error('email', 'news')<div class="field-error">{{ $message }}</div>@enderror
                        <input type="text" name="title" required maxlength="255" placeholder="Заголовок новости" value="{{ $newsErrors ? old('title') : '' }}">
                        @error('title', 'news')<div class="field-error">{{ $message }}</div>@enderror
                        <textarea name="content" required minlength="20" maxlength="10000" placeholder="Описание новости">{{ $newsErrors ? old('content') : '' }}</textarea>
                        @error('content', 'news')<div class="field-error">{{ $message }}</div>@enderror
                        <button type="submit">Предложить новость</button>
                    </form>
                </div>
            </div>
            <div class="news-rules">
                <h3>Правила публикации</h3>
                <ul>
                    <li>Изображение: JPG, PNG или WEBP до 4 МБ, рекомендуемое соотношение сторон — 4:3.</li>
                    <li>Публикация материалов, нарушающих законодательство Российской Федерации, запрещена.</li>
                    <li>Не допускаются оскорбления, спам и рекламные материалы.</li>
                </ul>
            </div>
        </section>
    </section>
</main>
@endsection
