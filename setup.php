<?php

// 1. Миграции
file_put_contents('database/migrations/2026_01_01_000001_create_difficulties_table.php', <<<'PHP'
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('difficulties', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('badge_color')->default('secondary');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('difficulties'); }
};
PHP
);

file_put_contents('database/migrations/2026_01_01_000002_create_gears_table.php', <<<'PHP'
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('gears', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('gears'); }
};
PHP
);

file_put_contents('database/migrations/2026_01_01_000003_create_hikes_table.php', <<<'PHP'
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('hikes', function (Blueprint $table) {
            $table->id();
            $table->string('title');                 // 1. Название маршрута
            $table->string('region');                // 2. Горный район
            $table->decimal('distance_km', 6, 1);    // 3. Дистанция (км)
            $table->integer('elevation_gain');       // 4. Набор высоты (м)
            $table->text('description')->nullable(); // 5. Описание
            $table->string('photo')->nullable();     // 6. Фото маршрута
            $table->foreignId('difficulty_id')->constrained()->cascadeOnDelete(); // Связь 1
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('hikes'); }
};
PHP
);

file_put_contents('database/migrations/2026_01_01_000004_create_gear_hike_table.php', <<<'PHP'
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('gear_hike', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hike_id')->constrained()->cascadeOnDelete();
            $table->foreignId('gear_id')->constrained()->cascadeOnDelete();
        });
    }
    public function down(): void { Schema::dropIfExists('gear_hike'); }
};
PHP
);

// 2. Модели
file_put_contents('app/Models/Difficulty.php', <<<'PHP'
<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Difficulty extends Model {
    protected $fillable = ['name', 'badge_color'];
    public function hikes() { return $this->hasMany(Hike::class); }
}
PHP
);

file_put_contents('app/Models/Gear.php', <<<'PHP'
<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Gear extends Model {
    protected $fillable = ['name'];
    public function hikes() { return $this->belongsToMany(Hike::class); }
}
PHP
);

file_put_contents('app/Models/Hike.php', <<<'PHP'
<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Hike extends Model {
    protected $fillable = ['title', 'region', 'distance_km', 'elevation_gain', 'description', 'photo', 'difficulty_id'];
    public function difficulty() { return $this->belongsTo(Difficulty::class); }
    public function gears() { return $this->belongsToMany(Gear::class); }
}
PHP
);

// 3. Сидер
file_put_contents('database/seeders/DatabaseSeeder.php', <<<'PHP'
<?php
namespace Database\Seeders;
use App\Models\Difficulty;
use App\Models\Gear;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        Difficulty::insert([
            ['name' => 'Новичок (треккинг)', 'badge_color' => 'success'],
            ['name' => 'Средний (горный поход)', 'badge_color' => 'warning'],
            ['name' => 'Сложный (высокогорье)', 'badge_color' => 'danger'],
            ['name' => 'Альпинизм (категорийный)', 'badge_color' => 'dark'],
        ]);
        Gear::insert([
            ['name' => 'Треккинговые палки'],
            ['name' => 'Палатка и спальник'],
            ['name' => 'Кошки и ледоруб'],
            ['name' => 'Страховочная система'],
            ['name' => 'Налобный фонарь'],
            ['name' => 'Мембранная куртка'],
        ]);
    }
}
PHP
);

// 4. Контроллер
file_put_contents('app/Http/Controllers/HikeController.php', <<<'PHP'
<?php
namespace App\Http\Controllers;

use App\Models\Difficulty;
use App\Models\Gear;
use App\Models\Hike;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HikeController extends Controller {
    public function index() {
        $hikes = Hike::with(['difficulty', 'gears'])->latest()->get();
        return view('hikes.index', compact('hikes'));
    }

    public function create() {
        $difficulties = Difficulty::all();
        $gears = Gear::all();
        return view('hikes.create', compact('difficulties', 'gears'));
    }

    public function store(Request $request) {
        $data = $request->validate([
            'title'          => 'required|string|max:255',
            'region'         => 'required|string|max:255',
            'distance_km'    => 'required|numeric|min:0.1|max:5000',
            'elevation_gain' => 'required|integer|min:0|max:10000',
            'difficulty_id'  => 'required|exists:difficulties,id',
            'description'    => 'nullable|string',
            'photo'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'gears'          => 'nullable|array',
            'gears.*'        => 'exists:gears,id',
        ]);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('hikes', 'public');
        }

        $hike = Hike::create($data);
        $hike->gears()->sync($request->input('gears', []));

        return redirect()->route('hikes.index')->with('success', 'Горный маршрут успешно добавлен!');
    }

    public function show(Hike $hike) {
        return view('hikes.show', compact('hike'));
    }

    public function edit(Hike $hike) {
        $difficulties = Difficulty::all();
        $gears = Gear::all();
        return view('hikes.edit', compact('hike', 'difficulties', 'gears'));
    }

    public function update(Request $request, Hike $hike) {
        $data = $request->validate([
            'title'          => 'required|string|max:255',
            'region'         => 'required|string|max:255',
            'distance_km'    => 'required|numeric|min:0.1|max:5000',
            'elevation_gain' => 'required|integer|min:0|max:10000',
            'difficulty_id'  => 'required|exists:difficulties,id',
            'description'    => 'nullable|string',
            'photo'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'gears'          => 'nullable|array',
            'gears.*'        => 'exists:gears,id',
        ]);

        if ($request->hasFile('photo')) {
            if ($hike->photo) {
                Storage::disk('public')->delete($hike->photo);
            }
            $data['photo'] = $request->file('photo')->store('hikes', 'public');
        }

        $hike->update($data);
        $hike->gears()->sync($request->input('gears', []));

        return redirect()->route('hikes.index')->with('success', 'Данные маршрута обновлены!');
    }

    public function destroy(Hike $hike) {
        if ($hike->photo) {
            Storage::disk('public')->delete($hike->photo);
        }
        $hike->delete();

        return redirect()->route('hikes.index')->with('warning', 'Маршрут и его фото удалены.');
    }
}
PHP
);

