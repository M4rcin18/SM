<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('competitions', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('short_name', 20)->nullable();
            $table->string('country', 100)->default('Poland');
            $table->string('type', 30)->default('league')
                ->comment('league, cup, supercup, friendly, playoff');
            $table->unsignedTinyInteger('level')->nullable()->comment('Division level: 1=top flight');
            $table->string('logo_path')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('seasons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('competition_id')->constrained()->cascadeOnDelete();
            $table->string('season_name', 20)->comment('e.g. 2023/24 or 2024');
            $table->unsignedSmallInteger('start_year');
            $table->unsignedSmallInteger('end_year');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['competition_id', 'season_name']);
        });

        Schema::create('rounds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('season_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('round_number')->nullable();
            $table->string('round_name', 50)->nullable()->comment('e.g. Final, Semi-final, Matchday 1');
            $table->date('round_date')->nullable();
            $table->timestamps();

            $table->unique(['season_id', 'round_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rounds');
        Schema::dropIfExists('seasons');
        Schema::dropIfExists('competitions');
    }
};
