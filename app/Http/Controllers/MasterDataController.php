<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Admission;
use App\Models\Bed;
use App\Models\Consultant;
use App\Models\Department;
use App\Models\MarketingPerson;
use App\Models\PaymentMode;
use App\Models\Speciality;
use App\Models\Ward;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

/**
 * One controller for every master table: wards, beds, specialities, consultants
 * and payment modes. Each has its own page with add, edit, hide and restore.
 */
class MasterDataController extends Controller
{
    /**
     * resource => [model class, inertia view, singular label, human name column]
     */
    private const RESOURCES = [
        'wards' => [Ward::class, 'Masters/Wards', 'ward', 'code'],
        'beds' => [Bed::class, 'Masters/Beds', 'bed', 'code'],
        'departments' => [Department::class, 'Masters/Departments', 'department', 'code'],
        'specialities' => [Speciality::class, 'Masters/Specialities', 'speciality', 'name'],
        'consultants' => [Consultant::class, 'Masters/Consultants', 'consultant', 'name'],
        'payment-modes' => [PaymentMode::class, 'Masters/PaymentModes', 'payment mode', 'code'],
        'marketing-persons' => [MarketingPerson::class, 'Masters/MarketingPersons', 'marketing person', 'name'],
    ];

    public function index(Request $request, string $resource): Response
    {
        [, $view] = $this->resolve($resource);
        $showHidden = $request->boolean('hidden');
        $sort = $request->string('sort')->toString();
        $direction = $request->string('direction')->toString() === 'desc' ? 'desc' : 'asc';

        $payload = match ($resource) {
            'wards' => $this->wards($showHidden, $sort, $direction),
            'beds' => $this->beds($showHidden, $sort, $direction),
            'departments' => $this->departments($showHidden, $sort, $direction),
            'specialities' => $this->specialities($showHidden, $sort, $direction),
            'consultants' => $this->consultants($showHidden, $sort, $direction),
            'payment-modes' => $this->paymentModes($showHidden, $sort, $direction),
            'marketing-persons' => $this->marketingPersons($showHidden, $sort, $direction),
        };

        return Inertia::render($view, array_merge([
            'rows' => $payload['rows'],
            'showingHidden' => $showHidden,
            'sort' => $sort,
            'direction' => $direction,
        ], $payload['options'] ?? []));
    }

    /**
     * Sort a master list by a whitelisted column, keeping the default order as
     * a tie-breaker. Unknown keys fall back to the default order.
     *
     * @param  Builder<Model>  $query
     * @param  array<string, string>  $columns
     * @param  array<string, string>  $defaults
     */
    private function applySort($query, string $sort, string $direction, array $columns, array $defaults): void
    {
        $column = $columns[$sort] ?? null;

        if ($column !== null) {
            $query->orderBy($column, $direction);
        }

        foreach ($defaults as $defaultColumn => $defaultDirection) {
            if ($defaultColumn !== $column) {
                $query->orderBy($defaultColumn, $defaultDirection);
            }
        }
    }

    /**
     * Natural ("human") order for text columns, so E1 < E2 < E10 and
     * ICU 1 - 2 < ICU 1 - 10 instead of the database's lexicographic order.
     *
     * @param  array<int, array<string, mixed>>  $rows
     * @param  array<string, string>  $map  sort key => row key
     */
    private function sortNaturally(array &$rows, string $sort, string $direction, array $map): void
    {
        $key = $map[$sort] ?? null;

        if ($key === null) {
            return;
        }

        usort($rows, fn (array $a, array $b): int => strnatcasecmp(
            (string) ($a[$key] ?? ''),
            (string) ($b[$key] ?? ''),
        ) * ($direction === 'desc' ? -1 : 1));
    }

    public function store(Request $request, string $resource): RedirectResponse
    {
        [$class, , $label] = $this->resolve($resource);
        $data = $request->validate($this->rules($resource));

        /** @var Model $model */
        $model = new $class;
        $model->fill($this->attributes($resource, $data));
        $model->forceFill(['is_active' => true])->save();

        ActivityLog::record('master.'.$this->actionName($resource, 'created'), $model, [
            'name' => $model->{$this->nameColumn($resource)},
        ]);

        return back()->with('success', ucfirst($label).' added.');
    }

    public function update(Request $request, string $resource, int $id): RedirectResponse
    {
        [$class, , $label] = $this->resolve($resource);

        /** @var Model $model */
        $model = $class::query()->findOrFail($id);
        $data = $request->validate($this->rules($resource, $model));

        $model->fill($this->attributes($resource, $data, $model))->save();

        ActivityLog::record('master.'.$this->actionName($resource, 'updated'), $model, [
            'name' => $model->{$this->nameColumn($resource)},
        ]);

        return back()->with('success', ucfirst($label).' updated.');
    }

