<?php

namespace App\Http\Controllers;

use App\Enums\AdmissionStatus;
use App\Enums\ClearanceStep;
use App\Models\Admission;
use App\Services\CensusService;
use App\Services\DischargeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class DischargeController extends Controller
{
    public function __construct(
        private readonly DischargeService $discharges,
        private readonly CensusService $census,
    ) {}

    public function index(Request $request): Response
    {
        $initiated = Admission::query()
            ->dischargeInitiated()
            ->with(['patient', 'consultant', 'paymentMode', 'bed.ward'])
            ->orderBy('initiated_at')
            ->get()
            ->map(fn (Admission $admission): array => $this->census->occupantPayload($admission))
            ->all();

        $inAdmission = Admission::query()
            ->inAdmission()
            ->with(['patient', 'consultant', 'bed.ward'])
            ->orderBy('admitted_at')
            ->get()
            ->map(fn (Admission $admission): array => [
                'id' => $admission->id,
                'ipNo' => $admission->ip_no,
                'name' => $admission->patient_name,
                'age' => $admission->age,
                'gender' => $admission->gender,
                'bed' => $admission->bed?->code,
                'ward' => $admission->bed?->ward?->code,
                'admittedAt' => $admission->admitted_at->format('d/m/Y H:i'),
            ])
            ->all();

        return Inertia::render('Discharges/Index', [
            'initiated' => $initiated,
            'inAdmission' => $inAdmission,
            'steps' => collect(ClearanceStep::cases())->map(fn (ClearanceStep $step): array => [
                'value' => $step->value,
                'label' => $step->label(),
                'permission' => $step->permission(),
            ])->all(),
            'recentlyDischarged' => Admission::query()
                ->discharged()
                ->with('bed')
                ->latest('discharged_at')
                ->limit(10)
                ->get()
                ->map(fn (Admission $admission): array => [
                    'id' => $admission->id,
                    'ipNo' => $admission->ip_no,
                    'name' => $admission->patient_name,
                    'bed' => $admission->bed?->code,
                    'dischargedAt' => $admission->discharged_at?->format('d/m/Y H:i'),
                ])
                ->all(),
        ]);
    }

    public function initiate(Request $request, Admission $admission): RedirectResponse
    {
        $this->discharges->initiate($admission, $request->user());

        return back()->with('success', "Discharge initiated for {$admission->patient_name}.");
    }

    public function cancel(Request $request, Admission $admission): RedirectResponse
    {
        $this->discharges->cancelIntimation($admission, $request->user());

        return back()->with('success', 'Discharge intimation cancelled.');
    }

    public function step(Request $request, Admission $admission): RedirectResponse
    {
        $validated = $request->validate([
            'step' => ['required', Rule::enum(ClearanceStep::class)],
        ]);

        $step = ClearanceStep::from($validated['step']);

        abort_unless($request->user()->can($step->permission()), 403);

        $result = $this->discharges->completeStep($admission, $step, $request->user());

        $message = $result['discharged']
            ? "{$admission->patient_name} discharged. All clearances complete."
            : $step->label().' recorded.';

        return back()->with('success', $message);
    }

    /**
     * Small JSON feed used by the dashboard's "recently discharged" strip.
     */
    public function status(Admission $admission): JsonResponse
    {
        $admission->load(['consultant', 'paymentMode', 'bed']);

        return response()->json([
            'status' => $admission->status->value,
            'occupant' => $this->census->occupantPayload($admission),
        ]);
    }

    /**
     * @return array<int, string>
     */
    public static function activeStatuses(): array
    {
        return AdmissionStatus::activeValues();
    }
}
