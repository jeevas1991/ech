<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Identity numbers and contacts now live in patient_identifiers and
 * patient_contacts. Move any stragglers from the old plaintext columns, then
 * drop those columns so the legacy copies cannot drift.
 */
return new class extends Migration
{
    public function up(): void
    {
        $types = DB::table('identifier_types')->pluck('id', 'code');

        DB::table('patients')
            ->where(function ($query): void {
                $query->whereNotNull('aadhar')->orWhereNotNull('abha_number')->orWhereNotNull('national_id');
            })
            ->orderBy('id')
            ->get(['id', 'hospital_id', 'aadhar', 'abha_number', 'national_id'])
            ->each(function (object $patient) use ($types): void {
                foreach ([
                    'AADHAAR' => $patient->aadhar,
                    'ABHA' => $patient->abha_number,
                    'NATIONAL_ID' => $patient->national_id,
                ] as $code => $number) {
                    $number = trim((string) $number);

                    if ($number === '' || ! isset($types[$code])) {
                        continue;
                    }

                    $hash = hash('sha256', $number);
                    $exists = DB::table('patient_identifiers')
                        ->where('patient_id', $patient->id)
                        ->where('identifier_type_id', $types[$code])
                        ->where('identifier_hash', $hash)
                        ->exists();

                    if ($exists) {
                        continue;
                    }

                    DB::table('patient_identifiers')->insert([
                        'hospital_id' => $patient->hospital_id ?? 1,
                        'patient_id' => $patient->id,
                        'identifier_type_id' => $types[$code],
                        'identifier_number' => Crypt::encryptString($number),
                        'identifier_hash' => $hash,
                        'is_primary' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            });

        DB::table('patients')
            ->where(fn ($query) => $query->whereNotNull('relation_name')->orWhereNotNull('relation_mobile'))
            ->orderBy('id')
            ->get(['id', 'relation', 'relation_name', 'relation_mobile'])
            ->each(function (object $patient): void {
                $hasPrimary = DB::table('patient_contacts')
                    ->where('patient_id', $patient->id)
                    ->where('is_primary', true)
                    ->exists();

                if ($hasPrimary) {
                    return;
                }

                DB::table('patient_contacts')->insert([
                    'patient_id' => $patient->id,
                    'relation' => $patient->relation,
                    'contact_name' => $patient->relation_name ?: 'Unknown',
                    'mobile_no' => $patient->relation_mobile ?: '',
                    'is_emergency_contact' => true,
                    'is_primary' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            });

        Schema::table('patients', function (Blueprint $table): void {
            $table->dropColumn(['aadhar', 'abha_number', 'national_id', 'relation', 'relation_name', 'relation_mobile']);
        });
    }

    public function down(): void
    {
        Schema::table('patients', function (Blueprint $table): void {
            $table->string('aadhar', 12)->nullable();
            $table->string('national_id', 40)->nullable();
            $table->string('abha_number', 20)->nullable();
            $table->string('relation', 30)->nullable();
            $table->string('relation_name', 120)->nullable();
            $table->string('relation_mobile', 15)->nullable();
        });

        $types = DB::table('identifier_types')->pluck('code', 'id');

        DB::table('patient_identifiers')->orderBy('id')->get()->each(function (object $identifier) use ($types): void {
            $code = $types[$identifier->identifier_type_id] ?? null;
            $column = match ($code) {
                'AADHAAR' => 'aadhar',
                'ABHA' => 'abha_number',
                'NATIONAL_ID' => 'national_id',
                default => null,
            };

            if ($column === null) {
                return;
            }

            try {
                $plain = Crypt::decryptString($identifier->identifier_number);
            } catch (Throwable) {
                return;
            }

            DB::table('patients')->where('id', $identifier->patient_id)->update([$column => $plain]);
        });

        DB::table('patient_contacts')->where('is_primary', true)->orderBy('id')->get()
            ->each(function (object $contact): void {
                DB::table('patients')->where('id', $contact->patient_id)->update([
                    'relation' => $contact->relation,
                    'relation_name' => $contact->contact_name,
                    'relation_mobile' => $contact->mobile_no,
                ]);
            });
    }
};
