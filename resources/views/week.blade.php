@extends('layouts.app')

@section('title', 'MixedWeather — На неделю')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/week.css') }}">
    <link rel="stylesheet" href="{{ asset('css/threeDays.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('js/weekModal.js') }}"></script>
@endpush

@section('content')
<main class="main">
    <div class="container main-grid">
        <section class="content">
            <h2>{{ $city['name'] }} прогноз на неделю</h2>
            @if($error)
                <div class="weather-error">Не удалось получить прогноз погоды. Попробуйте позже.</div>
            @else
                <div class="week-list">
                    @foreach($days as $i => $day)
                        <div class="week-item">
                            <div class="week-date">
                                <span class="week-day">{{ $day['weekday'] }}</span>
                                <span class="week-full-date">{{ $day['short_date'] }}</span>
                            </div>
                            <div class="week-main">
                                <img src="{{ asset('img/svg/'.$day['icon'].'.svg') }}" alt="{{ $day['description'] }}">
                                <div class="week-text">
                                    <span class="week-desc">{{ $day['description'] }}</span>
                                </div>
                                <div class="week-temp temp">
                                    <span>Макс: {{ $day['max'] }}</span>
                                    <span>Мин: {{ $day['min'] }}</span>
                                </div>
                            </div>
                            <div class="week-extra">
                                <span>Влж: {{ $day['humidity'] }}%</span>
                                <span>{{ $day['wind_short'] }} {{ $day['wind_ms'] }} м/с</span>
                            </div>
                            <button class="week-more-btn" data-modal="dayModal{{ $i }}">Подробнее</button>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
    @include('partials.feedback-form')
</main>
@unless($error)
    @foreach($days as $i => $day)
        <div class="modal-overlay" id="dayModal{{ $i }}">
            <div class="modal-content">
                <div class="day-card">
                    <button class="modal-close">×</button>
                    <h3>{{ $day['title'] }}</h3>
                    @include('partials.day-table', ['slots' => $day['slots'], 'date' => $day['date']])
                </div>
            </div>
        </div>
    @endforeach
@endunless
@endsection
