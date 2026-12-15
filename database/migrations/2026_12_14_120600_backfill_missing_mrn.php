<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Patients imported before the MRN switch may have no number. Give every
 * remaining patient a stable MRN; new records are numbered by the model.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::statement("UPDATE patients SET mrn = CONCAT('MRN', LPAD(id, 6, '0')) WHERE mrn IS NULL OR mrn = ''");
    }

    public function down(): void
    {
        // Generated MRNs are kept; they are part of the patient's identity now.
    }
};
