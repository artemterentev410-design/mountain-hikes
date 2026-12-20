<?php

namespace App\Http\Controllers;

use App\Models\Difficulty;
use App\Models\Gear;
use App\Models\Hike;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HikeController extends Controller
{
    public function index()
    {
        $hikes = Hike::with(['difficulty', 'gears'])->latest()->get();
        return view('hikes.index', compact('hikes'));
    }

    public function create()
    {
        $difficulties = Difficulty::all();
        $gears = Gear::all();
        return view('hikes.create', compact('difficulties', 'gears'));
    }

    public function store(Request $request)
    {
        $data = $this->validateHike($request);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('hikes', 'public');
        }

        $hike = Hike::create($data);
        $hike->gears()->sync($request->input('gears', []));

        return redirect()->route('hikes.index')->with('success', 'Горный маршрут успешно добавлен!');
    }

    public function show(Hike $hike)
    {
        return view('hikes.show', compact('hike'));
    }

    public function edit(Hike $hike)
    {
        $difficulties = Difficulty::all();
        $gears = Gear::all();
        return view('hikes.edit', compact('hike', 'difficulties', 'gears'));
    }

    public function update(Request $request, Hike $hike)
    {
        $data = $this->validateHike($request);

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

    public function destroy(Hike $hike)
    {
        if ($hike->photo) {
            Storage::disk('public')->delete($hike->photo);
        }
        $hike->delete();

        return redirect()->route('hikes.index')->with('warning', 'Маршрут и его фото удалены.');
    }

    private function validateHike(Request $request): array
    {
        return $request->validate([
            'title'          => 'required|string|max:255',
            'region'         => 'required|string|max:255',
            'distance_km'    => 'required|numeric|min:0.1|max:5000',
            'elevation_gain' => 'required|integer|min:0|max:10000',
            'difficulty_id'  => 'required|exists:difficulties,id',
            'description'    => 'nullable|string',
            'photo'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'gears'          => 'nullable|array',
            'gears.*'        => 'exists:gears,id',
        ], [
            'title.required'          => 'Поле «Название маршрута» обязательно для заполнения.',
            'title.max'               => 'Название маршрута не должно превышать 255 символов.',
            'region.required'         => 'Поле «Горный район» обязательно для заполнения.',
            'distance_km.required'    => 'Укажите дистанцию маршрута.',
            'distance_km.numeric'     => 'Дистанция должна быть числом.',
            'distance_km.min'         => 'Дистанция должна быть больше 0 км.',
            'elevation_gain.required' => 'Укажите набор высоты в метрах.',
            'elevation_gain.integer'  => 'Набор высоты должен быть целым числом.',
            'elevation_gain.min'      => 'Набор высоты не может быть отрицательным.',
            'difficulty_id.required'  => 'Выберите категорию сложности.',
            'photo.image'             => 'Загружаемый файл должен быть изображением.',
            'photo.mimes'             => 'Допустимые форматы фото: jpg, jpeg, png, webp.',
            'photo.max'               => 'Размер фотографии не должен превышать 4 МБ.',
        ]);
    }
}