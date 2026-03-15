<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('match_players', function (Blueprint $table) {
            $table->id();
            $table->foreignId('match_id')->constrained('matches')->cascadeOnDelete();
            $table->foreignId('player_id')->constrained()->cascadeOnDelete();
            $table->foreignId('club_id')->constrained()->cascadeOnDelete();
            $table->boolean('is_starting')->default(false);
            $table->unsignedSmallInteger('minutes_played')->default(0);
            $table->string('position', 20)->nullable()->comment('Position in this specific match');
            $table->unsignedTinyInteger('shirt_number')->nullable();
            $table->unsignedTinyInteger('rating')->nullable()->comment('1-10 rating');
            $table->timestamps();

            $table->unique(['match_id', 'player_id']);
            $table->index(['match_id', 'club_id']);
            $table->index(['player_id']);
        });

        Schema::create('match_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('match_id')->constrained('matches')->cascadeOnDelete();
            $table->foreignId('player_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('club_id')->constrained()->cascadeOnDelete();
            $table->string('event_type', 30)->comment(
                'goal, own_goal, assist, yellow_card, red_card, second_yellow, substitution_in, substitution_out, penalty_scored, penalty_missed, var_decision'
            );
            $table->unsignedSmallInteger('minute');
            $table->unsignedSmallInteger('minute_extra')->nullable()->comment('Extra time minutes (e.g. 90+3)');
            $table->foreignId('related_player_id')->nullable()->constrained('players')->nullOnDelete()
                ->comment('For substitutions: player coming on. For goals: assisting player');
            $table->jsonb('additional_data')->nullable()->comment('Extra contextual data as JSON');
            $table->timestamps();

            $table->index(['match_id', 'minute']);
            $table->index(['player_id', 'event_type']);
        });

        // Standalone league table cache for performance
        Schema::create('league_table_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('season_id')->constrained()->cascadeOnDelete();
            $table->foreignId('club_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('position')->default(0);
            $table->unsignedSmallInteger('played')->default(0);
            $table->unsignedSmallInteger('won')->default(0);
            $table->unsignedSmallInteger('drawn')->default(0);
            $table->unsignedSmallInteger('lost')->default(0);
            $table->unsignedSmallInteger('goals_for')->default(0);
            $table->unsignedSmallInteger('goals_against')->default(0);
            $table->smallInteger('goal_difference')->default(0);
            $table->unsignedSmallInteger('points')->default(0);
            $table->smallInteger('points_deducted')->default(0);
            $table->string('form', 25)->nullable()->comment('Last 5 results e.g. WWDLL');
            $table->timestamps();

            $table->unique(['season_id', 'club_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('league_table_entries');
        Schema::dropIfExists('match_events');
        Schema::dropIfExists('match_players');
    }
};
