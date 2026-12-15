<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Department and Speciality described the same thing, so the admission now
 * records the speciality (the field that drives the doctor list) and the
 * free-text department column is dropped.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('admissions', function (Blueprint $table): void {
            $table->foreignId('speciality_id')
                ->nullable()
                ->after('consultant_id')
                ->constrained()
                ->nullOnDelete();
        });

        Schema::table('admissions', function (Blueprint $table): void {
            $table->dropColumn('department');
        });
    }

    public function down(): void
    {
        Schema::table('admissions', function (Blueprint $table): void {
            $table->string('department', 60)->nullable()->after('dob');
        });

        Schema::table('admissions', function (Blueprint $table): void {
            $table->dropForeign(['speciality_id']);
            $table->dropColumn('speciality_id');
        });
    }
};
