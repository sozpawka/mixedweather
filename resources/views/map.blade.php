@extends('layouts.app')

@section('title', 'MixedWeather — На карте')

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <link rel="stylesheet" href="{{ asset('css/map.css') }}">
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="{{ asset('js/map.js') }}"></script>
@endpush

@section('content')
<main class="main">
    <div class="container main-grid">
        <section class="content map-section">
            <h2 id="mapDate"></h2>
            <div class="map-container">
                <div id="map" class="map-bg"></div>
                <div class="temp-legend" id="mapLegend"></div>
                <div class="map-message" id="mapMessage"></div>
                <div class="time-panel" title="Местное время города">
                    <button class="time-btn" data-hour="3">3:00</button>
                    <button class="time-btn" data-hour="6">6:00</button>
                    <button class="time-btn" data-hour="9">9:00</button>
                    <button class="time-btn" data-hour="12">12:00</button>
                    <button class="time-btn" data-hour="15">15:00</button>
                    <button class="time-btn" data-hour="18">18:00</button>
                    <button class="time-btn" data-hour="21">21:00</button>
                    <button class="time-btn" data-hour="24">24:00</button>
                </div>
                <div class="map-modes">
                    <button class="mode-btn temp active" data-mode="temp">Темп</button>
                    <button class="mode-btn rain" data-mode="rain">Осадки</button>
                    <button class="mode-btn storm" data-mode="wind">Ветер</button>
                    <button class="mode-btn humidity" data-mode="humidity">Влажность</button>
                </div>
            </div>
            @include('partials.feedback-form')
        </section>
    </div>
</main>
@endsection
