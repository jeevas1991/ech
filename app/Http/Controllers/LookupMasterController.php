<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\AdmissionSource;
use App\Models\BedType;
use App\Models\CaseType;
use App\Models\IdentifierType;
use App\Models\PatientStatus;
use App\Models\PatientType;
use App\Models\PharmacyPayType;
use App\Models\PriceList;
use App\Models\ReferralSource;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Admin for the small code/name lookup lists introduced with encounters.
 */
class LookupMasterController extends Controller
{
    /** @var array<string, array{0: class-string<Model>, 1: string, 2: string}> */
    private const RESOURCES = [
        'patient-types' => [PatientType::class, 'Patient type', 'patient type'],
        'price-lists' => [PriceList::class, 'Price list', 'price list'],
        'case-types' => [CaseType::class, 'Case type', 'case type'],
        'admission-sources' => [AdmissionSource::class, 'Admission source', 'admission source'],
        'referral-sources' => [ReferralSource::class, 'Referral source', 'referral source'],
        'patient-statuses' => [PatientStatus::class, 'Patient status', 'patient status'],
        'bed-types' => [BedType::class, 'Bed type', 'bed type'],
        'pharmacy-pay-types' => [PharmacyPayType::class, 'Pharmacy pay type', 'pharmacy pay type'],
        'identifier-types' => [IdentifierType::class, 'Identifier type', 'identifier type'],
    ];

    public function index(): Response
    {
        $resources = collect(self::RESOURCES)
            ->map(fn (array $config, string $key): array => [
                'key' => $key,
                'label' => $config[1],
                'rows' => $config[0]::query()
                    ->orderBy('is_active', 'desc')
                    ->orderBy('sort_order')
                    ->orderBy('name')
                    ->get(['id', 'code', 'name', 'sort_order', 'is_active']),
            ])
            ->values()
            ->all();

        return Inertia::render('Masters/Lookups', ['resources' => $resources]);
    }

    public function store(Request $request, string $resource): RedirectResponse
    {
        $config = $this->config($resource);
        $data = $this->validated($request, $resource, null);
        $model = $config[0]::query()->create($data);

        ActivityLog::record('lookup.created', $model, ['type' => $resource, 'code' => $model->code]);

        return back()->with('success', $config[1].' added.');
    }

    public function update(Request $request, string $resource, int $id): RedirectResponse
    {
        $config = $this->config($resource);
        $model = $config[0]::query()->findOrFail($id);
        $data = $this->validated($request, $resource, $id);
        $model->update($data);

        ActivityLog::record('lookup.updated', $model, ['type' => $resource, 'code' => $model->code]);

        return back()->with('success', $config[1].' updated.');
    }

    public function hide(string $resource, int $id): RedirectResponse
    {
        $config = $this->config($resource);
        $model = $config[0]::query()->findOrFail($id);
        $model->update(['is_active' => false]);

        ActivityLog::record('lookup.hidden', $model, ['type' => $resource]);

        return back()->with('success', $config[1].' blocked.');
    }

    public function restore(string $resource, int $id): RedirectResponse
    {
        $config = $this->config($resource);
        $model = $config[0]::query()->findOrFail($id);
        $model->update(['is_active' => true]);

        ActivityLog::record('lookup.restored', $model, ['type' => $resource]);

        return back()->with('success', $config[1].' restored.');
    }

    /**
     * @return array{0: class-string<Model>, 1: string, 2: string}
     */
    private function config(string $resource): array
    {
        abort_unless(array_key_exists($resource, self::RESOURCES), 404);

        return self::RESOURCES[$resource];
    }

    /**
     * @return array{code: string, name: string, sort_order: int}
     */
    private function validated(Request $request, string $resource, ?int $id): array
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:20', Rule::unique(self::tableFor($resource), 'code')->ignore($id)],
            'name' => ['required', 'string', 'max:80'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);

        return [
            'code' => strtoupper(trim($data['code'])),
            'name' => trim($data['name']),
            'sort_order' => (int) ($data['sort_order'] ?? 0),
        ];
    }

    private static function tableFor(string $resource): string
    {
        $model = self::RESOURCES[$resource][0];

        return (new $model)->getTable();
    }
}
