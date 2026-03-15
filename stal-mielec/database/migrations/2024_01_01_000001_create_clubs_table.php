<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clubs', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('short_name', 10)->nullable();
            $table->string('city');
            $table->string('stadium')->nullable();
            $table->string('stadium_address')->nullable();
            $table->unsignedSmallInteger('founded_year')->nullable();
            $table->string('logo_path')->nullable();
            $table->string('primary_color', 7)->nullable()->comment('Hex color');
            $table->string('secondary_color', 7)->nullable()->comment('Hex color');
            $table->text('description')->nullable();
            $table->boolean('is_main_club')->default(false)->comment('Is Stal Mielec');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clubs');
    }
};
