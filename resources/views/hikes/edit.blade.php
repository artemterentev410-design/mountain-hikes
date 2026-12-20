@extends('layouts.app')

@section('content')
<h2 class="mb-3">Редактировать маршрут: {{ $hike->title }}</h2>

@if($errors->any())
    <div class="alert alert-danger">
        <strong>Ошибка валидации:</strong>
        <ul class="mb-0 mt-1">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif

<form action="{{ route('hikes.update', $hike) }}" method="POST" enctype="multipart/form-data" class="card p-4 shadow-sm">
    @csrf
    @method('PUT')
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Название маршрута / вершины *</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $hike->title) }}">
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Горный район *</label>
            <input type="text" name="region" class="form-control" value="{{ old('region', $hike->region) }}">
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-3">
            <label class="form-label">Категория сложности *</label>
            <select name="difficulty_id" class="form-select">
                @foreach($difficulties as $diff)
                    <option value="{{ $diff->id }}" @selected(old('difficulty_id', $hike->difficulty_id) == $diff->id)>{{ $diff->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Дистанция (км) *</label>
            <input type="number" step="0.1" name="distance_km" class="form-control" value="{{ old('distance_km', $hike->distance_km) }}">
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Набор высоты (м) *</label>
            <input type="number" name="elevation_gain" class="form-control" value="{{ old('elevation_gain', $hike->elevation_gain) }}">
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Необходимое снаряжение</label>
        <div class="border rounded p-2 bg-light">
            @foreach($gears as $gear)
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" name="gears[]" value="{{ $gear->id }}" id="gear{{ $gear->id }}"
                        @checked(in_array($gear->id, old('gears', $hike->gears->pluck('id')->toArray())))>
                    <label class="form-check-label" for="gear{{ $gear->id }}">{{ $gear->name }}</label>
                </div>
            @endforeach
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Описание маршрута</label>
        <textarea name="description" class="form-control" rows="3">{{ old('description', $hike->description) }}</textarea>
    </div>

    <div class="mb-4">
        <label class="form-label">Новое фото (если нужно заменить текущее)</label>
        <input type="file" name="photo" class="form-control">
    </div>

    <div>
        <button class="btn btn-primary">Обновить маршрут</button>
        <a href="{{ route('hikes.index') }}" class="btn btn-secondary">Отмена</a>
    </div>
</form>
@endsection