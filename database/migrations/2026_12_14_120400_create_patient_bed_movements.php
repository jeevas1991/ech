<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Bed allocation becomes a movement history. The database guarantees one
 * current allocation per admission and one current patient per bed, using the
 * same generated-column trick as the live IP/bed constraints.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patient_bed_movements', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('admission_id')->constrained()->cascadeOnDelete();
            $table->foreignId('ward_id')->constrained()->restrictOnDelete();
            $table->unsignedBigInteger('room_id')->nullable();
            $table->foreignId('bed_id')->constrained()->restrictOnDelete();
            $table->foreignId('bed_type_id')->nullable()->constrained('bed_types')->nullOnDelete();
            $table->foreignId('billable_bed_type_id')->nullable()->constrained('bed_types')->nullOnDelete();
            $table->dateTime('from_datetime');
            $table->dateTime('to_datetime')->nullable();
            $table->boolean('is_current')->default(true);
            $table->foreignId('allocated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['admission_id', 'from_datetime']);
            $table->index(['bed_id', 'is_current']);
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE patient_bed_movements ADD COLUMN current_admission BIGINT UNSIGNED
                GENERATED ALWAYS AS (IF(is_current = 1, admission_id, NULL)) STORED');
            DB::statement('ALTER TABLE patient_bed_movements ADD COLUMN current_bed BIGINT UNSIGNED
                GENERATED ALWAYS AS (IF(is_current = 1, bed_id, NULL)) STORED');
            DB::statement('ALTER TABLE patient_bed_movements ADD UNIQUE INDEX bed_movement_current_admission (current_admission)');
            DB::statement('ALTER TABLE patient_bed_movements ADD UNIQUE INDEX bed_movement_current_bed (current_bed)');
        }

        $this->backfill();
    }

    private function backfill(): void
    {
        $now = now();

        DB::table('admissions')->orderBy('id')->chunkById(200, function ($admissions) use ($now): void {
            foreach ($admissions as $admission) {
                $chain = [];
                $bed = DB::table('beds')->where('id', $admission->bed_id)->first();

                if ($bed !== null) {
                    $chain[] = ['bed' => $bed, 'at' => $admission->admitted_at];
                }

                $changes = DB::table('room_changes')
                    ->where('admission_id', $admission->id)
                    ->orderBy('created_at')
                    ->get();

                foreach ($changes as $change) {
                    $to = DB::table('beds')->where('id', $change->to_bed_id)->first();

                    if ($to !== null) {
                        $chain[] = ['bed' => $to, 'at' => $change->created_at];
                    }
                }

                if ($chain === [] && $bed === null) {
                    continue;
                }

                $closed = $admission->status === 'discharged';

                foreach ($chain as $index => $step) {
                    $isLast = $index === count($chain) - 1;
                    $nextAt = $chain[$index + 1]['at'] ?? null;

                    DB::table('patient_bed_movements')->insert([
                        'admission_id' => $admission->id,
                        'ward_id' => $step['bed']->ward_id,
                        'bed_id' => $step['bed']->id,
                        'from_datetime' => $step['at'],
                        'to_datetime' => $isLast
                            ? ($closed ? $admission->discharged_at : null)
                            : $nextAt,
                        'is_current' => $isLast && ! $closed,
                        'allocated_by' => $admission->created_by,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patient_bed_movements');
    }
};
