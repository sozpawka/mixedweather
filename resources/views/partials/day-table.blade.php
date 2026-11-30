@if($slots->isEmpty())
    <div class="weather-error">Для этого дня пока нет данных.</div>
@else
    <div class="day-table-wrap">
        <div class="day-table">
            <div class="tableRow">
                <div class="tableCell paramHeader">Параметр</div>
                @foreach($slots as $slot)
                    <div class="tableCell">{{ $slot['at']->format('G:i') }}@unless($slot['at']->isSameDay($date))<span class="feelsLike">{{ $slot['at']->copy()->locale('ru')->translatedFormat('D') }}</span>@endunless</div>
                @endforeach
            </div>
            <div class="tableRow">
                <div class="tableCell tableLabel">Погода</div>
                @foreach($slots as $slot)
                    <div class="tableCell">@if($slot['empty'] ?? false)—@else<img src="{{ asset('img/svg/'.$slot['icon'].'.svg') }}" class="weatherIcon" alt="{{ $slot['description'] }}" title="{{ $slot['description'] }}">@endif</div>
                @endforeach
            </div>
            <div class="tableRow precipitationRow">
                <div class="tableCell tableLabel">Осадки</div>
                @foreach($slots as $slot)
                    <div class="tableCell">@if($slot['empty'] ?? false)—@else{{ $slot['pop'] }}%@endif</div>
                @endforeach
            </div>
            <div class="tableRow">
                <div class="tableCell tableLabel">Температура</div>
                @foreach($slots as $slot)
                    <div class="tableCell temp">@if($slot['empty'] ?? false)—@else{{ $slot['temp'] }}<span class="feelsLike">{{ $slot['feels'] }} ощ</span>@endif</div>
                @endforeach
            </div>
            <div class="tableRow">
                <div class="tableCell tableLabel">Ветер</div>
                @foreach($slots as $slot)
                    <div class="tableCell wind">@if($slot['empty'] ?? false)—@else{{ $slot['wind_name'] }}<br>{{ $slot['wind_ms'] }} м/с@endif</div>
                @endforeach
            </div>
            <div class="tableRow precipitationRow">
                <div class="tableCell tableLabel">Влажность</div>
                @foreach($slots as $slot)
                    <div class="tableCell">@if($slot['empty'] ?? false)—@else{{ $slot['humidity'] }}%@endif</div>
                @endforeach
            </div>
        </div>
    </div>
@endif
