<?php

declare(strict_types=1);

namespace App\Services\Pharmacy;

use App\Models\Drug;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

final class DrugInventoryService
{
    /** @param array<string, mixed> $data */
    public function create(array $data, User $actor): Drug
    {
        return DB::transaction(fn (): Drug => Drug::query()->create([
            ...Arr::only($data, [
                'generic_name', 'brand_name', 'strength', 'dosage_form', 'route', 'manufacturer',
                'stock_quantity', 'reorder_level', 'unit', 'batch_number', 'expiry_date', 'status',
            ]),
            'created_by' => $actor->getKey(),
            'updated_by' => $actor->getKey(),
        ]));
    }

    /** @param array<string, mixed> $data */
    public function update(Drug $drug, array $data, User $actor): Drug
    {
        return DB::transaction(function () use ($drug, $data, $actor): Drug {
            $lockedDrug = Drug::query()->lockForUpdate()->findOrFail($drug->getKey());
            $lockedDrug->fill([
                ...Arr::only($data, [
                    'generic_name', 'brand_name', 'strength', 'dosage_form', 'route', 'manufacturer',
                    'stock_quantity', 'reorder_level', 'unit', 'batch_number', 'expiry_date', 'status',
                ]),
                'updated_by' => $actor->getKey(),
            ])->save();

            return $lockedDrug->refresh();
        });
    }
}
