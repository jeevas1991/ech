<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * The bed is now owned by patient_bed_movements; the cached admissions.bed_id
 * column and its live_bed guard are retired so there is a single source of
 * truth for bed occupancy.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE admissions DROP INDEX admissions_live_bed_unique');
            DB::statement('ALTER TABLE admissions DROP COLUMN live_bed');
        }

        Schema::table('admissions', function (Blueprint $table): void {
            $table->dropForeign(['bed_id']);
            $table->dropIndex(['bed_id', 'status']);
            $table->dropColumn('bed_id');
        });
    }

    public function down(): void
    {
        Schema::table('admissions', function (Blueprint $table): void {
            $table->foreignId('bed_id')->nullable()->after('diagnosis')->constrained()->restrictOnDelete();
            $table->index(['bed_id', 'status']);
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE admissions ADD COLUMN live_bed BIGINT UNSIGNED
                GENERATED ALWAYS AS (IF(status = 'discharged', NULL, bed_id)) STORED");
            DB::statement('ALTER TABLE admissions ADD UNIQUE INDEX admissions_live_bed_unique (live_bed)');
        }

        DB::statement('UPDATE admissions SET bed_id = (
            SELECT patient_bed_movements.bed_id FROM patient_bed_movements
            WHERE patient_bed_movements.admission_id = admissions.id
            ORDER BY patient_bed_movements.from_datetime DESC, patient_bed_movements.id DESC
            LIMIT 1
        )');
    }
};
