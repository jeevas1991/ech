<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Phase 1 of the HMS design: branches first, because patient numbers and
 * encounter numbers are unique per hospital from now on.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hospitals', function (Blueprint $table): void {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('name', 120);
            $table->string('timezone', 60)->default('Asia/Kolkata');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        DB::table('hospitals')->insert([
            'code' => 'ECH',
            'name' => 'East Coast Hospitals',
            'timezone' => 'Asia/Kolkata',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Schema::table('patients', function (Blueprint $table): void {
            $table->foreignId('hospital_id')->default(1)->after('id')->constrained()->restrictOnDelete();
            $table->index(['hospital_id', 'name']);
        });

        Schema::table('admissions', function (Blueprint $table): void {
            $table->foreignId('hospital_id')->default(1)->after('id')->constrained()->restrictOnDelete();
            $table->index(['hospital_id', 'admitted_at']);
        });
    }

    public function down(): void
    {
        Schema::table('admissions', function (Blueprint $table): void {
            $table->dropIndex(['hospital_id', 'admitted_at']);
            $table->dropConstrainedForeignId('hospital_id');
        });

        Schema::table('patients', function (Blueprint $table): void {
            $table->dropIndex(['hospital_id', 'name']);
            $table->dropConstrainedForeignId('hospital_id');
        });

        Schema::dropIfExists('hospitals');
    }
};
