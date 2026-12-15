<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Referrals become their own table, several per admission, and polymorphic
     * so future OP visits can carry the same kinds of referral.
     */
    public function up(): void
    {
        Schema::create('referrals', function (Blueprint $table) {
            $table->id();
            $table->morphs('referrable');
            $table->enum('type', ['self', 'doctor', 'marketing', 'staff', 'ambulance', 'outside_doctor']);
            $table->foreignId('consultant_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('marketing_person_id')->nullable()->constrained('marketing_people')->nullOnDelete();
            $table->string('staff_employee_code', 40)->nullable();
            $table->string('staff_name', 120)->nullable();
            $table->string('ambulance_name', 120)->nullable();
            $table->string('ambulance_mobile', 15)->nullable();
            $table->string('outside_doctor_name', 120)->nullable();
            $table->timestamps();
        });

        foreach (DB::table('admissions')->orderBy('id')->get() as $admission) {
            foreach ([$admission->referral1, $admission->referral2] as $text) {
                $text = trim((string) $text);

                if ($text === '') {
                    continue;
                }

                if (strtoupper($text) === 'SELF') {
                    DB::table('referrals')->insert([
                        'referrable_type' => 'App\\Models\\Admission',
                        'referrable_id' => $admission->id,
                        'type' => 'self',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    continue;
                }

                DB::table('referrals')->insert([
                    'referrable_type' => 'App\\Models\\Admission',
                    'referrable_id' => $admission->id,
                    'type' => 'outside_doctor',
                    'outside_doctor_name' => $text,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        Schema::table('admissions', function (Blueprint $table) {
            $table->dropColumn(['referral1', 'referral2']);
        });
    }

    public function down(): void
    {
        Schema::table('admissions', function (Blueprint $table) {
            $table->string('referral1', 120)->nullable();
            $table->string('referral2', 120)->nullable();
        });

        Schema::dropIfExists('referrals');
    }
};