// 5. Маршруты
file_put_contents('routes/web.php', <<<'PHP'
<?php
use App\Http\Controllers\HikeController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('hikes.index'));
Route::resource('hikes', HikeController::class);
PHP
);

// 6. Шаблоны Blade
@mkdir('resources/views/layouts', 0777, true);
@mkdir('resources/views/hikes', 0777, true);

file_put_contents('resources/views/layouts/app.blade.php', <<<'HTML'
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Горные походы — CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-success mb-4 shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('hikes.index') }}">⛰️ Дневник горных маршрутов</a>
    </div>
</nav>

<div class="container pb-5">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}</div>
    @endif
    @if(session('warning'))
        <div class="alert alert-warning alert-dismissible fade show">{{ session('warning') }}</div>
    @endif

    @yield('content')
</div>
</body>
</html>
HTML
);

file_put_contents('resources/views/hikes/index.blade.php', <<<'HTML'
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
HTML
);

file_put_contents('resources/views/hikes/create.blade.php', <<<'HTML'
@extends('layouts.app')

@section('content')
<h2 class="mb-3">Добавить новый горный маршрут</h2>

@if($errors->any())
    <div class="alert alert-danger">
        <strong>Ошибка валидации:</strong>
        <ul class="mb-0 mt-1">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif

<form action="{{ route('hikes.store') }}" method="POST" enctype="multipart/form-data" class="card p-4 shadow-sm">
    @csrf
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Название маршрута / вершины *</label>
            <input type="text" name="title" class="form-control" placeholder="Например: Восхождение на Эльбрус" value="{{ old('title') }}">
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Горный район *</label>
            <input type="text" name="region" class="form-control" placeholder="Например: Кавказ, Приэльбрусье" value="{{ old('region') }}">
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-3">
            <label class="form-label">Категория сложности *</label>
            <select name="difficulty_id" class="form-select">
                @foreach($difficulties as $diff)
                    <option value="{{ $diff->id }}" @selected(old('difficulty_id') == $diff->id)>{{ $diff->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Дистанция (км) *</label>
            <input type="number" step="0.1" name="distance_km" class="form-control" placeholder="18.5" value="{{ old('distance_km') }}">
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Набор высоты (м) *</label>
            <input type="number" name="elevation_gain" class="form-control" placeholder="1450" value="{{ old('elevation_gain') }}">
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Необходимое снаряжение</label>
        <div class="border rounded p-2 bg-light">
            @foreach($gears as $gear)
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" name="gears[]" value="{{ $gear->id }}" id="gear{{ $gear->id }}"
                        @checked(in_array($gear->id, old('gears', [])))>
                    <label class="form-check-label" for="gear{{ $gear->id }}">{{ $gear->name }}</label>
                </div>
            @endforeach
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Описание маршрута и заметки</label>
        <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
    </div>

    <div class="mb-4">
        <label class="form-label">Фотография маршрута (jpg, png, webp)</label>
        <input type="file" name="photo" class="form-control">
    </div>

    <div>
        <button class="btn btn-success">Сохранить маршрут</button>
        <a href="{{ route('hikes.index') }}" class="btn btn-secondary">Отмена</a>
    </div>
</form>
@endsection
HTML
);

file_put_contents('resources/views/hikes/edit.blade.php', <<<'HTML'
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
HTML
);

file_put_contents('resources/views/hikes/show.blade.php', <<<'HTML'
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
HTML
);

echo "Все файлы проекта успешно сгенерированы!\n";