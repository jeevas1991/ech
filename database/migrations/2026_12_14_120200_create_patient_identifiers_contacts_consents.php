<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Identity numbers, contacts and consents leave the patient row. Aadhaar,
 * ABHA and national IDs are encrypted at rest; a SHA-256 hash keeps the
 * uniqueness check possible without decrypting every row.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('identifier_types', function (Blueprint $table): void {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('name', 60);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        foreach ([
            ['AADHAAR', 'Aadhaar'],
            ['ABHA', 'ABHA'],
            ['NATIONAL_ID', 'National ID'],
            ['PASSPORT', 'Passport'],
            ['OTHER', 'Other government identity'],
        ] as [$code, $name]) {
            DB::table('identifier_types')->insert([
                'code' => $code,
                'name' => $name,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        Schema::create('patient_identifiers', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('hospital_id')->default(1)->constrained()->restrictOnDelete();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('identifier_type_id')->constrained()->restrictOnDelete();
            $table->text('identifier_number');
            $table->string('identifier_hash', 64);
            $table->boolean('is_primary')->default(false);
            $table->dateTime('verified_at')->nullable();
            $table->timestamps();

            $table->unique(['hospital_id', 'identifier_type_id', 'identifier_hash'], 'patient_identifier_unique');
            $table->index(['patient_id', 'identifier_type_id']);
        });

        Schema::create('patient_contacts', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->string('relation', 30)->nullable();
            $table->string('contact_name', 120);
            $table->string('mobile_no', 15);
            $table->string('alternate_mobile_no', 15)->nullable();
            $table->string('email', 150)->nullable();
            $table->text('address')->nullable();
            $table->boolean('is_emergency_contact')->default(false);
            $table->boolean('is_primary')->default(true);
            $table->timestamps();
        });

        Schema::create('patient_consents', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->string('consent_type', 40);
            $table->boolean('granted')->default(false);
            $table->dateTime('granted_at')->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['patient_id', 'consent_type']);
        });

        $this->backfillIdentifiers();
        $this->backfillContacts();
        $this->backfillConsents();
    }

    private function backfillIdentifiers(): void
    {
        $types = DB::table('identifier_types')->pluck('id', 'code');
        $rows = DB::table('patients')
            ->whereNotNull('aadhar')
            ->orWhereNotNull('abha_number')
            ->orWhereNotNull('national_id')
            ->get(['id', 'hospital_id', 'aadhar', 'abha_number', 'national_id']);

        foreach ($rows as $patient) {
            foreach ([
                'AADHAAR' => $patient->aadhar,
                'ABHA' => $patient->abha_number,
                'NATIONAL_ID' => $patient->national_id,
            ] as $code => $number) {
                $number = trim((string) $number);

                if ($number === '') {
                    continue;
                }

                DB::table('patient_identifiers')->insert([
                    'hospital_id' => $patient->hospital_id,
                    'patient_id' => $patient->id,
                    'identifier_type_id' => $types[$code],
                    'identifier_number' => Crypt::encryptString($number),
                    'identifier_hash' => hash('sha256', $number),
                    'is_primary' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    private function backfillContacts(): void
    {
        DB::table('patients')
            ->whereNotNull('relation_name')
            ->orWhereNotNull('relation_mobile')
            ->orderBy('id')
            ->get(['id', 'relation', 'relation_name', 'relation_mobile'])
            ->each(function (object $patient): void {
                DB::table('patient_contacts')->insert([
                    'patient_id' => $patient->id,
                    'relation' => $patient->relation,
                    'contact_name' => $patient->relation_name ?: 'Unknown',
                    'mobile_no' => $patient->relation_mobile ?: '',
                    'is_emergency_contact' => true,
                    'is_primary' => true,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);
            });
    }

    private function backfillConsents(): void
    {
        DB::table('patients')->orderBy('id')->get(['id', 'receive_sms', 'created_at'])
            ->each(function (object $patient): void {
                DB::table('patient_consents')->insert([
                    'patient_id' => $patient->id,
                    'consent_type' => 'sms',
                    'granted' => (bool) $patient->receive_sms,
                    'granted_at' => $patient->receive_sms ? $patient->created_at : null,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);
            });
    }

    public function down(): void
    {
        Schema::dropIfExists('patient_consents');
        Schema::dropIfExists('patient_contacts');
        Schema::dropIfExists('patient_identifiers');
        Schema::dropIfExists('identifier_types');
    }
};