    /**
     * "Delete" hides the record: it leaves every list and dropdown but stays in
     * the database, and can be restored from the hidden view.
     */
    public function hide(string $resource, int $id): RedirectResponse
    {
        [$class, , $label] = $this->resolve($resource);

        /** @var Model $model */
        $model = $class::query()->findOrFail($id);

        $this->assertCanHide($resource, $model);

        $model->forceFill(['is_active' => false])->save();

        ActivityLog::record('master.'.$this->actionName($resource, 'hidden'), $model, [
            'name' => $model->{$this->nameColumn($resource)},
        ]);

        return back()->with('success', ucfirst($label).' blocked. It no longer appears in forms or lists.');
    }

    public function restore(string $resource, int $id): RedirectResponse
    {
        [$class, , $label] = $this->resolve($resource);

        /** @var Model $model */
        $model = $class::query()->findOrFail($id);
        $model->forceFill(['is_active' => true])->save();

        ActivityLog::record('master.'.$this->actionName($resource, 'restored'), $model, [
            'name' => $model->{$this->nameColumn($resource)},
        ]);

        return back()->with('success', ucfirst($label).' restored.');
    }

    /**
     * @return array{0: class-string<Model>, 1: string, 2: string, 3: string}
     */
    private function resolve(string $resource): array
    {
        abort_unless(array_key_exists($resource, self::RESOURCES), 404);

        return self::RESOURCES[$resource];
    }

    private function nameColumn(string $resource): string
    {
        return $this->resolve($resource)[3];
    }

