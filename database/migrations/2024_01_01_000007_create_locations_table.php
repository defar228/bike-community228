<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('type', [
                'start_point', 'bike_shop', 'repair_shop', 'bike_parking',
                'rental', 'cafe', 'attraction', 'danger_zone', 'other'
            ]);
            $table->string('name');
            $table->string('address')->nullable();
            $table->json('coordinates')->nullable();
            $table->text('description')->nullable();
            $table->json('photos')->nullable();
            $table->string('working_hours')->nullable();
            $table->string('contacts')->nullable();
            $table->string('city')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('locations');
    }
};
