@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Маршруты экспедиций</h2>
    <a href="{{ route('hikes.create') }}" class="btn btn-success">+ Новый маршрут</a>
</div>

<div class="card shadow-sm">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
            <tr>
                <th>Фото</th>
                <th>Маршрут и регион</th>
                <th>Сложность</th>
                <th>Параметры</th>
                <th>Снаряжение</th>
                <th class="text-end">Действия</th>
            </tr>
        </thead>
        <tbody>
            @forelse($hikes as $hike)
            <tr>
                <td style="width: 100px;">
                    @if($hike->photo)
                        <img src="{{ asset('storage/' . $hike->photo) }}" class="rounded" style="width: 80px; height: 55px; object-fit: cover;">
                    @else
                        <span class="badge bg-light text-dark border">Без фото</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('hikes.show', $hike) }}" class="fw-bold text-decoration-none">{{ $hike->title }}</a>
                    <div class="text-muted small">{{ $hike->region }}</div>
                </td>
                <td><span class="badge bg-{{ $hike->difficulty->badge_color }}">{{ $hike->difficulty->name }}</span></td>
                <td>
                    <div>📏 {{ $hike->distance_km }} км</div>
                    <div class="text-muted small">📈 +{{ $hike->elevation_gain }} м</div>
                </td>
                <td>
                    @foreach($hike->gears as $gear)
                        <span class="badge bg-secondary">{{ $gear->name }}</span>
                    @endforeach
                </td>
                <td class="text-end">
                    <a href="{{ route('hikes.edit', $hike) }}" class="btn btn-sm btn-outline-primary">Изменить</a>
                    <form action="{{ route('hikes.destroy', $hike) }}" method="POST" class="d-inline" onsubmit="return confirm('Удалить этот маршрут?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Удалить</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center py-4 text-muted">Маршрутов пока нет. Добавьте первый поход!</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection