<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('routes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description');
            $table->enum('type', ['loop', 'linear'])->default('loop');
            $table->json('start_point')->nullable();
            $table->json('end_point')->nullable();
            $table->json('waypoints')->nullable();
            $table->decimal('distance', 10, 2)->nullable()->comment('km');
            $table->integer('elevation_gain')->nullable()->comment('meters');
            $table->string('surface_type')->nullable();
            $table->string('difficulty')->nullable();
            $table->string('bike_type')->nullable();
            $table->tinyInteger('scenery_rating')->nullable();
            $table->string('traffic_level')->nullable();
            $table->string('gpx_file')->nullable();
            $table->string('city')->nullable();
            $table->string('region')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('routes');
    }
};
