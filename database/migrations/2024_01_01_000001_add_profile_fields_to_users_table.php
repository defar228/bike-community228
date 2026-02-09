<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('avatar')->nullable()->after('email');
            $table->string('city')->nullable()->after('name');
            $table->date('birth_date')->nullable()->after('city');
            $table->text('about')->nullable()->after('birth_date');
            $table->json('bike_types')->nullable()->after('about');
            $table->string('skill_level')->nullable()->after('bike_types');
            $table->integer('avg_speed')->nullable()->after('skill_level')->comment('km/h');
            $table->integer('preferred_distance')->nullable()->after('avg_speed')->comment('km');
            $table->string('role')->default('user')->after('remember_token');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'avatar', 'city', 'birth_date', 'about',
                'bike_types', 'skill_level', 'avg_speed', 'preferred_distance', 'role'
            ]);
        });
    }
};
