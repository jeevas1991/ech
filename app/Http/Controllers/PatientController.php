<?php

namespace App\Http\Controllers;

use App\Enums\AdmissionStatus;
use App\Models\Admission;
use App\Models\Patient;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PatientController extends Controller
{
    /**
     * Patient directory: one row per person, searchable by name, mobile, HUID,
     * ABHA, OP number or any IP number they have held.
     */
    public function index(Request $request): Response
    {
        $term = trim($request->string('q')->toString());

        $sort = $request->string('sort')->toString();
        $direction = $request->string('direction')->toString() === 'asc' ? 'asc' : 'desc';

        $sortColumns = [
            'huid' => 'mrn',
            'name' => 'name',
            'mobile' => 'mobile',
            'blood' => 'blood_group',
            'added' => 'created_at',
            'last' => null,
            'visits' => null,
        ];

        $patients = Patient::query()
            ->with(['admissions' => fn ($admissions) => $admissions
                ->with(['bed:id,code', 'consultant:id,name'])
                ->orderByDesc('admitted_at')])
            ->search($term);

        if ($sort === 'last') {
            $patients->orderByRaw(
                '(select max(admitted_at) from admissions where admissions.patient_id = patients.id) '.
                ($direction === 'asc' ? 'asc' : 'desc'),
            );
        } elseif ($sort === 'visits') {
            $patients->orderByRaw(
                '(select count(*) from admissions where admissions.patient_id = patients.id) '.
                ($direction === 'asc' ? 'asc' : 'desc'),
            );
        } elseif ($sort !== '' && array_key_exists($sort, $sortColumns) && $sortColumns[$sort] !== null) {
            $patients->orderBy($sortColumns[$sort], $direction);
        } else {
            $patients->orderByDesc('created_at');
        }

        $patients = $patients->orderByDesc('id')
            ->paginate(25)
            ->withQueryString()
            ->through(fn (Patient $patient): array => $this->row($patient));

        return Inertia::render('Patients/Index', [
            'patients' => $patients,
            'filters' => ['q' => $term],
            'sort' => $sort !== '' && array_key_exists($sort, $sortColumns) ? $sort : 'added',
            'direction' => $direction,
        ]);
    }

    /**
     * Lightweight lookup used by the admission form to load an existing patient.
     */
    public function search(Request $request): JsonResponse
    {
        $term = trim($request->string('q')->toString());

        $patients = Patient::query()
            ->with(['admissions' => fn ($admissions) => $admissions->orderByDesc('admitted_at')])
            ->search($term)
            ->orderBy('name')
            ->limit(12)
            ->get()
            ->map(fn (Patient $patient): array => $patient->only([
                'id', 'mrn', 'op_no', 'salutation', 'name', 'gender', 'age', 'dob',
                'marital_status', 'blood_group', 'nationality', 'religion', 'occupation', 'patient_tag',
                'mobile', 'alternate_mobile', 'whatsapp', 'email', 'address', 'city',
                'state', 'pincode', 'country', 'is_vip', 'is_mlc',
            ]) + [
                'huid' => $patient->mrn,
                'relation' => $patient->relation,
                'relation_name' => $patient->relation_name,
                'relation_mobile' => $patient->relation_mobile,
                'aadhar' => $patient->aadhar,
                'national_id' => $patient->national_id,
                'abha_number' => $patient->abha_number,
                'dob' => $patient->dob?->format('Y-m-d'),
                'latestIp' => $patient->admissions->first()?->ip_no,
                'activeAdmissionId' => $patient->admissions
                    ->firstWhere('status', AdmissionStatus::InAdmission)?->id,
            ]);

        return response()->json(['patients' => $patients]);
    }

    /**
     * @return array<string, mixed>
     */
    private function row(Patient $patient): array
    {
        $latest = $patient->admissions->first();
        $active = $patient->admissions
            ->first(fn ($admission): bool => $admission->status->isActive());

        return [
            'id' => $patient->id,
            'huid' => $patient->huid,
            'opNo' => $patient->op_no,
            'salutation' => $patient->salutation,
            'name' => $patient->name,
            'age' => $patient->age,
            'gender' => ucfirst((string) $patient->gender),
            'mobile' => $patient->mobile,
            'bloodGroup' => $patient->blood_group,
            'visitCount' => $patient->admissions->count(),
            'admissions' => $patient->admissions
                ->map(fn (Admission $admission): array => [
                    'id' => $admission->id,
                    'ipNo' => $admission->ip_no,
                    'admittedAt' => $admission->admitted_at?->format('d/m/Y H:i'),
                    'dischargedAt' => $admission->discharged_at?->format('d/m/Y H:i'),
                    'bed' => $admission->bed?->code,
                    'consultant' => $admission->consultant?->name,
                    'status' => $admission->status->value,
                    'statusLabel' => $admission->status->label(),
                ])
                ->values()
                ->all(),
            'latestIp' => $latest?->ip_no,
            'latestAdmissionId' => $latest?->id,
            'lastAdmittedAt' => $latest?->admitted_at?->format('d/m/Y'),
            'addedAt' => $patient->created_at?->format('d/m/Y'),
            'activeAdmissionId' => $active?->id,
            'admissionCount' => $patient->admissions->count(),
        ];
    }
}
