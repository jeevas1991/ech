<?php

namespace App\Http\Controllers;

use App\Enums\AdmissionStatus;
use App\Http\Requests\StoreAdmissionRequest;
use App\Http\Requests\UpdateAdmissionRequest;
use App\Models\Admission;
use App\Models\AdmissionSource;
use App\Models\Bed;
use App\Models\BedType;
use App\Models\CaseType;
use App\Models\Consultant;
use App\Models\Department;
use App\Models\MarketingPerson;
use App\Models\PatientBedMovement;
use App\Models\PatientStatus;
use App\Models\PatientType;
use App\Models\PaymentMode;
use App\Models\PharmacyPayType;
use App\Models\PriceList;
use App\Models\Referral;
use App\Models\ReferralSource;
use App\Models\Speciality;
use App\Services\AdmissionService;
use App\Services\CensusService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class AdmissionController extends Controller
{
    public function __construct(
        private readonly AdmissionService $admissions,
        private readonly CensusService $census,
    ) {}

    /**
     * Searchable register of every admission, newest first.
     */
    public function index(Request $request): Response
    {
        $from = $request->string('from')->toString();
        $to = $request->string('to')->toString();

        if ($from === '' && $to === '') {
            $from = now()->subDays(6)->toDateString();
            $to = now()->toDateString();
        }

        $this->assertAdmissionRange($from, $to);

        $filters = [
            'search' => trim($request->string('search')->toString()),
            'status' => $request->string('status')->toString(),
            'from' => $from,
            'to' => $to,
            'bed_id' => $request->string('bed_id')->toString(),
            'consultant_id' => $request->string('consultant_id')->toString(),
            'payment_mode_id' => $request->string('payment_mode_id')->toString(),
        ];

        $sort = $request->string('sort')->toString();
        $direction = $request->string('direction')->toString() === 'asc' ? 'asc' : 'desc';

        $sortColumns = [
            'ip' => 'admissions.ip_no',
            'patient' => 'patients.name',
            'admitted' => 'admissions.admitted_at',
            'bed' => 'beds.code',
            'consultant' => 'consultants.name',
            'payment' => 'payment_modes.code',
            'status' => 'admissions.status',
        ];

        $admissions = Admission::query()
            ->leftJoin('patients', 'patients.id', '=', 'admissions.patient_id')
            ->leftJoin('patient_bed_movements as pbm', function ($join): void {
                $join->on('pbm.admission_id', '=', 'admissions.id')->where('pbm.is_current', true);
            })
            ->leftJoin('beds', 'beds.id', '=', 'pbm.bed_id')
            ->leftJoin('consultants', 'consultants.id', '=', 'admissions.consultant_id')
            ->leftJoin('payment_modes', 'payment_modes.id', '=', 'admissions.payment_mode_id')
            ->select('admissions.*')
            ->with(['patient', 'bed.ward:id,code', 'consultant:id,name,speciality_id', 'consultant.speciality:id,name', 'speciality:id,name', 'paymentMode:id,code'])
            ->when($filters['search'] !== '', function ($query) use ($filters): void {
                $term = '%'.$filters['search'].'%';

                $query->where(function ($inner) use ($term): void {
                    $inner->where('admissions.ip_no', 'like', $term)
                        ->orWhereHas('patient', fn ($patient) => $patient
                            ->where('name', 'like', $term)
                            ->orWhere('mobile', 'like', $term)
                            ->orWhere('mrn', 'like', $term)
                            ->orWhere('op_no', 'like', $term));
                });
            })
            ->when(
                in_array($filters['status'], AdmissionStatus::activeValues(), true)
                    || $filters['status'] === AdmissionStatus::Discharged->value,
                fn ($query) => $query->where('admissions.status', $filters['status']),
            )
            ->when($filters['from'] !== '', fn ($query) => $query->whereDate('admissions.admitted_at', '>=', $filters['from']))
            ->when($filters['to'] !== '', fn ($query) => $query->whereDate('admissions.admitted_at', '<=', $filters['to']))->when($filters['bed_id'] !== '', fn ($query) => $query->where('pbm.bed_id', (int) $filters['bed_id']))
            ->when($filters['consultant_id'] !== '', fn ($query) => $query->where('admissions.consultant_id', (int) $filters['consultant_id']))
            ->when($filters['payment_mode_id'] !== '', fn ($query) => $query->where('admissions.payment_mode_id', (int) $filters['payment_mode_id']));

        if ($sort !== '' && array_key_exists($sort, $sortColumns)) {
            $admissions->orderBy($sortColumns[$sort], $direction);
        } else {
            $admissions->orderByDesc('admissions.admitted_at');
        }

        $admissions = $admissions->orderByDesc('admissions.id')
            ->paginate(25)
            ->withQueryString()
            ->through(fn (Admission $admission): array => [
                'id' => $admission->id,
                'ipNo' => $admission->ip_no,
                'name' => $admission->patient_name,
                'salutation' => $admission->salutation,
                'age' => $admission->age,
                'gender' => ucfirst($admission->gender),
                'mobile' => $admission->mobile,
                'bed' => $admission->bed?->code,
                'ward' => $admission->bed?->ward?->code,
                'consultant' => $admission->consultant?->name,
                'speciality' => $admission->speciality?->name ?? $admission->consultant?->speciality?->name,
                'paymentMode' => $admission->paymentMode?->code,
                'admittedAt' => $admission->admitted_at->format('d/m/Y H:i'),
                'dischargedAt' => $admission->discharged_at?->format('d/m/Y'),
                'status' => $admission->status->value,
                'statusLabel' => $admission->status->label(),
            ]);

        return Inertia::render('Admissions/List', [
            'admissions' => $admissions,
            'filters' => $filters,
            'sort' => $sort !== '' && array_key_exists($sort, $sortColumns) ? $sort : 'admitted',
            'direction' => $direction,
            'statuses' => collect(AdmissionStatus::cases())
                ->map(fn (AdmissionStatus $status): array => [
                    'value' => $status->value,
                    'label' => $status->label(),
                ])
                ->all(),
            'beds' => Bed::query()
                ->with('ward:id,code')
                ->orderBy('ward_id')
                ->orderBy('sort_order')
                ->orderBy('code')
                ->get(['id', 'code', 'ward_id'])
                ->map(fn (Bed $bed): array => [
                    'id' => $bed->id,
                    'code' => $bed->code,
                    'ward' => $bed->ward?->code,
                ])
                ->all(),
            'consultants' => $this->consultantOptions(),
            'paymentModes' => PaymentMode::query()->active()->ordered()->get(['id', 'code', 'name']),
            'totals' => [
                'all' => Admission::query()->count(),
                'active' => Admission::query()->active()->count(),
                'discharged' => Admission::query()->discharged()->count(),
            ],
        ]);
    }

    public function create(Request $request): Response
    {
        return Inertia::render('Admissions/Create', [
            'beds' => $this->bedOptions(),
            'consultants' => $this->consultantOptions(),
            'specialities' => $this->specialityOptions(),
            'marketingPersons' => $this->marketingPersonOptions(),
            'paymentModes' => PaymentMode::query()->active()->ordered()->get(['id', 'code', 'name']),
            'profileOptions' => $this->profileOptions(),
            'lookups' => $this->encounterOptions(),
            'referrals' => [],
            'defaults' => [
                'admitted_at' => now()->format('Y-m-d\TH:i'),
                'bed_id' => $request->integer('bed_id') ?: null,
                'country' => config('hospital.default_country'),
            ],
        ]);
    }

    public function store(StoreAdmissionRequest $request): RedirectResponse
    {
        $admission = $this->admissions->create($request->validated(), $request->user());

        return redirect()
            ->route('dashboard')
            ->with('success', "Admission saved for {$admission->patient_name} ({$admission->ip_no}).");
    }

    public function show(Admission $admission): Response
    {
        $admission->load(['patient', 'referrals.consultant', 'referrals.marketingPerson', 'consultant', 'speciality', 'paymentMode', 'bed.ward', 'createdBy', 'roomChanges.fromBed', 'roomChanges.toBed', 'roomChanges.changedBy']);

        return Inertia::render('Admissions/Show', [
            'admission' => $this->census->occupantPayload($admission) + [
                'remarks' => $admission->remarks,
                'createdBy' => $admission->createdBy?->name,
                'speciality' => $admission->speciality?->name ?? $admission->consultant?->speciality?->name,
                'profile' => [
                    'huid' => $admission->huid,
                    'salutation' => $admission->salutation,
                    'bloodGroup' => $admission->blood_group,
                    'religion' => $admission->religion,
                    'occupation' => $admission->occupation,
                    'abhaNumber' => $admission->abha_number,
                    'nationalId' => $admission->national_id,
                    'relation' => $admission->relation,
                    'relationName' => $admission->relation_name,
                    'relationMobile' => $admission->relation_mobile,
                    'isVip' => (bool) $admission->is_vip,
                    'isMlc' => (bool) $admission->is_mlc,
                    'mobile' => $admission->mobile,
                    'alternateMobile' => $admission->alternate_mobile,
                    'whatsapp' => $admission->whatsapp,
                    'email' => $admission->email,
                    'aadhar' => $admission->aadhar,
                    'nationality' => $admission->nationality,
                    'dob' => $admission->dob?->format('d/m/Y'),
                    'maritalStatus' => $admission->marital_status,
                    'address' => $admission->address,
                    'city' => $admission->city,
                    'state' => $admission->state,
                    'pincode' => $admission->pincode,
                    'country' => $admission->country,
                ],
                'roomChanges' => $admission->roomChanges
                    ->sortByDesc('created_at')
                    ->map(fn ($change): array => [
                        'id' => $change->id,
                        'from' => $change->fromBed?->code ?? 'Unassigned',
                        'to' => $change->toBed?->code ?? 'Unassigned',
                        'by' => $change->changedBy?->name,
                        'at' => $change->created_at?->format('d/m/Y H:i'),
                    ])
                    ->values()
                    ->all(),
            ],
            'referrals' => $admission->referrals
                ->map(fn ($referral): array => [
                    'id' => $referral->id,
                    'type' => $referral->type,
                    'label' => $referral->label(),
                ])
                ->values()
                ->all(),
            'vacantBeds' => $this->bedOptions(),
        ]);
    }

    public function edit(Admission $admission): Response
    {
        $admission->load(['patient', 'consultant.speciality', 'paymentMode', 'bed', 'encounter']);

        return Inertia::render('Admissions/Edit', [
            'admission' => [
                'id' => $admission->id,
                'patientId' => $admission->patient_id,
                'ipNo' => $admission->ip_no,
                'name' => $admission->patient_name,
                'gender' => $admission->gender,
                'age' => $admission->age,
                'huid' => $admission->huid,
                'salutation' => $admission->salutation,
                'mobile' => $admission->mobile,
                'alternateMobile' => $admission->alternate_mobile,
                'whatsapp' => $admission->whatsapp,
                'email' => $admission->email,
                'aadhar' => $admission->aadhar,
                'nationality' => $admission->nationality,
                'dob' => $admission->dob?->format('Y-m-d'),
                'maritalStatus' => $admission->marital_status,
                'bloodGroup' => $admission->blood_group,
                'religion' => $admission->religion,
                'occupation' => $admission->occupation,
                'abhaNumber' => $admission->abha_number,
                'nationalId' => $admission->national_id,
                'relation' => $admission->relation,
                'relationName' => $admission->relation_name,
                'relationMobile' => $admission->relation_mobile,
                'isVip' => (bool) $admission->is_vip,
                'isMlc' => (bool) $admission->is_mlc,
                'address' => $admission->address,
                'city' => $admission->city,
                'state' => $admission->state,
                'pincode' => $admission->pincode,
                'country' => $admission->country,
                'consultantId' => $admission->consultant_id,
                'specialityId' => $admission->speciality_id ?? $admission->consultant?->speciality_id,
                'paymentModeId' => $admission->payment_mode_id,
                'diagnosis' => $admission->diagnosis,
                'bedId' => $admission->currentBedId(),
                'bedCode' => $admission->bed?->code,
                'admittedAt' => $admission->admitted_at->format('Y-m-d\TH:i'),
                'remarks' => $admission->remarks,
                'status' => $admission->status->value,
                'statusLabel' => $admission->status->label(),
                'dischargedAt' => $admission->discharged_at?->format('d/m/Y H:i'),
                'departmentId' => $admission->encounter?->department_id,
                'patientTypeId' => $admission->encounter?->patient_type_id,
                'priceListId' => $admission->encounter?->price_list_id,
                'caseTypeId' => $admission->encounter?->case_type_id,
                'sourceOfAdmissionId' => $admission->encounter?->source_of_admission_id,
                'referralSourceId' => $admission->encounter?->referral_source_id,
                'referralSourceName' => $admission->encounter?->referral_source_name,
                'referralDoctorId' => $admission->encounter?->referral_doctor_id,
                'secondaryDoctorId' => $admission->encounter?->secondary_doctor_id,
                'patientStatusId' => $admission->encounter?->patient_status_id,
                'estimatedAmount' => $admission->encounter?->estimated_amount,
                'admissionType' => $admission->admission_type,
                'dayCare' => (bool) $admission->day_care,
                'bedTypeId' => $admission->bed_type_id,
                'billableBedTypeId' => $admission->billable_bed_type_id,
                'expectedDischargeDate' => $admission->expected_discharge_date?->format('Y-m-d'),
                'estimatedRemarks' => $admission->estimated_remarks,
                'pharmacyPayTypeId' => $admission->pharmacy_pay_type_id,
            ],
            'referrals' => $admission->referrals()
                ->get()
                ->map(fn (Referral $referral): array => [
                    'type' => $referral->type,
                    'consultant_id' => $referral->consultant_id,
                    'marketing_person_id' => $referral->marketing_person_id,
                    'staff_employee_code' => $referral->staff_employee_code,
                    'staff_name' => $referral->staff_name,
                    'ambulance_name' => $referral->ambulance_name,
                    'ambulance_mobile' => $referral->ambulance_mobile,
                    'outside_doctor_name' => $referral->outside_doctor_name,
                ])
                ->all(),
            'marketingPersons' => $this->marketingPersonOptions(),
            'beds' => $this->bedOptions(vacantOnly: true, currentBedId: $admission->currentBedId()),
            'consultants' => $this->consultantOptions(),
            'specialities' => $this->specialityOptions(),
            'paymentModes' => PaymentMode::query()->active()->ordered()->get(['id', 'code', 'name']),
            'profileOptions' => $this->profileOptions(),
            'lookups' => $this->encounterOptions(),
        ]);
    }

    public function update(UpdateAdmissionRequest $request, Admission $admission): RedirectResponse
    {
        $previousBedId = $admission->currentBedId();
        $updated = $this->admissions->update($admission, $request->validated(), $request->user());

        $message = "Admission {$updated->ip_no} updated.";

        if ($updated->currentBedId() !== $previousBedId) {
            $message .= ' Bed change recorded in the transfer history.';
        }

        return redirect()
            ->route('admissions.show', $updated)
            ->with('success', $message);
    }

    /**
     * Admission dates are mandatory on the register and may span at most 92 days.
     */
    private function assertAdmissionRange(string $from, string $to): void
    {
        if (! Carbon::hasFormat($from, 'Y-m-d')) {
            throw ValidationException::withMessages(['from' => 'Choose a valid “Admission from” date.']);
        }

        if (! Carbon::hasFormat($to, 'Y-m-d')) {
            throw ValidationException::withMessages(['to' => 'Choose a valid “Admission to” date.']);
        }

        $start = Carbon::createFromFormat('Y-m-d', $from)->startOfDay();
        $end = Carbon::createFromFormat('Y-m-d', $to)->startOfDay();

        if ($start->greaterThan($end)) {
            throw ValidationException::withMessages(['to' => 'The “Admission to” date must be on or after the from date.']);
        }

        if ($start->diffInDays($end) > 92) {
            throw ValidationException::withMessages(['to' => 'The admission date range cannot be longer than 92 days.']);
        }
    }

    /**
     * Beds offered by the admission form: only vacant ones, plus the patient's
     * own bed when editing (so the current value stays selectable).
     *
     * @return array<int, array<string, mixed>>
     */
    private function bedOptions(bool $vacantOnly = true, ?int $currentBedId = null): array
    {
        $occupiedIds = PatientBedMovement::query()
            ->where('is_current', true)
            ->whereHas('admission', fn ($query) => $query->active())
            ->pluck('bed_id')
            ->when($currentBedId !== null, fn ($ids) => $ids->reject(fn (int $id): bool => $id === $currentBedId))
            ->values()
            ->all();

        return Bed::query()
            ->active()
            ->with('ward:id,code,name')
            ->when($vacantOnly, fn ($query) => $query->whereNotIn('id', $occupiedIds))
            ->orderBy('ward_id')
            ->orderBy('sort_order')
            ->get()
            ->map(fn (Bed $bed): array => [
                'id' => $bed->id,
                'code' => $bed->code,
                'ward' => $bed->ward?->code,
                'isCurrent' => $bed->id === $currentBedId,
            ])
            ->all();
    }

    /**
     * Option lists for the patient identity block (salutations, marital
     * statuses, countries) sourced from config/hospital.php.
     *
     * @return array<string, mixed>
     */
    private function profileOptions(): array
    {
        return [
            'salutations' => config('hospital.salutations'),
            'maritalStatuses' => config('hospital.marital_statuses'),
            'bloodGroups' => config('hospital.blood_groups'),
            'relations' => config('hospital.relations'),
            'countries' => config('hospital.countries'),
            'defaultCountry' => config('hospital.default_country'),
        ];
    }

    /**
     * @return array<int, array{value: int, label: string}>
     */
    /**
     * Lookup lists for the encounter and IP-admission fields.
     *
     * @return array<string, array<int, array{value: int, label: string}>>
     */
    private function encounterOptions(): array
    {
        $options = fn (string $class): array => $class::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name'])
            ->map(fn ($row): array => ['value' => $row->id, 'label' => $row->name])
            ->all();

        return [
            'departments' => Department::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(['id', 'name'])
                ->map(fn (Department $row): array => ['value' => $row->id, 'label' => $row->name])
                ->all(),
            'patientTypes' => $options(PatientType::class),
            'priceLists' => $options(PriceList::class),
            'caseTypes' => $options(CaseType::class),
            'admissionSources' => $options(AdmissionSource::class),
            'referralSources' => $options(ReferralSource::class),
            'patientStatuses' => $options(PatientStatus::class),
            'bedTypes' => $options(BedType::class),
            'pharmacyPayTypes' => $options(PharmacyPayType::class),
        ];
    }

    private function marketingPersonOptions(): array
    {
        return MarketingPerson::query()
            ->active()
            ->ordered()
            ->get(['id', 'name'])
            ->map(fn (MarketingPerson $person): array => [
                'value' => $person->id,
                'label' => $person->name,
            ])
            ->all();
    }

    /**
     * @return Collection<int, array{id: int, name: string, specialityId: int|null, specialityName: string|null}>
     */
    private function consultantOptions()
    {
        return Consultant::query()
            ->active()
            ->ordered()
            ->with('speciality:id,name')
            ->get(['id', 'name', 'speciality_id'])
            ->map(fn (Consultant $consultant): array => [
                'id' => $consultant->id,
                'name' => $consultant->name,
                'specialityId' => $consultant->speciality_id,
                'specialityName' => $consultant->speciality?->name,
            ]);
    }

    /**
     * @return Collection<int, array{id: int, name: string}>
     */
    private function specialityOptions()
    {
        return Speciality::query()
            ->active()
            ->ordered()
            ->get(['id', 'name'])
            ->map(fn (Speciality $speciality): array => [
                'id' => $speciality->id,
                'name' => $speciality->name,
            ]);
    }
}
