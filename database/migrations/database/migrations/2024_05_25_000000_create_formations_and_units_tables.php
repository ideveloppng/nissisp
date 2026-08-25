<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Formations Table (e.g., Lagos State Command, Zone A HQ)
        Schema::create('formations', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('type')->nullable(); // Command, Directorate, Zone
            $table->timestamps();
        });

        // 2. Units Table (e.g., ICT, Border Patrol, Visa)
        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('formation_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->timestamps();
        });

        // 3. Update Personnel Profiles to link to Units
        Schema::table('personnel_profiles', function (Blueprint $table) {
            $table->foreignId('unit_id')->nullable()->after('user_id')->constrained()->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('personnel_profiles', function (Blueprint $table) {
            $table->dropConstrainedForeignId('unit_id');
        });
        Schema::dropIfExists('units');
        Schema::dropIfExists('formations');
    }
};