@extends('layouts.app')

@section('title', 'Новости — MixedWeather')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/newsDashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/docs.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pagination.css') }}">
@endpush

@section('content')
@php $sizes = ['news-item-full', 'news-item-half', 'news-item-half', '', '', 'news-item-wide']; @endphp
<main class="main">
    <section class="news-section">
        <h2>Новости</h2>
        @if($news->isEmpty())
            <div class="weather-error">Новостей пока нет.</div>
        @else
            <div class="news-grid">
                @foreach($news as $i => $item)
                    <a href="{{ route('news.show', $item) }}" class="news-item {{ $sizes[$i % 6] }}" style="background-image: url('{{ asset($item->image_path ?? 'img/jpg/news.jpg') }}');">
                        <div class="news-item-content">
                            <h3>{{ $item->title }}</h3>
                            @if($i % 6 === 0)
                                <p>{{ \Illuminate\Support\Str::limit($item->content, 220) }}</p>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>
            {{ $news->links('partials.pagination') }}
        @endif
    </section>
</main>
@endsection
