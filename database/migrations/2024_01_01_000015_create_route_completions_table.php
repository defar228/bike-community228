<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('route_completions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('route_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('completed_at');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->unique(['route_id', 'user_id', 'completed_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('route_completions');
    }
};
