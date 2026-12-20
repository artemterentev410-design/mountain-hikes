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