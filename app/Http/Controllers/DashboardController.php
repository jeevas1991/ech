<?php

namespace App\Http\Controllers;

use App\Models\Bed;
use App\Models\Consultant;
use App\Models\PatientBedMovement;
use App\Models\PaymentMode;
use App\Services\CensusService;
use App\Support\Permissions;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __construct(private readonly CensusService $census) {}

    public function __invoke(Request $request): Response
    {
        $user = $request->user();

        $census = $user->can(Permissions::AdmissionsView) ? $this->census->board() : null;

        return Inertia::render('Dashboard', [
            'census' => $census,
            'refreshSeconds' => (int) config('hospital.dashboard_refresh_seconds'),
            'vacantBeds' => $user->can(Permissions::AdmissionsView)
                ? Bed::query()
                    ->active()
                    ->whereNotIn('id', PatientBedMovement::query()
                        ->where('is_current', true)
                        ->whereHas('admission', fn ($query) => $query->active())
                        ->select('bed_id'))
                    ->with('ward:id,code,name')
                    ->orderBy('ward_id')
                    ->orderBy('sort_order')
                    ->get()
                    ->map(fn (Bed $bed): array => [
                        'id' => $bed->id,
                        'code' => $bed->code,
                        'ward' => $bed->ward?->code,
                    ])
                : [],
            'consultants' => Consultant::query()->active()->ordered()->get(['id', 'name']),
            'paymentModes' => PaymentMode::query()->active()->ordered()->get(['id', 'code', 'name']),
        ]);
    }
}
