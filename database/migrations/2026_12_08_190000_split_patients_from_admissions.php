<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Patient demographics move out of admissions so that IP and (future) OP
     * admissions can share one patient record.
     */
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('huid', 20)->nullable()->unique();
            $table->string('op_no', 20)->nullable()->index();
            $table->string('salutation', 10)->nullable();
            $table->string('name', 120);
            $table->enum('gender', ['male', 'female', 'other']);
            $table->unsignedTinyInteger('age');
            $table->date('dob')->nullable();
            $table->string('marital_status', 20)->nullable();
            $table->string('blood_group', 5)->nullable();
            $table->string('relation', 30)->nullable();
            $table->string('relation_name', 120)->nullable();
            $table->string('relation_mobile', 15)->nullable();
            $table->string('nationality', 60)->nullable();
            $table->string('religion', 40)->nullable();
            $table->string('occupation', 60)->nullable();
            $table->string('patient_tag', 40)->nullable();
            $table->string('mobile', 15)->nullable();
            $table->string('alternate_mobile', 15)->nullable();
            $table->string('whatsapp', 15)->nullable();
            $table->string('email', 150)->nullable();
            $table->string('aadhar', 12)->nullable();
            $table->string('national_id', 40)->nullable();
            $table->string('abha_number', 20)->nullable();
            $table->text('address')->nullable();
            $table->string('city', 60)->nullable();
            $table->string('state', 60)->nullable();
            $table->string('pincode', 10)->nullable();
            $table->string('country', 60)->nullable();
            $table->boolean('is_vip')->default(false);
            $table->boolean('is_mlc')->default(false);
            $table->boolean('is_expats')->default(false);
            $table->boolean('is_specially_abled')->default(false);
            $table->boolean('is_newborn')->default(false);
            $table->boolean('receive_sms')->default(false);
            $table->timestamps();
        });

        Schema::table('admissions', function (Blueprint $table) {
            $table->foreignId('patient_id')->nullable()->after('id')->constrained()->restrictOnDelete();
        });

        $seen = [];

        foreach (DB::table('admissions')->orderBy('id')->get() as $admission) {
            $key = $admission->huid
                ? 'huid:'.$admission->huid
                : 'name:'.mb_strtolower(trim((string) $admission->patient_name)).'|'.($admission->mobile ?? '');

            if (! isset($seen[$key])) {
                $seen[$key] = DB::table('patients')->insertGetId([
                    'huid' => $admission->huid,
                    'salutation' => $admission->salutation,
                    'name' => $admission->patient_name,
                    'gender' => $admission->gender,
                    'age' => $admission->age,
                    'dob' => $admission->dob,
                    'marital_status' => $admission->marital_status,
                    'nationality' => $admission->nationality,
                    'mobile' => $admission->mobile,
                    'alternate_mobile' => $admission->alternate_mobile,
                    'whatsapp' => $admission->whatsapp,
                    'email' => $admission->email,
                    'aadhar' => $admission->aadhar,
                    'address' => $admission->address,
                    'city' => $admission->city,
                    'state' => $admission->state,
                    'pincode' => $admission->pincode,
                    'country' => $admission->country,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('admissions')->where('id', $admission->id)->update([
                'patient_id' => $seen[$key],
            ]);
        }

        Schema::table('admissions', function (Blueprint $table) {
            $table->dropUnique('admissions_huid_unique');
            $table->dropIndex('admissions_mobile_index');
            $table->dropColumn([
                'huid', 'salutation', 'patient_name', 'gender', 'age', 'dob', 'marital_status',
                'nationality', 'mobile', 'alternate_mobile', 'whatsapp', 'email', 'aadhar',
                'address', 'city', 'state', 'pincode', 'country',
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('admissions', function (Blueprint $table) {
            $table->string('huid', 20)->nullable();
            $table->string('salutation', 10)->nullable();
            $table->string('patient_name', 120)->default('');
            $table->enum('gender', ['male', 'female', 'other'])->default('male');
            $table->unsignedTinyInteger('age')->default(0);
            $table->date('dob')->nullable();
            $table->string('marital_status', 20)->nullable();
            $table->string('nationality', 60)->nullable();
            $table->string('mobile', 15)->nullable();
            $table->string('alternate_mobile', 15)->nullable();
            $table->string('whatsapp', 15)->nullable();
            $table->string('email', 150)->nullable();
            $table->string('aadhar', 12)->nullable();
            $table->text('address')->nullable();
            $table->string('city', 60)->nullable();
            $table->string('state', 60)->nullable();
            $table->string('pincode', 10)->nullable();
            $table->string('country', 60)->nullable();
        });

        foreach (DB::table('admissions')->whereNotNull('patient_id')->orderBy('id')->get() as $admission) {
            $patient = DB::table('patients')->where('id', $admission->patient_id)->first();

            if ($patient === null) {
                continue;
            }

            DB::table('admissions')->where('id', $admission->id)->update([
                'huid' => $patient->huid,
                'salutation' => $patient->salutation,
                'patient_name' => $patient->name,
                'gender' => $patient->gender,
                'age' => $patient->age,
                'dob' => $patient->dob,
                'marital_status' => $patient->marital_status,
                'nationality' => $patient->nationality,
                'mobile' => $patient->mobile,
                'alternate_mobile' => $patient->alternate_mobile,
                'whatsapp' => $patient->whatsapp,
                'email' => $patient->email,
                'aadhar' => $patient->aadhar,
                'address' => $patient->address,
                'city' => $patient->city,
                'state' => $patient->state,
                'pincode' => $patient->pincode,
                'country' => $patient->country,
            ]);
        }

        Schema::table('admissions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('patient_id');
        });

        Schema::dropIfExists('patients');
    }
};
