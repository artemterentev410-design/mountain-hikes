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