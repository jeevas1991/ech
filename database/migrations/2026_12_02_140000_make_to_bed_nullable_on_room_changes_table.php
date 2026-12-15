<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * A patient can be moved back to "unassigned" from the edit screen, which has
 * no destination bed; the history row must be able to record that.
 *
 * MySQL refuses to alter a column that participates in a foreign key, so the
 * constraint is dropped, the column made nullable, then the constraint restored.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('room_changes', function (Blueprint $table): void {
            $table->dropForeign(['to_bed_id']);
        });

        Schema::table('room_changes', function (Blueprint $table): void {
            $table->unsignedBigInteger('to_bed_id')->nullable()->change();
        });

        Schema::table('room_changes', function (Blueprint $table): void {
            $table->foreign('to_bed_id')->references('id')->on('beds')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('room_changes', function (Blueprint $table): void {
            $table->dropForeign(['to_bed_id']);
        });

        Schema::table('room_changes', function (Blueprint $table): void {
            $table->unsignedBigInteger('to_bed_id')->nullable(false)->change();
        });

        Schema::table('room_changes', function (Blueprint $table): void {
            $table->foreign('to_bed_id')->references('id')->on('beds')->restrictOnDelete();
        });
    }
};