    private function actionName(string $resource, string $verb): string
    {
        $singular = match ($resource) {
            'wards' => 'ward',
            'beds' => 'bed',
            'departments' => 'department',
            'specialities' => 'speciality',
            'consultants' => 'consultant',
            'payment-modes' => 'payment_mode',
            'marketing-persons' => 'marketing_person',
        };

        return $singular.'_'.$verb;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function attributes(string $resource, array $data, ?Model $model = null): array
    {
        $sortOrder = $data['sort_order'] ?? null;

        return match ($resource) {
            'wards' => [
                'code' => strtoupper(trim((string) $data['code'])),
                'name' => trim((string) $data['name']),
                'sort_order' => $sortOrder ?? $this->nextSort(Ward::class),
            ],
            'beds' => [
                'ward_id' => (int) $data['ward_id'],
                'code' => strtoupper(trim((string) $data['code'])),
                'sort_order' => $sortOrder ?? $this->nextSort(Bed::class),
            ],
            'departments' => [
                'code' => strtoupper(trim((string) $data['code'])),
                'name' => trim((string) $data['name']),
                'sort_order' => $sortOrder ?? $this->nextSort(Department::class),
            ],
            'specialities' => [
                'name' => trim((string) $data['name']),
                'sort_order' => $sortOrder ?? $this->nextSort(Speciality::class),
            ],
            'consultants' => [
                'name' => trim((string) $data['name']),
                'speciality_id' => $data['speciality_id'] ?? null,
            ],
            'payment-modes' => [
                'code' => strtoupper(trim((string) $data['code'])),
                'name' => trim((string) $data['name']),
                'sort_order' => $sortOrder ?? $this->nextSort(PaymentMode::class),
            ],
            'marketing-persons' => [
                'name' => trim((string) $data['name']),
                'mobile' => $this->nullableText($data['mobile'] ?? null),
                'email' => $this->nullableText($data['email'] ?? null),
                'whatsapp' => $this->nullableText($data['whatsapp'] ?? null),
                'address' => $this->nullableText($data['address'] ?? null),
            ],
        };
    }

    private function nullableText(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $value = trim($value);

        return $value === '' ? null : $value;
    }

    /**
     * @return array<string, mixed>
     */
    private function rules(string $resource, ?Model $model = null): array
    {
        $id = $model?->getKey();

        return match ($resource) {
            'wards' => [
                'code' => ['required', 'string', 'max:20', Rule::unique('wards', 'code')->ignore($id)],
                'name' => ['required', 'string', 'max:60'],
                'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            ],
            'beds' => [
                'ward_id' => ['required', 'integer', 'exists:wards,id'],
                'code' => ['required', 'string', 'max:30', Rule::unique('beds', 'code')->ignore($id)],
                'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            ],
            'departments' => [
                'code' => ['required', 'string', 'max:20', Rule::unique('departments', 'code')->ignore($id)],
                'name' => ['required', 'string', 'max:80'],
                'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            ],
            'specialities' => [
                'name' => ['required', 'string', 'max:80', Rule::unique('specialities', 'name')->ignore($id)],
                'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            ],
            'consultants' => [
                'name' => ['required', 'string', 'max:120', Rule::unique('consultants', 'name')->ignore($id)],
                'speciality_id' => ['nullable', 'integer', 'exists:specialities,id'],
            ],
            'payment-modes' => [
                'code' => ['required', 'string', 'max:20', Rule::unique('payment_modes', 'code')->ignore($id)],
                'name' => ['required', 'string', 'max:60'],
                'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            ],
            'marketing-persons' => [
                'name' => ['required', 'string', 'max:120'],
                'mobile' => ['nullable', 'string', 'max:15', 'regex:/^\+?[0-9]{6,15}$/'],
                'email' => ['nullable', 'email', 'max:150'],
                'whatsapp' => ['nullable', 'string', 'max:15', 'regex:/^\+?[0-9]{6,15}$/'],
                'address' => ['nullable', 'string', 'max:500'],
            ],
        };
    }

    /**
     * @param  class-string<Model>  $class
     */
    private function nextSort(string $class): int
    {
        return (int) $class::query()->max('sort_order') + 1;
    }

    private function assertCanHide(string $resource, Model $model): void
    {
        if ($resource === 'wards' && $model->beds()->where('is_active', true)->exists()) {
            throw ValidationException::withMessages([
                'code' => 'This ward still has beds. Block or move its beds first.',
            ]);
        }

        if ($resource === 'beds' && Admission::query()->active()->whereHas('currentBedMovement', fn ($query) => $query->where('bed_id', $model->getKey()))->exists()) {
            throw ValidationException::withMessages([
                'code' => 'That bed has an active patient. Move the patient before blocking it.',
            ]);
        }
    }

    /**
     * @return array{rows: array<int, array<string, mixed>>, options?: array<string, mixed>}
     */
    private function wards(bool $showHidden, string $sort, string $direction): array
    {
        $query = Ward::query()
            ->withCount(['beds as active_beds_count' => fn ($query) => $query->where('is_active', true)])
            ->when(! $showHidden, fn ($query) => $query->where('is_active', true));

        $this->applySort($query, $sort, $direction, [
            'code' => 'code',
            'name' => 'name',
            'order' => 'sort_order',
        ], ['sort_order' => 'asc', 'code' => 'asc']);

        $rows = $query->get()
            ->map(fn (Ward $ward): array => [
                'id' => $ward->id,
                'code' => $ward->code,
                'name' => $ward->name,
                'sort_order' => $ward->sort_order,
                'isActive' => $ward->is_active,
                'bedsCount' => $ward->active_beds_count,
            ])
            ->all();

        $this->sortNaturally($rows, $sort, $direction, ['code' => 'code', 'name' => 'name']);

        return ['rows' => $rows];
    }

    /**
     * @return array{rows: array<int, array<string, mixed>>, options: array<string, mixed>}
     */
    private function beds(bool $showHidden, string $sort, string $direction): array
    {
        $query = Bed::query()
            ->with('ward:id,code,name,sort_order')
            ->withCount(['admissions as active_count' => fn ($query) => $query->active()])
            ->when(! $showHidden, fn ($query) => $query->where('is_active', true));

        $this->applySort($query, $sort, $direction, [
            'code' => 'code',
            'ward' => 'ward_id',
            'order' => 'sort_order',
        ], ['ward_id' => 'asc', 'sort_order' => 'asc', 'code' => 'asc']);

        $rows = $query->get()
            ->map(fn (Bed $bed): array => [
                'id' => $bed->id,
                'code' => $bed->code,
                'ward_id' => $bed->ward_id,
                'wardCode' => $bed->ward?->code,
                'wardName' => $bed->ward?->name,
                'wardSort' => $bed->ward?->sort_order,
                'sort_order' => $bed->sort_order,
                'isActive' => $bed->is_active,
                'occupied' => $bed->active_count > 0,
            ])
            ->all();

        $this->sortNaturally($rows, $sort, $direction, ['code' => 'code', 'ward' => 'wardCode']);

        return [
            'rows' => $rows,
            'options' => [
                'wardOptions' => Ward::query()
                    ->where('is_active', true)
                    ->orderBy('sort_order')
                    ->orderBy('code')
                    ->get(['id', 'code', 'name'])
                    ->map(fn (Ward $ward): array => ['value' => $ward->id, 'label' => $ward->code.' · '.$ward->name])
                    ->all(),
            ],
        ];
    }

    /**
     * @return array{rows: array<int, array<string, mixed>>}
     */
    private function departments(bool $showHidden, string $sort, string $direction): array
    {
        $query = Department::query()
            ->when(! $showHidden, fn ($query) => $query->where('is_active', true));

        $this->applySort($query, $sort, $direction, [
            'code' => 'code',
            'name' => 'name',
            'order' => 'sort_order',
        ], ['sort_order' => 'asc', 'code' => 'asc']);

        $rows = $query->get()
            ->map(fn (Department $department): array => [
                'id' => $department->id,
                'code' => $department->code,
                'name' => $department->name,
                'sort_order' => $department->sort_order,
                'isActive' => $department->is_active,
            ])
            ->all();

        $this->sortNaturally($rows, $sort, $direction, ['code' => 'code', 'name' => 'name']);

        return ['rows' => $rows];
    }

    /**
     * @return array{rows: array<int, array<string, mixed>>}
     */
    private function specialities(bool $showHidden, string $sort, string $direction): array
    {
        $query = Speciality::query()
            ->withCount('consultants')
            ->when(! $showHidden, fn ($query) => $query->where('is_active', true));

        $this->applySort($query, $sort, $direction, [
            'name' => 'name',
            'order' => 'sort_order',
        ], ['sort_order' => 'asc', 'name' => 'asc']);

        $rows = $query->get()
            ->map(fn (Speciality $speciality): array => [
                'id' => $speciality->id,
                'name' => $speciality->name,
                'sort_order' => $speciality->sort_order,
                'isActive' => $speciality->is_active,
                'consultantsCount' => $speciality->consultants_count,
            ])
            ->all();

        $this->sortNaturally($rows, $sort, $direction, ['name' => 'name']);

        return ['rows' => $rows];
    }

    /**
     * @return array{rows: array<int, array<string, mixed>>, options: array<string, mixed>}
     */
    private function consultants(bool $showHidden, string $sort, string $direction): array
    {
        $query = Consultant::query()
            ->with('speciality:id,name')
            ->when(! $showHidden, fn ($query) => $query->where('is_active', true));

        $this->applySort($query, $sort, $direction, [
            'name' => 'name',
            'speciality' => 'speciality_id',
        ], ['name' => 'asc']);

        $rows = $query->get()
            ->map(fn (Consultant $consultant): array => [
                'id' => $consultant->id,
                'name' => $consultant->name,
                'speciality_id' => $consultant->speciality_id,
                'specialityName' => $consultant->speciality?->name,
                'isActive' => $consultant->is_active,
            ])
            ->all();

        $this->sortNaturally($rows, $sort, $direction, ['name' => 'name', 'speciality' => 'specialityName']);

        return [
            'rows' => $rows,
            'options' => [
                'specialityOptions' => Speciality::query()
                    ->where('is_active', true)
                    ->orderBy('sort_order')
                    ->orderBy('name')
                    ->get(['id', 'name'])
                    ->map(fn (Speciality $speciality): array => ['value' => $speciality->id, 'label' => $speciality->name])
                    ->all(),
            ],
        ];
    }

    /**
     * @return array{rows: array<int, array<string, mixed>>}
     */
    private function paymentModes(bool $showHidden, string $sort, string $direction): array
    {
        $query = PaymentMode::query()
            ->withCount(['admissions as active_count' => fn ($query) => $query->active()])
            ->when(! $showHidden, fn ($query) => $query->where('is_active', true));

        $this->applySort($query, $sort, $direction, [
            'code' => 'code',
            'name' => 'name',
            'order' => 'sort_order',
        ], ['sort_order' => 'asc', 'code' => 'asc']);

        $rows = $query->get()
            ->map(fn (PaymentMode $mode): array => [
                'id' => $mode->id,
                'code' => $mode->code,
                'name' => $mode->name,
                'sort_order' => $mode->sort_order,
                'isActive' => $mode->is_active,
                'activeCount' => $mode->active_count,
            ])
            ->all();

        $this->sortNaturally($rows, $sort, $direction, ['code' => 'code', 'name' => 'name']);

        return ['rows' => $rows];
    }

    /**
     * @return array{rows: array<int, array<string, mixed>>}
     */
    private function marketingPersons(bool $showHidden, string $sort, string $direction): array
    {
        $query = MarketingPerson::query()
            ->when(! $showHidden, fn ($query) => $query->where('is_active', true));

        $this->applySort($query, $sort, $direction, [
            'name' => 'name',
            'mobile' => 'mobile',
            'email' => 'email',
        ], ['name' => 'asc']);

        $rows = $query->get()
            ->map(fn (MarketingPerson $person): array => [
                'id' => $person->id,
                'name' => $person->name,
                'mobile' => $person->mobile,
                'email' => $person->email,
                'whatsapp' => $person->whatsapp,
                'address' => $person->address,
                'isActive' => $person->is_active,
            ])
            ->all();

        $this->sortNaturally($rows, $sort, $direction, ['name' => 'name']);

        return ['rows' => $rows];
    }
}
