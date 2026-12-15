<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Encounters become the shared OP/IP visit record. Existing admissions are
 * backfilled as IP encounters and keep their ID as the IP admission detail.
 */
return new class extends Migration
{
    public function up(): void
    {
        $this->createMasters();

        Schema::create('patient_encounters', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('hospital_id')->default(1)->constrained()->restrictOnDelete();
            $table->foreignId('patient_id')->constrained()->restrictOnDelete();
            $table->string('encounter_no', 30);
            $table->enum('encounter_type', ['OP', 'IP', 'DAYCARE']);
            $table->dateTime('encounter_date');
            $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('doctor_id')->nullable()->constrained('consultants')->nullOnDelete();
            $table->foreignId('patient_type_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('price_list_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('case_type_id')->nullable()->constrained()->nullOnDelete();
            $table->boolean('is_mlc')->default(false);
            $table->boolean('is_expats')->default(false);
            $table->foreignId('source_of_admission_id')->nullable()->constrained('admission_sources')->nullOnDelete();
            $table->foreignId('referral_source_id')->nullable()->constrained('referral_sources')->nullOnDelete();
            $table->string('referral_source_name', 150)->nullable();
            $table->foreignId('referral_doctor_id')->nullable()->constrained('consultants')->nullOnDelete();
            $table->foreignId('secondary_doctor_id')->nullable()->constrained('consultants')->nullOnDelete();
            $table->foreignId('patient_status_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('estimated_amount', 14, 2)->nullable();
            $table->text('remarks')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['hospital_id', 'encounter_no']);
            $table->index(['patient_id', 'encounter_date']);
            $table->index(['doctor_id', 'encounter_date']);
        });

        Schema::table('admissions', function (Blueprint $table): void {
            $table->foreignId('encounter_id')->nullable()->unique()->after('patient_id')
                ->constrained('patient_encounters')->restrictOnDelete();
            $table->string('admission_type', 30)->nullable()->after('admitted_at');
            $table->boolean('day_care')->default(false)->after('admission_type');
            $table->foreignId('bed_type_id')->nullable()->after('bed_id')->constrained('bed_types')->nullOnDelete();
            $table->foreignId('billable_bed_type_id')->nullable()->after('bed_type_id')->constrained('bed_types')->nullOnDelete();
            $table->date('expected_discharge_date')->nullable()->after('admitted_at');
            $table->text('estimated_remarks')->nullable()->after('remarks');
            $table->foreignId('pharmacy_pay_type_id')->nullable()->after('payment_mode_id')->constrained('pharmacy_pay_types')->nullOnDelete();
        });

        $this->backfillEncounters();
    }

    private function createMasters(): void
    {
        $masters = [
            'patient_types' => ['code', 'name'],
            'price_lists' => ['code', 'name'],
            'case_types' => ['code', 'name'],
            'admission_sources' => ['code', 'name'],
            'referral_sources' => ['code', 'name'],
            'patient_statuses' => ['code', 'name'],
            'bed_types' => ['code', 'name'],
            'pharmacy_pay_types' => ['code', 'name'],
        ];

        foreach ($masters as $tableName => $columns) {
            Schema::create($tableName, function (Blueprint $table) use ($columns): void {
                $table->id();
                $table->string($columns[0], 20)->unique();
                $table->string($columns[1], 80);
                $table->unsignedSmallInteger('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        $now = now();

        foreach ([
            ['GENERAL', 'General'],
            ['SEMI', 'Semi Private'],
            ['PRIVATE', 'Private'],
            ['ICU', 'ICU'],
            ['DAYCARE', 'Day Care'],
        ] as [$code, $name]) {
            DB::table('bed_types')->insert([
                'code' => $code, 'name' => $name, 'sort_order' => 0, 'is_active' => true,
                'created_at' => $now, 'updated_at' => $now,
            ]);
        }

        foreach ([['CASH', 'Cash'], ['CREDIT', 'Credit']] as [$code, $name]) {
            DB::table('pharmacy_pay_types')->insert([
                'code' => $code, 'name' => $name, 'sort_order' => 0, 'is_active' => true,
                'created_at' => $now, 'updated_at' => $now,
            ]);
        }
    }

    private function backfillEncounters(): void
    {
        $now = now();

        DB::table('admissions')->orderBy('id')->chunkById(200, function ($admissions) use ($now): void {
            foreach ($admissions as $admission) {
                $patient = DB::table('patients')->where('id', $admission->patient_id)->first();

                $encounterId = DB::table('patient_encounters')->insertGetId([
                    'hospital_id' => $admission->hospital_id ?? 1,
                    'patient_id' => $admission->patient_id,
                    'encounter_no' => 'ENC'.str_pad((string) $admission->id, 6, '0', STR_PAD_LEFT),
                    'encounter_type' => 'IP',
                    'encounter_date' => $admission->admitted_at,
                    'doctor_id' => $admission->consultant_id,
                    'is_mlc' => (bool) ($patient->is_mlc ?? false),
                    'is_expats' => (bool) ($patient->is_expats ?? false),
                    'remarks' => $admission->remarks,
                    'created_by' => $admission->created_by,
                    'created_at' => $admission->created_at ?? $now,
                    'updated_at' => $now,
                ]);

                DB::table('admissions')->where('id', $admission->id)->update(['encounter_id' => $encounterId]);
            }
        });
    }

    public function down(): void
    {
        Schema::table('admissions', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('pharmacy_pay_type_id');
            $table->dropColumn(['estimated_remarks', 'expected_discharge_date']);
            $table->dropConstrainedForeignId('billable_bed_type_id');
            $table->dropConstrainedForeignId('bed_type_id');
            $table->dropColumn(['day_care', 'admission_type']);
            $table->dropConstrainedForeignId('encounter_id');
        });

        Schema::dropIfExists('patient_encounters');

        foreach ([
            'pharmacy_pay_types', 'bed_types', 'patient_statuses', 'referral_sources',
            'admission_sources', 'case_types', 'price_lists', 'patient_types',
        ] as $tableName) {
            Schema::dropIfExists($tableName);
        }
    }
};
