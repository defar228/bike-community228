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
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['time_trial', 'criterium', 'marathon', 'cross_country', 'other']);
            $table->decimal('distance', 10, 2)->nullable();
            $table->text('rules')->nullable();
            $table->dateTime('registration_deadline')->nullable();
            $table->decimal('registration_fee', 10, 2)->nullable();
            $table->json('categories')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('competitions');
    }
};
