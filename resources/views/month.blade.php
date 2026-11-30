@extends('layouts.app')

@section('title', 'Погода на месяц — MixedWeather')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/month.css') }}">
    <link rel="stylesheet" href="{{ asset('css/week.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('js/weekModal.js') }}"></script>
@endpush

@section('content')
<main class="main">
    <section class="monthForecast-section">
        <h2>{{ $city['name'] }}: погода на месяц</h2>
        @if($error)
            <div class="weather-error">Не удалось получить прогноз погоды. Попробуйте позже.</div>
        @else
            <div class="monthForecastWrapper">
                <div class="monthTable">
                    <div class="monthWeekHeader">
                        <div class="weekDay">Пн</div>
                        <div class="weekDay">Вт</div>
                        <div class="weekDay">Ср</div>
                        <div class="weekDay">Чт</div>
                        <div class="weekDay">Пт</div>
                        <div class="weekDay">Сб</div>
                        <div class="weekDay">Вс</div>
                    </div>
                    <div class="monthCalendar">
                        @foreach($cells as $i => $cell)
                            <div class="monthDayCell{{ $cell['is_today'] ? ' monthToday' : '' }}{{ $cell['is_norm'] ? ' monthNorm' : '' }}"@if($cell['has_hourly']) data-modal="monthModal{{ $i }}"@endif @if($cell['is_norm']) title="Климатическая норма" @endif>
                                <span class="monthDate">{{ $cell['label'] }}</span>
                                <div class="monthInnerDivider"></div>
                                <div class="monthDayContent">
                                    @if($cell['icon'])
                                        <img src="{{ asset('img/svg/'.$cell['icon'].'.svg') }}" class="monthIcon" alt="{{ $cell['icon'] }}">
                                        <div class="monthTemp temp">{{ $cell['max'] }}<br>{{ $cell['min'] }}</div>
                                    @else
                                        <div class="monthTemp">—</div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </section>
    @include('partials.feedback-form')
</main>
@unless($error)
    @foreach($cells as $i => $cell)
        @if($cell['has_hourly'])
            <div class="modal-overlay" id="monthModal{{ $i }}">
                <div class="modal-content">
                    <div class="day-card">
                        <button class="modal-close">×</button>
                        <h3>{{ $cell['title'] }}</h3>
                        @include('partials.day-table', ['slots' => $cell['slots'], 'date' => $cell['date']])
                    </div>
                </div>
            </div>
        @endif
    @endforeach
@endunless
@endsection
