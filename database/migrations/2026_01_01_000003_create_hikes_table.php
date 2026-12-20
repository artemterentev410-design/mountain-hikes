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