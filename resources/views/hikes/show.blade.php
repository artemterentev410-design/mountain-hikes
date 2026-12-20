@extends('layouts.app')

@section('content')
<div class="card shadow-sm overflow-hidden">
    <div class="row g-0">
        <div class="col-md-5 bg-dark d-flex align-items-center justify-content-center">
            @if($hike->photo)
                <img src="{{ asset('storage/' . $hike->photo) }}" class="img-fluid w-100" style="max-height: 400px; object-fit: cover;">
            @else
                <span class="text-white-50 py-5">Фотография не загружена</span>
            @endif
        </div>
        <div class="col-md-7 p-4">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <span class="badge bg-{{ $hike->difficulty->badge_color }} mb-2">{{ $hike->difficulty->name }}</span>
                    <h3>{{ $hike->title }}</h3>
                    <p class="text-muted">📍 Регион: <strong>{{ $hike->region }}</strong></p>
                </div>
            </div>

            <div class="row my-3 bg-light p-3 rounded">
                <div class="col-6">
                    <small class="text-muted d-block">Протяженность</small>
                    <strong>📏 {{ $hike->distance_km }} км</strong>
                </div>
                <div class="col-6">
                    <small class="text-muted d-block">Набор высоты</small>
                    <strong>📈 +{{ $hike->elevation_gain }} м</strong>
                </div>
            </div>

            <p>{{ $hike->description ?: 'Описание маршрута не добавлено.' }}</p>

            <div class="mb-4">
                <strong class="d-block mb-1">Снаряжение для выхода:</strong>
                @forelse($hike->gears as $gear)
                    <span class="badge bg-secondary me-1">{{ $gear->name }}</span>
                @empty
                    <span class="text-muted small">Специальное снаряжение не указано</span>
                @endforelse
            </div>

            <a href="{{ route('hikes.edit', $hike) }}" class="btn btn-outline-primary">Редактировать</a>
            <a href="{{ route('hikes.index') }}" class="btn btn-secondary">Назад к списку</a>
        </div>
    </div>
</div>
@endsection