<?php

namespace App\Http\Controllers;

use App\Models\Admission;
use App\Models\Bed;
use App\Models\Consultant;
use App\Models\PaymentMode;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function admissions(Request $request): Response
    {
        $filters = $this->admissionFilters($request);
        $sort = $request->string('sort')->toString();
        $direction = $request->string('direction')->toString() === 'asc' ? 'asc' : 'desc';

        $sortColumns = [
            'bed' => 'beds.code',
            'admitted' => 'admissions.admitted_at',
            'ip' => 'admissions.ip_no',
            'patient' => 'patients.name',
            'consultant' => 'consultants.name',
            'payment' => 'payment_modes.code',
            'status' => 'admissions.status',
        ];

        $query = $this->admissionQuery($filters);

        if ($sort !== '' && array_key_exists($sort, $sortColumns)) {
            $query->orderBy($sortColumns[$sort], $direction);
        } else {
            $query->orderByDesc('admissions.admitted_at');
        }

        $rows = $query
            ->orderByDesc('admissions.id')
            ->get()
            ->map(fn (Admission $admission): array => $this->admissionRow($admission))
            ->all();

        return Inertia::render('Reports/Admissions', [
            'rows' => $rows,
            'filters' => $filters,
            'sort' => $sort !== '' && array_key_exists($sort, $sortColumns) ? $sort : 'admitted',
            'direction' => $direction,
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
            'consultants' => Consultant::query()
                ->active()
                ->ordered()
                ->with('speciality:id,name')
                ->get(['id', 'name', 'speciality_id'])
                ->map(fn (Consultant $consultant): array => [
                    'id' => $consultant->id,
                    'name' => $consultant->name,
                    'specialityName' => $consultant->speciality?->name,
                ])
                ->all(),
            'paymentModes' => PaymentMode::query()->active()->ordered()->get(['id', 'code', 'name']),
            'summary' => [
                'count' => count($rows),
                'from' => $filters['from'],
                'to' => $filters['to'],
            ],
        ]);
    }

    /**
     * Filters for the admission register. The admission date range is mandatory
     * and defaults to the last seven days (today included) when omitted.
     *
     * @return array{search: string, ip: string, name: string, from: string, to: string, bed_id: string, consultant_id: string, payment_mode_id: string}
     */
    private function admissionFilters(Request $request): array
    {
        $from = $request->string('from')->toString();
        $to = $request->string('to')->toString();

        if ($from === '' && $to === '') {
            $from = now()->subDays(6)->toDateString();
            $to = now()->toDateString();
        }

        $this->assertAdmissionRange($from, $to);

        return [
            'search' => trim($request->string('search')->toString()),
            'ip' => trim($request->string('ip')->toString()),
            'name' => trim($request->string('name')->toString()),
            'from' => $from,
            'to' => $to,
            'bed_id' => $request->string('bed_id')->toString(),
            'consultant_id' => $request->string('consultant_id')->toString(),
            'payment_mode_id' => $request->string('payment_mode_id')->toString(),
        ];
    }

    /**
     * Both dates are required, must be ordered, and may span at most 92 days.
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
     * Human filename suffix for the admission register exports.
     *
     * @param  array{from: string, to: string}  $filters
     */
    private function admissionRangeSuffix(array $filters): string
    {
        if ($filters['from'] !== '' && $filters['from'] === $filters['to']) {
            return $filters['from'];
        }

        return $filters['from'].'_to_'.$filters['to'];
    }

    /**
     * @param  array{ip: string, name: string, from: string, to: string, bed_id: string, consultant_id: string, payment_mode_id: string}  $filters
     */
    private function admissionQuery(array $filters): Builder
    {
        return Admission::query()
            ->leftJoin('patients', 'patients.id', '=', 'admissions.patient_id')
            ->leftJoin('patient_bed_movements as pbm', function ($join): void {
                $join->on('pbm.admission_id', '=', 'admissions.id')->where('pbm.is_current', true);
            })
            ->leftJoin('beds', 'beds.id', '=', 'pbm.bed_id')
            ->leftJoin('consultants', 'consultants.id', '=', 'admissions.consultant_id')
            ->leftJoin('payment_modes', 'payment_modes.id', '=', 'admissions.payment_mode_id')
            ->select('admissions.*')
            ->with([
                'patient',
                'consultant:id,name,speciality_id',
                'consultant.speciality:id,name',
                'paymentMode:id,code',
                'bed:id,code',
            ])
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
            ->when($filters['ip'] !== '', fn ($query) => $query->where('admissions.ip_no', 'like', '%'.$filters['ip'].'%'))
            ->when($filters['name'] !== '', fn ($query) => $query->whereHas(
                'patient',
                fn ($patient) => $patient->where('name', 'like', '%'.$filters['name'].'%'),
            ))
            ->when($filters['bed_id'] !== '', fn ($query) => $query->where('pbm.bed_id', (int) $filters['bed_id']))
            ->when($filters['consultant_id'] !== '', fn ($query) => $query->where('admissions.consultant_id', (int) $filters['consultant_id']))
            ->when($filters['payment_mode_id'] !== '', fn ($query) => $query->where('admissions.payment_mode_id', (int) $filters['payment_mode_id']))
            ->whereDate('admissions.admitted_at', '>=', $filters['from'])
            ->whereDate('admissions.admitted_at', '<=', $filters['to']);
    }

    /**
     * @return array<string, mixed>
     */
    private function admissionRow(Admission $admission): array
    {
        return [
            'id' => $admission->id,
            'ipNo' => $admission->ip_no,
            'salutation' => $admission->salutation,
            'name' => $admission->patient_name,
            'gender' => ucfirst($admission->gender),
            'age' => $admission->age,
            'mobile' => $admission->mobile,
            'consultant' => $admission->consultant?->name,
            'diagnosis' => $admission->diagnosis,
            'referral1' => $admission->referral1,
            'referral2' => $admission->referral2,
            'paymentMode' => $admission->paymentMode?->code,
            'bed' => $admission->bed?->code,
            'status' => $admission->status->label(),
            'admittedAt' => $admission->admitted_at->format('d/m/Y H:i'),
        ];
    }

    public function discharges(Request $request): Response
    {
        $filters = $this->dischargeFilters($request);

        $rows = $this->dischargeQuery($filters)
            ->limit(300)
            ->get()
            ->map(fn (Admission $admission): array => $this->dischargeRow($admission))
            ->all();

        return Inertia::render('Reports/Discharges', [
            'rows' => $rows,
            'filters' => $filters,
            'paymentModes' => PaymentMode::query()->active()->ordered()->get(['code', 'name']),
            'summary' => [
                'count' => count($rows),
                'averageTurnaround' => $this->averageTurnaround($rows),
                'averageTurnaroundLabel' => $this->averageTurnaroundLabel($rows),
            ],
        ]);
    }

    /**
     * Discharge register filters. The discharged date range is mandatory and
     * defaults to the last seven days (today included) when omitted.
     *
     * @return array{ip: string, name: string, payment: string, from: string, to: string}
     */
    private function dischargeFilters(Request $request): array
    {
        $from = $request->string('from')->toString();
        $to = $request->string('to')->toString();

        if ($from === '' && $to === '') {
            $from = now()->subDays(6)->toDateString();
            $to = now()->toDateString();
        }

        $this->assertDischargeRange($from, $to);

        return [
            'search' => trim($request->string('search')->toString()),
            'ip' => trim($request->string('ip')->toString()),
            'name' => trim($request->string('name')->toString()),
            'payment' => $request->string('payment')->toString(),
            'from' => $from,
            'to' => $to,
        ];
    }

    /**
     * Both dates are required, must be ordered, and may span at most 93 days.
     */
    private function assertDischargeRange(string $from, string $to): void
    {
        if (! Carbon::hasFormat($from, 'Y-m-d')) {
            throw ValidationException::withMessages(['from' => 'Choose a valid “Discharged from” date.']);
        }

        if (! Carbon::hasFormat($to, 'Y-m-d')) {
            throw ValidationException::withMessages(['to' => 'Choose a valid “Discharged to” date.']);
        }

        $start = Carbon::createFromFormat('Y-m-d', $from)->startOfDay();
        $end = Carbon::createFromFormat('Y-m-d', $to)->startOfDay();

        if ($start->greaterThan($end)) {
            throw ValidationException::withMessages(['to' => 'The “Discharged to” date must be on or after the from date.']);
        }

        if ($start->diffInDays($end) > 93) {
            throw ValidationException::withMessages(['to' => 'The discharged date range cannot be longer than 93 days.']);
        }
    }

    /**
     * @param  array{ip: string, name: string, payment: string, from: string, to: string}  $filters
     */
    private function dischargeQuery(array $filters): Builder
    {
        return Admission::query()
            ->discharged()
            ->with(['patient', 'consultant:id,name', 'paymentMode:id,code', 'bed:id,code'])
            ->when($filters['search'] !== '', function ($query) use ($filters): void {
                $term = '%'.$filters['search'].'%';

                $query->where(function ($inner) use ($term): void {
                    $inner->where('ip_no', 'like', $term)
                        ->orWhereHas('patient', fn ($patient) => $patient
                            ->where('name', 'like', $term)
                            ->orWhere('mobile', 'like', $term)
                            ->orWhere('mrn', 'like', $term)
                            ->orWhere('op_no', 'like', $term));
                });
            })
            ->when($filters['ip'] !== '', fn ($query) => $query->where('ip_no', 'like', '%'.$filters['ip'].'%'))
            ->when($filters['name'] !== '', fn ($query) => $query->whereHas(
                'patient',
                fn ($patient) => $patient->where('name', 'like', '%'.$filters['name'].'%'),
            ))
            ->when(
                $filters['payment'] !== '',
                fn ($query) => $query->whereHas('paymentMode', fn ($relation) => $relation->where('code', $filters['payment'])),
            )
            ->whereDate('discharged_at', '>=', $filters['from'])
            ->whereDate('discharged_at', '<=', $filters['to'])
            ->orderByDesc('discharged_at');
    }

    /**
     * @return array<string, mixed>
     */
    private function dischargeRow(Admission $admission): array
    {
        return [
            'id' => $admission->id,
            'ipNo' => $admission->ip_no,
            'name' => $admission->patient_name,
            'gender' => ucfirst($admission->gender),
            'age' => $admission->age,
            'consultant' => $admission->consultant?->name,
            'diagnosis' => $admission->diagnosis,
            'paymentMode' => $admission->paymentMode?->code,
            'bed' => $admission->bed?->code,
            'admittedAt' => $admission->admitted_at->format('d/m/Y H:i'),
            'initiatedAt' => $admission->initiated_at?->format('d/m/Y H:i'),
            'summaryAt' => $admission->summary_completed_at?->format('d/m/Y H:i'),
            'accountsAt' => $admission->accounts_cleared_at?->format('d/m/Y H:i'),
            'pharmacyAt' => $admission->pharmacy_cleared_at?->format('d/m/Y H:i'),
            'summaryTaken' => $this->elapsedLabel($admission->initiated_at, $admission->summary_completed_at),
            'accountsTaken' => $this->elapsedLabel($admission->initiated_at, $admission->accounts_cleared_at),
            'pharmacyTaken' => $this->elapsedLabel($admission->initiated_at, $admission->pharmacy_cleared_at),
            'dischargedAt' => $admission->discharged_at?->format('d/m/Y H:i'),
            'turnaround' => $this->elapsedLabel($admission->initiated_at, $admission->discharged_at),
            'turnaroundHours' => $admission->initiated_at && $admission->discharged_at
                ? round($admission->initiated_at->diffInMinutes($admission->discharged_at) / 60, 1)
                : null,
        ];
    }

    public function exportAdmissions(Request $request): StreamedResponse
    {
        $filters = $this->admissionFilters($request);

        $rows = $this->admissionQuery($filters)
            ->get()
            ->map(fn (Admission $admission): array => $this->admissionRow($admission));

        $suffix = $this->admissionRangeSuffix($filters);

        return $this->csv("admissions-{$suffix}.csv", [
            'IP No', 'Patient', 'Gender', 'Age', 'Mobile', 'Consultant',
            'Diagnosis', 'Referral 1', 'Referral 2', 'Payment', 'Bed', 'Admitted at', 'Status',
        ], $rows->map(fn (array $row): array => [
            $row['ipNo'],
            $row['name'],
            $row['gender'],
            $row['age'],
            $row['mobile'],
            $row['consultant'],
            $row['diagnosis'],
            $row['referral1'],
            $row['referral2'],
            $row['paymentMode'],
            $row['bed'],
            $row['admittedAt'],
            $row['status'],
        ]));
    }

    /**
     * Download the admission register as a PDF containing every detail shown
     * on screen plus the active filters.
     */
    public function exportAdmissionsPdf(Request $request): \Illuminate\Http\Response
    {
        $filters = $this->admissionFilters($request);

        $rows = $this->admissionQuery($filters)
            ->get()
            ->map(fn (Admission $admission): array => $this->admissionRow($admission))
            ->all();

        $options = new Options;
        $options->set('isRemoteEnabled', false);
        $options->set('defaultFont', 'DejaVu Sans');

        $pdf = new Dompdf($options);
        $pdf->loadHtml(view('reports.admissions-pdf', [
            'rows' => $rows,
            'filters' => $filters,
            'generatedAt' => now()->format('d/m/Y H:i'),
        ])->render());
        $pdf->setPaper('a4', 'landscape');
        $pdf->render();

        $suffix = $this->admissionRangeSuffix($filters);

        return response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="admissions-'.$suffix.'.pdf"',
        ]);
    }

    public function exportDischarges(Request $request): StreamedResponse
    {
        $filters = $this->dischargeFilters($request);

        $rows = $this->dischargeQuery($filters)
            ->get()
            ->map(fn (Admission $admission): array => $this->dischargeRow($admission));

        return $this->csv('discharges.csv', [
            'IP No', 'Patient', 'Gender', 'Age', 'Consultant', 'Payment', 'Bed',
            'Admitted at', 'Initiated', 'Summary', 'Summary taken', 'Accounts', 'Accounts taken',
            'Pharmacy', 'Pharmacy taken', 'Discharged', 'Total time',
        ], $rows->map(fn (array $row): array => [
            $row['ipNo'],
            $row['name'],
            $row['gender'],
            $row['age'],
            $row['consultant'],
            $row['paymentMode'],
            $row['bed'],
            $row['admittedAt'],
            $row['initiatedAt'],
            $row['summaryAt'],
            $row['summaryTaken'],
            $row['accountsAt'],
            $row['accountsTaken'],
            $row['pharmacyAt'],
            $row['pharmacyTaken'],
            $row['dischargedAt'],
            $row['turnaround'],
        ]));
    }

    /**
     * Download the discharge register as a PDF, including the time each
     * clearance took and the active filters.
     */
    public function exportDischargesPdf(Request $request): \Illuminate\Http\Response
    {
        $filters = $this->dischargeFilters($request);

        $rows = $this->dischargeQuery($filters)
            ->get()
            ->map(fn (Admission $admission): array => $this->dischargeRow($admission))
            ->all();

        $options = new Options;
        $options->set('isRemoteEnabled', false);
        $options->set('defaultFont', 'DejaVu Sans');

        $pdf = new Dompdf($options);
        $pdf->loadHtml(view('reports.discharges-pdf', [
            'rows' => $rows,
            'filters' => $filters,
            'generatedAt' => now()->format('d/m/Y H:i'),
        ])->render());
        $pdf->setPaper('a4', 'landscape');
        $pdf->render();

        return response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="discharges-'.now()->format('Ymd-His').'.pdf"',
        ]);
    }

    /**
     * Time a clearance took, measured from the discharge intimation.
     */
    private function elapsedLabel(?Carbon $from, ?Carbon $to): ?string
    {
        if ($from === null || $to === null) {
            return null;
        }

        return $this->minutesLabel((int) $from->diffInMinutes($to));
    }

    /**
     * "2d 3h 15m" once a day is reached, otherwise "4h 05m".
     */
    private function minutesLabel(int $minutes): string
    {
        $minutes = max(0, $minutes);
        $days = intdiv($minutes, 1440);
        $hours = intdiv($minutes % 1440, 60);
        $rest = $minutes % 60;

        if ($days > 0) {
            return sprintf('%dd %dh %02dm', $days, $hours, $rest);
        }

        return sprintf('%dh %02dm', $hours, $rest);
    }

    /**
     * @param  array<int, array{turnaroundHours: float|null}>  $rows
     */
    private function averageTurnaround(array $rows): ?float
    {
        $values = array_filter(array_column($rows, 'turnaroundHours'), fn ($value): bool => $value !== null);

        return $values === [] ? null : round(array_sum($values) / count($values), 1);
    }

    /**
     * @param  array<int, array{turnaroundHours: float|null}>  $rows
     */
    private function averageTurnaroundLabel(array $rows): ?string
    {
        $average = $this->averageTurnaround($rows);

        return $average === null ? null : $this->minutesLabel((int) round($average * 60));
    }

    /**
     * @param  array<int, string>  $headings
     * @param  iterable<int, array<int, mixed>>  $rows
     */
    private function csv(string $filename, array $headings, iterable $rows): StreamedResponse
    {
        return response()->streamDownload(function () use ($headings, $rows): void {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, $headings);

            foreach ($rows as $row) {
                fputcsv($handle, $row);
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
