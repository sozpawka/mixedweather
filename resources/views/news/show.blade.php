@extends('layouts.app')

@section('title', $news->title.' — MixedWeather')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/newsArticle.css') }}">
@endpush

@section('content')
@php
    $paragraphs = preg_split('/\R{2,}/', trim($news->content));
    $top = array_slice($paragraphs, 0, 4);
    $bottom = array_slice($paragraphs, 4);
@endphp
<main class="main">
    <section class="content-block news-section">
        <h2>{{ $news->title }}</h2>
        <div class="news-article">
            <div class="news-top">
                <div class="news-image">
                    <img src="{{ asset($news->image_path ?? 'img/jpg/news.jpg') }}" alt="{{ $news->title }}">
                </div>
                <div class="news-text">
                    @foreach($top as $paragraph)
                        <p>{!! nl2br(e($paragraph)) !!}</p>
                    @endforeach
                </div>
            </div>
            @if($bottom)
                <div class="news-bottom">
                    @foreach($bottom as $paragraph)
                        <p>{!! nl2br(e($paragraph)) !!}</p>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</main>
@endsection
