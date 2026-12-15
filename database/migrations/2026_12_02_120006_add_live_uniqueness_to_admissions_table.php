<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Database-level guarantees that the spreadsheet could never enforce:
 * one live admission per IP number, and one patient per bed.
 *
 * MariaDB/MySQL cannot express a partial unique index, so a STORED generated
 * column collapses the "active" rows to their identifying value and lets a
 * plain UNIQUE index do the work. Discharged rows generate NULL, and UNIQUE
 * permits any number of NULLs.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::statement("ALTER TABLE admissions ADD COLUMN live_ip VARCHAR(20)
            GENERATED ALWAYS AS (IF(status = 'discharged', NULL, ip_no)) STORED");
        DB::statement("ALTER TABLE admissions ADD COLUMN live_bed BIGINT UNSIGNED
            GENERATED ALWAYS AS (IF(status = 'discharged', NULL, bed_id)) STORED");

        DB::statement('ALTER TABLE admissions ADD UNIQUE INDEX admissions_live_ip_unique (live_ip)');
        DB::statement('ALTER TABLE admissions ADD UNIQUE INDEX admissions_live_bed_unique (live_bed)');
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        if (! Schema::hasColumn('admissions', 'live_ip')) {
            return;
        }

        DB::statement('ALTER TABLE admissions DROP INDEX admissions_live_ip_unique');
        DB::statement('ALTER TABLE admissions DROP INDEX admissions_live_bed_unique');
        DB::statement('ALTER TABLE admissions DROP COLUMN live_ip');
        DB::statement('ALTER TABLE admissions DROP COLUMN live_bed');
    }
};
