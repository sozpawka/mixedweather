@extends('layouts.app')

@section('content')
@php $galleryErrors = $errors->hasBag('gallery'); @endphp
<main class="main">
    <section class="weather-section">
        <h2>{{ $city['name'] }}@isset($date) {{ $date->copy()->locale('ru')->translatedFormat('j F') }}@endisset</h2>
        @if($error)
            <div class="weather-error">Не удалось получить прогноз погоды. Попробуйте позже.</div>
        @else
            @include('partials.day-table')
        @endif
    </section>
    @php
        $coords = collect(config('map.cities'))->keyBy(0);
        $cityUrl = fn ($name) => url('/').'?'.http_build_query(['name' => $name, 'lat' => $coords[$name][1], 'lon' => $coords[$name][2]]);
    @endphp
    <section class="cities-section">
        <h3>Популярные города в поиске для погоды</h3>
        <div class="citiesBlock">
            <div class="citiesWrapper">
                <div class="citiesRow">
                    <a href="{{ $cityUrl('Томск') }}" class="cityLink">Томск</a>
                    <a href="{{ $cityUrl('Новосибирск') }}" class="cityLink last">Новосибирск</a>
                    <a href="{{ $cityUrl('Кемерово') }}" class="cityLink">Кемерово</a>
                    <a href="{{ $cityUrl('Омск') }}" class="cityLink">Омск</a>
                </div>
                <div class="citiesRow">
                    <a href="{{ $cityUrl('Красноярск') }}" class="cityLink last">Красноярск</a>
                    <a href="{{ $cityUrl('Иркутск') }}" class="cityLink">Иркутск</a>
                    <a href="{{ $cityUrl('Барнаул') }}" class="cityLink">Барнаул</a>
                    <a href="{{ $cityUrl('Новокузнецк') }}" class="cityLink last">Новокузнецк</a>
                </div>
                <div class="citiesRow">
                    <a href="{{ $cityUrl('Тюмень') }}" class="cityLink">Тюмень</a>
                    <a href="{{ $cityUrl('Челябинск') }}" class="cityLink">Челябинск</a>
                    <a href="{{ $cityUrl('Ижевск') }}" class="cityLink">Ижевск</a>
                    <a href="{{ $cityUrl('Пермь') }}" class="cityLink">Пермь</a>
                </div>
                <div class="citiesRow">
                    <a href="{{ $cityUrl('Москва') }}" class="cityLink">Москва</a>
                    <a href="{{ $cityUrl('Санкт-Петербург') }}" class="cityLink last">Санкт-Петербург</a>
                    <a href="{{ $cityUrl('Владивосток') }}" class="cityLink last">Владивосток</a>
                </div>
            </div>
        </div>
    </section>
    @if($galleryPhotos->isNotEmpty())
        <section class="gallery-section">
            <div class="gallerySlider">
                <button class="galleryBtn galleryPrevBtn">‹</button>
                <div class="galleryTrack">
                    @foreach($galleryPhotos as $photo)
                        <img src="{{ asset($photo->image_path) }}" alt="gallery-{{ $loop->iteration }}" class="gallerySlide{{ $loop->index === 2 ? ' currentSlide' : '' }}">
                    @endforeach
                </div>
                <button class="galleryBtn galleryNextBtn">›</button>
            </div>
            <button class="upload-photo-btn" id="uploadPhotoBtn">Предложить свою фотографию</button>
        </section>
    @else
        <section class="gallery-section">
            <button class="upload-photo-btn" id="uploadPhotoBtn">Предложить свою фотографию</button>
        </section>
    @endif
    <div class="imageModal">
        <img src="" alt="Увеличенное изображение">
    </div>
    <div class="upload-overlay{{ $galleryErrors ? ' active' : '' }}" id="uploadOverlay">
        <div class="news-box">
            <div class="upload-image-box">
                <img src="{{ asset('img/jpg/upload.jpg') }}" class="upload-preview" id="preview" alt="upload">
                <input type="file" id="newsImage" name="photo" form="uploadForm" accept="image/*" required>
                <div class="upload-overlay-text">Загрузить фото</div>
                @error('photo', 'gallery')<div class="field-error">{{ $message }}</div>@enderror
            </div>
            <div class="feedback-form-box">
                <h3>Расскажите о себе подробнее, чтобы мы могли с вами связаться</h3>
                <form id="uploadForm" method="POST" action="{{ route('gallery.store') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="text" name="name" required maxlength="100" placeholder="Как к вам обращаться" value="{{ auth()->check() ? auth()->user()->name : ($galleryErrors ? old('name') : '') }}"@auth readonly @endauth>
                    @error('name', 'gallery')<div class="field-error">{{ $message }}</div>@enderror
                    <input type="email" name="email" required maxlength="255" placeholder="Ваша почта" value="{{ auth()->check() ? auth()->user()->email : ($galleryErrors ? old('email') : '') }}"@auth readonly @endauth>
                    @error('email', 'gallery')<div class="field-error">{{ $message }}</div>@enderror
                    <button type="submit">Отправить фото</button>
                </form>
            </div>
        </div>
    </div>
    @include('partials.feedback-form')
</main>
@endsection
