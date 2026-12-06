<?php

use App\Enums\Difficulty;
use App\Enums\Gamemode;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('worlds', function (Blueprint $table) {
            $table->id();

            // Basic Information
            $table->string('name')->unique();

            // Server Settings
            $table->string('version');

            // World Settings
            $table->string('seed')->nullable();
            $table->string('gamemode')->default(Gamemode::Survival->value);
            $table->string('difficulty')->default(Difficulty::Normal->value);

            $table->timestamp('last_played_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('worlds');
    }
};
