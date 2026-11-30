@extends('layouts.app')

@section('title', 'Админ-панель — Обратная связь')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pagination.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('js/admin.js') }}"></script>
@endpush

@section('content')
<main class="main">
    <section class="admin-section">
        <div class="admin-title-row">
            <h2>Обратная связь</h2>
            <div class="admin-title-right">
                @include('admin.partials.filter', ['route' => 'admin.feedback.index', 'options' => ['all' => 'Все обращения', 'pending' => 'Новые', 'processed' => 'Обработанные']])
            </div>
        </div>

        @if($messages->isEmpty())
            <div class="weather-error">Обращений с таким статусом нет.</div>
        @else
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width:12%">Дата</th>
                        <th style="width:20%">От кого</th>
                        <th style="width:30%">Обращение</th>
                        <th style="width:10%">Статус</th>
                        <th style="width:28%">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($messages as $item)
                        @php $state = $item->status?->name; @endphp
                        <tr>
                            <td>{{ $item->created_at->format('d.m.Y') }}<br>{{ $item->created_at->format('H:i') }}</td>
                            <td>
                                {{ $item->user?->name ?? $item->name ?? '—' }}
                                @if($item->user?->email ?? $item->email)
                                    <div class="admin-news-text">{{ $item->user?->email ?? $item->email }}</div>
                                @endif
                            </td>
                            <td>
                                <div class="admin-news-title">{{ $item->subject }}</div>
                                <div class="admin-news-text">{{ \Illuminate\Support\Str::limit($item->message, 80) }}</div>
                            </td>
                            <td><span class="admin-status admin-status-{{ $state === 'processed' ? 'approved' : 'pending' }}">{{ $state === 'processed' ? 'Обработано' : 'Новое' }}</span></td>
                            <td>
                                <div class="admin-actions">
                                    <button type="button" class="upload-photo-btn" data-modal-open="feedback{{ $item->id }}">Открыть</button>
                                    @if($state !== 'processed')
                                        <form method="POST" action="{{ route('admin.feedback.process', $item) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="upload-photo-btn admin-success">Обработано</button>
                                        </form>
                                    @endif
                                    <form method="POST" action="{{ route('admin.feedback.destroy', $item) }}" onsubmit="return confirm('Удалить обращение?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="upload-photo-btn admin-danger">Удалить</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $messages->links('partials.pagination') }}
        @endif
    </section>
</main>

@foreach($messages as $item)
    <dialog class="admin-modal" id="feedback{{ $item->id }}">
        <div class="news-box admin-detail">
            <h2 class="news-title">{{ $item->subject }}</h2>
            <div class="admin-detail-meta">
                От: {{ $item->user?->name ?? $item->name ?? '—' }}
                @if($item->user?->email ?? $item->email)
                    ({{ $item->user?->email ?? $item->email }})
                @endif
                · {{ $item->created_at->format('d.m.Y H:i') }}
            </div>
            <div class="admin-detail-text">{!! nl2br(e($item->message)) !!}</div>
        </div>
    </dialog>
@endforeach
@endsection
