<?php

namespace App\Services;

use App\Enums\AdmissionStatus;
use App\Enums\ClearanceStep;
use App\Models\ActivityLog;
use App\Models\Admission;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * The discharge pipeline: intimation, then four clearance steps, then discharge.
 *
 * Every write is a single locked transaction, so two people clicking at the same
 * time cannot both finalise a patient or overwrite each other's timestamps.
 */
class DischargeService
{
    public function initiate(Admission $admission, User $user): Admission
    {
        return DB::transaction(function () use ($admission, $user): Admission {
            /** @var Admission $locked */
            $locked = Admission::query()->whereKey($admission->getKey())->lockForUpdate()->firstOrFail();

            if ($locked->status === AdmissionStatus::DischargeInitiated) {
                return $locked;
            }

            if ($locked->status === AdmissionStatus::Discharged) {
                throw ValidationException::withMessages([
                    'status' => 'This patient is already discharged.',
                ]);
            }

            if ($locked->currentBedId() === null) {
                throw ValidationException::withMessages([
                    'status' => 'Assign a room before initiating discharge.',
                ]);
            }

            $locked->forceFill([
                'status' => AdmissionStatus::DischargeInitiated,
                'initiated_at' => Carbon::now(),
            ])->save();

            ActivityLog::record('discharge.initiated', $locked, ['ip_no' => $locked->ip_no], $user);

            return $locked;
        });
    }

    /**
     * Record one clearance step and finalise the discharge when all four are in.
     *
     * @return array{admission: Admission, discharged: bool}
     */
    public function completeStep(Admission $admission, ClearanceStep $step, User $user): array
    {
        return DB::transaction(function () use ($admission, $step, $user): array {
            /** @var Admission $locked */
            $locked = Admission::query()->whereKey($admission->getKey())->lockForUpdate()->firstOrFail();

            if ($locked->status === AdmissionStatus::Discharged) {
                throw ValidationException::withMessages([
                    'status' => 'This patient is already discharged.',
                ]);
            }

            if ($locked->status !== AdmissionStatus::DischargeInitiated) {
                throw ValidationException::withMessages([
                    'status' => 'Start the discharge intimation before recording clearances.',
                ]);
            }

            $column = $step->column();

            if ($locked->{$column} === null) {
                $locked->forceFill([$column => Carbon::now()])->save();
                ActivityLog::record('clearance.'.$step->value, $locked, ['ip_no' => $locked->ip_no], $user);
            }

            if (! $locked->allClearancesCompleted()) {
                return ['admission' => $locked, 'discharged' => false];
            }

            $locked->forceFill([
                'status' => AdmissionStatus::Discharged,
                'discharged_at' => Carbon::now(),
                'discharged_by' => $user->id,
            ])->save();

            $locked->bedMovements()
                ->where('is_current', true)
                ->update(['is_current' => false, 'to_datetime' => $locked->discharged_at, 'updated_at' => now()]);

            ActivityLog::record('discharge.completed', $locked, ['ip_no' => $locked->ip_no], $user);

            return ['admission' => $locked, 'discharged' => true];
        });
    }

    /**
     * Undo an intimation that was started by mistake.
     */
    public function cancelIntimation(Admission $admission, User $user): Admission
    {
        return DB::transaction(function () use ($admission, $user): Admission {
            /** @var Admission $locked */
            $locked = Admission::query()->whereKey($admission->getKey())->lockForUpdate()->firstOrFail();

            if ($locked->status !== AdmissionStatus::DischargeInitiated) {
                throw ValidationException::withMessages([
                    'status' => 'Only an initiated discharge can be cancelled.',
                ]);
            }

            if ($locked->allClearancesCompleted()) {
                throw ValidationException::withMessages([
                    'status' => 'Clearances are already complete; the patient is discharged.',
                ]);
            }

            foreach (ClearanceStep::columns() as $column) {
                $locked->{$column} = null;
            }

            $locked->forceFill([
                'status' => AdmissionStatus::InAdmission,
                'initiated_at' => null,
            ])->save();

            ActivityLog::record('discharge.cancelled', $locked, ['ip_no' => $locked->ip_no], $user);

            return $locked;
        });
    }
}
