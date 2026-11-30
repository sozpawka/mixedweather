@extends('layouts.app')

@section('title', 'MixedWeather — На завтра')

@section('content')
<main class="main">
    <section class="content-block weather-section">
        <h2>{{ $city['name'] }}@isset($date) {{ $date->copy()->locale('ru')->translatedFormat('j F') }}@endisset</h2>
        @if($error)
            <div class="weather-error">Не удалось получить прогноз погоды. Попробуйте позже.</div>
        @else
            @include('partials.day-table')
        @endif
    </section>
    @include('partials.feedback-form')
</main>
@endsection
