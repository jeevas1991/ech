<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Patient names, HUIDs and IP numbers are recorded in upper case. Existing
     * rows are converted so every screen, export and search sees the same form.
     */
    public function up(): void
    {
        DB::statement('UPDATE patients SET name = UPPER(name), huid = UPPER(huid)');
        DB::statement('UPDATE admissions SET ip_no = UPPER(ip_no)');
    }

    public function down(): void
    {
        // Original casing cannot be restored.
    }
};
