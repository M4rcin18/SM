<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('players', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('slug')->unique();
            $table->date('birth_date')->nullable();
            $table->string('birth_place')->nullable();
            $table->string('nationality', 100)->nullable();
            $table->string('nationality_code', 3)->nullable()->comment('ISO 3166-1 alpha-3');
            $table->unsignedSmallInteger('height')->nullable()->comment('In centimeters');
            $table->string('position', 20)->nullable()->comment('GK, DEF, MID, FWD');
            $table->unsignedTinyInteger('shirt_number')->nullable();
            $table->string('status_in_club', 20)->default('inactive')->comment('active, inactive, loan');
            $table->string('photo_path')->nullable();
            $table->text('biography')->nullable();
            $table->boolean('is_stal_mielec_legend')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('players');
    }
};
