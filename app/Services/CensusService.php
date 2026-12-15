<?php

namespace App\Services;

use App\Enums\AdmissionStatus;
use App\Enums\ClearanceStep;
use App\Models\Admission;
use App\Models\Ward;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Builds the bed board used by the dashboard and every TV screen.
 *
 * One query per relation is issued and everything else is grouped in PHP, so a
 * wall screen refresh never runs a query per bed.
 */
class CensusService
{
    /**
     * @param  array<int, string>|null  $wardCodes  limit the board to these ward codes
     * @return array<string, mixed>
     */
    public function board(?array $wardCodes = null): array
    {
        $wards = Ward::query()
            ->active()
            ->ordered()
            ->when($wardCodes !== null, fn ($query) => $query->whereIn('code', $wardCodes))
            ->with([
                'beds' => fn ($query) => $query->active()
                    ->with(['admissions' => fn ($admissions) => $admissions->active()->with(['patient', 'consultant', 'paymentMode'])]),
            ])
            ->get();

        // Boards list their wards in the configured order (e.g. Tetra 1 → 4),
        // not the global ward sort order.
        if ($wardCodes !== null) {
            $positions = array_flip($wardCodes);
            $wards = $wards->sortBy(fn (Ward $ward): int => $positions[$ward->code] ?? PHP_INT_MAX)->values();
        }

        $wardPayload = [];
        $totals = [
            'beds' => 0,
            'occupied' => 0,
            'vacant' => 0,
            'in_admission' => 0,
            'initiated' => 0,
            'unassigned' => 0,
        ];

        foreach ($wards as $ward) {
            $beds = [];
            $occupied = 0;
            $initiated = 0;

            foreach ($ward->beds as $bed) {
                /** @var Admission|null $occupant */
                $occupant = $bed->admissions->first();
                $beds[] = [
                    'id' => $bed->id,
                    'code' => $bed->code,
                    'occupant' => $occupant ? $this->occupantPayload($occupant) : null,
                ];

                if ($occupant) {
                    $occupied++;
                    if ($occupant->status === AdmissionStatus::DischargeInitiated) {
                        $initiated++;
                    }
                }
            }

            $totals['beds'] += count($beds);
            $totals['occupied'] += $occupied;
            $totals['initiated'] += $initiated;
            $totals['in_admission'] += $occupied - $initiated;

            $wardPayload[] = [
                'id' => $ward->id,
                'code' => $ward->code,
                'name' => $ward->name,
                'beds' => $beds,
                'total' => count($beds),
                'occupied' => $occupied,
                'vacant' => count($beds) - $occupied,
            ];
        }

        $unassigned = Admission::query()
            ->active()
            ->whereDoesntHave('currentBedMovement')
            ->with(['patient', 'consultant', 'paymentMode'])
            ->orderBy('admitted_at')
            ->get()
            ->map(fn (Admission $admission): array => $this->occupantPayload($admission))
            ->all();

        $totals['vacant'] = $totals['beds'] - $totals['occupied'];
        $totals['unassigned'] = count($unassigned);
        $totals['discharged_today'] = Admission::query()
            ->discharged()
            ->whereDate('discharged_at', Carbon::today())
            ->count();

        return [
            'wards' => $wardPayload,
            'unassigned' => $unassigned,
            'totals' => $totals,
            'serverNow' => Carbon::now()->toIso8601String(),
        ];
    }

    /**
     * Occupant shape shared by the dashboard, the TV boards and the discharge
     * worklist.
     *
     * @return array<string, mixed>
     */
    public function occupantPayload(Admission $admission): array
    {
        return [
            'id' => $admission->id,
            'ipNo' => $admission->ip_no,
            'name' => $admission->patient_name,
            'age' => $admission->age,
            'gender' => $this->shortGender($admission->gender),
            'genderLabel' => ucfirst($admission->gender),
            'diagnosis' => $admission->diagnosis,
            'consultant' => $admission->consultant?->name,
            'paymentMode' => $admission->paymentMode?->code,
            'paymentModeName' => $admission->paymentMode?->name,
            'status' => $admission->status->value,
            'statusLabel' => $admission->status->label(),
            'bedId' => $admission->currentBedId(),
            'bedCode' => $admission->bed?->code,
            'admittedAt' => $admission->admitted_at->toIso8601String(),
            'admittedAtLabel' => $admission->admitted_at->format('d/m/Y H:i'),
            'initiatedAt' => $admission->initiated_at?->toIso8601String(),
            'dischargedAt' => $admission->discharged_at?->toIso8601String(),
            'steps' => $this->stepsPayload($admission),
            'allClear' => $admission->allClearancesCompleted(),
        ];
    }

    /**
     * @return array<string, array{done: bool, at: string|null}>
     */
    public function stepsPayload(Admission $admission): array
    {
        $steps = [];

        foreach (ClearanceStep::cases() as $step) {
            $completedAt = $admission->{$step->column()};

            $steps[$step->value] = [
                'done' => $completedAt !== null,
                'at' => $completedAt?->toIso8601String(),
            ];
        }

        return $steps;
    }

    private function shortGender(?string $gender): string
    {
        return match ($gender) {
            'male' => 'M',
            'female' => 'F',
            default => 'O',
        };
    }

    /**
     * Ward codes that exist in the Bed tab, in board order.
     *
     * @return Collection<int, string>
     */
    public function wardCodes(): Collection
    {
        return Ward::query()->active()->ordered()->pluck('code');
    }
}
