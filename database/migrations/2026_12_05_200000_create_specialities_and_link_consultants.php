<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('specialities', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 80)->unique();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::table('consultants', function (Blueprint $table): void {
            $table->foreignId('speciality_id')
                ->nullable()
                ->after('name')
                ->constrained()
                ->nullOnDelete();

            $table->index(['speciality_id', 'is_active']);
        });

        // The imported free-text speciality column held no values; the master
        // table replaces it entirely.
        Schema::table('consultants', function (Blueprint $table): void {
            if (Schema::hasColumn('consultants', 'speciality')) {
                $table->dropColumn('speciality');
            }
        });
    }

    public function down(): void
    {
        Schema::table('consultants', function (Blueprint $table): void {
            $table->dropForeign(['speciality_id']);
            $table->dropIndex(['speciality_id', 'is_active']);
            $table->dropColumn('speciality_id');
            $table->string('speciality', 120)->nullable()->after('name');
        });

        Schema::dropIfExists('specialities');
    }
};
