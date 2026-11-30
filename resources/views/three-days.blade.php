@extends('layouts.app')

@section('title', 'MixedWeather — На три дня')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/threeDays.css') }}">
@endpush

@section('content')
<main class="main">
    <div class="container main-grid">
        <section class="content-block weather-section">
            <h2>{{ $city['name'] }} прогноз на 3 дня</h2>
            @if($error)
                <div class="weather-error">Не удалось получить прогноз погоды. Попробуйте позже.</div>
            @else
                <div class="three-days-wrap">
                    <div class="three-days">
                        @foreach($days as $day)
                            <div class="day-card">
                                <div class="day-card-head">
                                    <h3>{{ $day['title'] }}</h3>
                                    <div class="day-right-head">
                                        <span>Ощущается как</span>
                                        <span>Ветер, м/с</span>
                                        <span>Влажность</span>
                                    </div>
                                </div>
                                <div class="day-rows">
                                    @foreach($day['rows'] as $row)
                                        @php $slot = $row['slot']; @endphp
                                        <div class="day-row">
                                            <div class="day-left">
                                                <span>{{ $row['label'] }}</span>
                                                @if($slot)
                                                    <span>{{ $slot['at']->format('H:i') }}</span>
                                                    <span class="temp">{{ $slot['temp'] }}</span>
                                                    <img src="{{ asset('img/svg/'.$slot['icon'].'.svg') }}" class="weather-icon" alt="{{ $slot['description'] }}">
                                                    <span>{{ $slot['description'] }}</span>
                                                @else
                                                    <span>—</span>
                                                    <span>—</span>
                                                    <span></span>
                                                    <span>Нет данных</span>
                                                @endif
                                            </div>
                                            <div class="day-right">
                                                <div class="day-right-data">
                                                    @if($slot)
                                                        <span class="temp">{{ $slot['feels'] }}</span>
                                                        <span>{{ $slot['wind_short'] }} {{ $slot['wind_ms'] }}</span>
                                                        <span>{{ $slot['humidity'] }}%</span>
                                                    @else
                                                        <span>—</span>
                                                        <span>—</span>
                                                        <span>—</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </section>
    </div>
    @include('partials.feedback-form')
</main>
@endsection
