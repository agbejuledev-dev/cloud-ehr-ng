<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreDrugRequest;
use App\Http\Requests\UpdateDrugRequest;
use App\Models\Drug;
use App\Services\AuditLogger;
use App\Services\Pharmacy\DrugInventoryService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DrugController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Drug::class);

        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:150'],
            'status' => ['nullable', Rule::in(array_keys(config('pharmacy.drug_statuses', [])))],
            'stock' => ['nullable', Rule::in(['low', 'available', 'expired'])],
        ]);

        $drugs = Drug::query()
            ->when(filled($filters['q'] ?? null), function (Builder $query) use ($filters): void {
                $term = '%'.trim((string) $filters['q']).'%';
                $query->where(function (Builder $search) use ($term): void {
                    $search->where('generic_name', 'like', $term)
                        ->orWhere('brand_name', 'like', $term)
                        ->orWhere('strength', 'like', $term)
                        ->orWhere('batch_number', 'like', $term)
                        ->orWhere('manufacturer', 'like', $term);
                });
            })
            ->when(filled($filters['status'] ?? null), fn (Builder $query): Builder => $query->where('status', $filters['status']))
            ->when(($filters['stock'] ?? null) === 'low', fn (Builder $query): Builder => $query->whereColumn('stock_quantity', '<=', 'reorder_level'))
            ->when(($filters['stock'] ?? null) === 'available', fn (Builder $query): Builder => $query->whereColumn('stock_quantity', '>', 'reorder_level'))
            ->when(($filters['stock'] ?? null) === 'expired', fn (Builder $query): Builder => $query->whereDate('expiry_date', '<', today()))
            ->orderBy('generic_name')
            ->orderBy('strength')
            ->paginate(20)
            ->withQueryString();

        return view('pharmacy.drugs.index', [
            'drugs' => $drugs,
            'filters' => $filters,
            'activeCount' => Drug::query()->where('status', 'active')->count(),
            'lowStockCount' => Drug::query()->where('status', 'active')->whereColumn('stock_quantity', '<=', 'reorder_level')->count(),
            'expiredCount' => Drug::query()->whereNotNull('expiry_date')->whereDate('expiry_date', '<', today())->count(),
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Drug::class);

        return view('pharmacy.drugs.create');
    }

    public function store(StoreDrugRequest $request, DrugInventoryService $inventory, AuditLogger $auditLogger): RedirectResponse
    {
        Gate::authorize('create', Drug::class);
        $drug = $inventory->create($request->validated(), $request->user());

        $auditLogger->record(
            request: $request,
            event: 'drug',
            action: 'drug.created',
            user: $request->user(),
            subject: $drug,
            description: 'Added '.$drug->display_name.' to pharmacy inventory.',
            newValues: $this->auditValues($drug),
            statusCode: 201,
        );

        return redirect()->route('drugs.show', $drug)->with('status', 'Medicine added to inventory successfully.');
    }

    public function show(Request $request, Drug $drug, AuditLogger $auditLogger): View
    {
        Gate::authorize('view', $drug);
        $drug->load(['creator:id,public_id,first_name,last_name,staff_id', 'updater:id,public_id,first_name,last_name,staff_id']);

        $auditLogger->record(
            request: $request,
            event: 'drug',
            action: 'drug.viewed',
            user: $request->user(),
            subject: $drug,
            description: 'Viewed pharmacy inventory item '.$drug->display_name.'.',
        );

        return view('pharmacy.drugs.show', compact('drug'));
    }

    public function edit(Drug $drug): View
    {
        Gate::authorize('update', $drug);

        return view('pharmacy.drugs.edit', compact('drug'));
    }

    public function update(
        UpdateDrugRequest $request,
        Drug $drug,
        DrugInventoryService $inventory,
        AuditLogger $auditLogger,
    ): RedirectResponse {
        Gate::authorize('update', $drug);
        $oldValues = $this->auditValues($drug);
        $drug = $inventory->update($drug, $request->validated(), $request->user());

        $auditLogger->record(
            request: $request,
            event: 'drug',
            action: 'drug.updated',
            user: $request->user(),
            subject: $drug,
            description: 'Updated pharmacy inventory item '.$drug->display_name.'.',
            oldValues: $oldValues,
            newValues: $this->auditValues($drug),
        );

        return redirect()->route('drugs.show', $drug)->with('status', 'Medicine inventory updated successfully.');
    }

    /** @return array<string, mixed> */
    private function auditValues(Drug $drug): array
    {
        return $drug->only([
            'generic_name', 'brand_name', 'strength', 'dosage_form', 'route', 'manufacturer',
            'stock_quantity', 'reorder_level', 'unit', 'batch_number', 'expiry_date', 'status',
            'created_by', 'updated_by',
        ]);
    }
}
