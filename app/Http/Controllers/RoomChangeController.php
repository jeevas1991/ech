<?php

namespace App\Http\Controllers;

use App\Http\Requests\ChangeBedRequest;
use App\Models\Admission;
use App\Models\Bed;
use App\Services\AdmissionService;
use Illuminate\Http\RedirectResponse;

class RoomChangeController extends Controller
{
    public function __construct(private readonly AdmissionService $admissions) {}

    public function store(ChangeBedRequest $request, Admission $admission): RedirectResponse
    {
        $bed = Bed::query()->findOrFail($request->integer('bed_id'));

        $this->admissions->changeBed($admission, $bed, $request->user());

        return back()->with('success', "{$admission->patient_name} moved to {$bed->code}.");
    }
}
