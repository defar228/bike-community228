<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['group_ride', 'competition', 'training', 'meetup']);
            $table->string('title');
            $table->text('description')->nullable();
            $table->dateTime('date_time');
            $table->integer('duration')->nullable()->comment('minutes');
            $table->json('location')->nullable();
            $table->foreignId('route_id')->nullable()->constrained()->nullOnDelete();
            $table->string('bike_type')->nullable();
            $table->string('difficulty')->nullable();
            $table->integer('max_participants')->nullable();
            $table->string('pace')->nullable();
            $table->text('requirements')->nullable();
            $table->string('contact_info')->nullable();
            $table->string('conditions')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
