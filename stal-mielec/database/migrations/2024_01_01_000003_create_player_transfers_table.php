<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('player_transfers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('player_id')->constrained()->cascadeOnDelete();
            $table->foreignId('from_club_id')->nullable()->constrained('clubs')->nullOnDelete();
            $table->foreignId('to_club_id')->nullable()->constrained('clubs')->nullOnDelete();
            $table->decimal('transfer_fee', 12, 2)->nullable()->comment('In EUR');
            $table->string('transfer_type', 30)->default('permanent')
                ->comment('permanent, loan, loan_to_buy, free, end_of_contract, youth');
            $table->date('transfer_date');
            $table->string('source')->nullable()->comment('Source of information');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('player_transfers');
    }
};
