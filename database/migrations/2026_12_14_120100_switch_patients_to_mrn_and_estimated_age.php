<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * The patient master gets a permanent MRN (unique per hospital). The old HUID
 * column is renamed to MRN; screens label it "UHID / MRN". Age becomes an
 * estimate recorded on a date, with DOB as the preferred source.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('patients', function (Blueprint $table): void {
            $table->dropUnique('patients_huid_unique');
        });

        Schema::table('patients', function (Blueprint $table): void {
            $table->renameColumn('huid', 'mrn');
        });

        Schema::table('patients', function (Blueprint $table): void {
            $table->unique(['hospital_id', 'mrn']);
            $table->unsignedTinyInteger('age')->nullable()->change();
            $table->enum('age_unit', ['years', 'months', 'days'])->nullable()->after('age');
            $table->date('age_recorded_on')->nullable()->after('age_unit');
            $table->boolean('dob_estimated')->default(false)->after('dob');
            $table->foreignId('created_by')->nullable()->after('receive_sms')->constrained('users')->nullOnDelete();
            $table->softDeletes();
        });

        // Existing estimated ages were recorded when the patient was created.
        DB::statement('UPDATE patients SET age_recorded_on = DATE(created_at), age_unit = \'years\' WHERE age IS NOT NULL AND age_recorded_on IS NULL');
    }

    public function down(): void
    {
        Schema::table('patients', function (Blueprint $table): void {
            $table->dropUnique(['hospital_id', 'mrn']);
            $table->dropColumn(['age_unit', 'age_recorded_on', 'dob_estimated', 'deleted_at']);
            $table->dropConstrainedForeignId('created_by');
            $table->unsignedTinyInteger('age')->nullable(false)->change();
        });

        Schema::table('patients', function (Blueprint $table): void {
            $table->renameColumn('mrn', 'huid');
            $table->unique('huid');
        });
    }
};
