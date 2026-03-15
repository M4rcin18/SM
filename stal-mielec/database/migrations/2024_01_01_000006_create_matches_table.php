<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('matches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('season_id')->constrained()->cascadeOnDelete();
            $table->foreignId('round_id')->nullable()->constrained('rounds')->nullOnDelete();
            $table->foreignId('home_club_id')->constrained('clubs')->cascadeOnDelete();
            $table->foreignId('away_club_id')->constrained('clubs')->cascadeOnDelete();
            $table->dateTime('match_datetime')->nullable();
            $table->string('stadium')->nullable();
            $table->unsignedInteger('attendance')->nullable();
            $table->string('weather', 100)->nullable();
            $table->string('tv_broadcast')->nullable();
            $table->unsignedTinyInteger('home_score')->nullable();
            $table->unsignedTinyInteger('away_score')->nullable();
            $table->unsignedTinyInteger('home_score_ht')->nullable()->comment('Half time');
            $table->unsignedTinyInteger('away_score_ht')->nullable()->comment('Half time');
            $table->string('status', 20)->default('scheduled')
                ->comment('scheduled, in_progress, finished, postponed, cancelled, abandoned');
            $table->string('referee')->nullable();
            $table->text('match_report')->nullable();
            $table->string('highlight_video_url')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('matches');
    }
};
