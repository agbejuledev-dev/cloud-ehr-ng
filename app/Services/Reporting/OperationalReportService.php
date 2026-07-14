<?php

declare(strict_types=1);

namespace App\Services\Reporting;

use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\Diagnosis;
use App\Models\Drug;
use App\Models\LaboratoryTest;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\User;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

final class OperationalReportService
{
    /** @return array<string, mixed> */
    public function build(CarbonImmutable $start, CarbonImmutable $end): array
    {
        return [
            'period' => [
                'start' => $start,
                'end' => $end,
                'label' => $start->format('d M Y').' – '.$end->format('d M Y'),
            ],
            'metrics' => $this->metrics($start, $end),
            'activity_trend' => $this->activityTrend($start, $end),
            'appointment_statuses' => $this->statusBreakdown(Appointment::query()->whereBetween('scheduled_at', [$start, $end])),
            'prescription_statuses' => $this->statusBreakdown(Prescription::query()->whereBetween('prescribed_at', [$start, $end])),
            'laboratory_statuses' => $this->statusBreakdown(LaboratoryTest::query()->whereBetween('requested_at', [$start, $end])),
            'top_diagnoses' => $this->topDiagnoses($start, $end),
            'inventory' => [
                'active' => Drug::query()->where('status', 'active')->count(),
                'low_stock' => Drug::query()->where('status', 'active')->whereColumn('stock_quantity', '<=', 'reorder_level')->count(),
                'expired' => Drug::query()->whereNotNull('expiry_date')->whereDate('expiry_date', '<', today())->count(),
            ],
        ];
    }

    /** @return array<int, array{label: string, value: int, icon: string, tone: string}> */
    private function metrics(CarbonImmutable $start, CarbonImmutable $end): array
    {
        return [
            $this->metric('Patients registered', Patient::query()->whereBetween('registration_date', [$start, $end])->count(), 'bi-person-plus-fill', 'primary'),
            $this->metric('Appointments', Appointment::query()->whereBetween('scheduled_at', [$start, $end])->count(), 'bi-calendar2-week-fill', 'info'),
            $this->metric('Consultations', Consultation::query()->whereBetween('consulted_at', [$start, $end])->count(), 'bi-clipboard2-pulse-fill', 'success'),
            $this->metric('Diagnoses', Diagnosis::query()->whereBetween('diagnosed_at', [$start, $end])->count(), 'bi-clipboard2-check-fill', 'warning'),
            $this->metric('Prescriptions', Prescription::query()->whereBetween('prescribed_at', [$start, $end])->count(), 'bi-prescription2', 'neutral'),
            $this->metric('Laboratory requests', LaboratoryTest::query()->whereBetween('requested_at', [$start, $end])->count(), 'bi-test-tube', 'danger'),
            $this->metric('Active staff', User::query()->where('status', 'active')->count(), 'bi-people-fill', 'primary'),
        ];
    }

    /** @return array{labels: array<int, string>, series: array<int, array{name: string, values: array<int, int>, tone: string}>} */
    private function activityTrend(CarbonImmutable $start, CarbonImmutable $end): array
    {
        $days = collect();
        for ($day = $start->startOfDay(); $day->lte($end); $day = $day->addDay()) {
            $days->push($day);
        }

        $series = [
            ['name' => 'Registrations', 'values' => $this->dailyCounts(Patient::query(), 'registration_date', $start, $end, $days), 'tone' => 'primary'],
            ['name' => 'Appointments', 'values' => $this->dailyCounts(Appointment::query(), 'scheduled_at', $start, $end, $days), 'tone' => 'info'],
            ['name' => 'Consultations', 'values' => $this->dailyCounts(Consultation::query(), 'consulted_at', $start, $end, $days), 'tone' => 'success'],
        ];

        return [
            'labels' => $days->map(fn (CarbonInterface $day): string => $day->format('d M'))->all(),
            'series' => $series,
        ];
    }

    /**
     * @param Builder<*> $query
     * @param  Collection<int, CarbonInterface>  $days
     * @return array<int, int>
     */
    private function dailyCounts(Builder $query, string $column, CarbonImmutable $start, CarbonImmutable $end, Collection $days): array
    {
        $counts = $query
            ->whereBetween($column, [$start, $end])
            ->get([$column])
            ->countBy(fn ($model): string => $model->{$column}->format('Y-m-d'));

        return $days->map(fn (CarbonInterface $day): int => (int) $counts->get($day->format('Y-m-d'), 0))->all();
    }

    /** @param Builder<*> $query @return array<int, array{label: string, value: int}> */
    private function statusBreakdown(Builder $query): array
    {
        return $query
            ->get(['status'])
            ->countBy('status')
            ->sortDesc()
            ->map(fn (int $value, string $status): array => [
                'label' => str($status)->replace('_', ' ')->title()->toString(),
                'value' => $value,
            ])
            ->values()
            ->all();
    }

    /** @return array<int, array{description: string, code: string|null, count: int}> */
    private function topDiagnoses(CarbonImmutable $start, CarbonImmutable $end): array
    {
        return Diagnosis::query()
            ->whereBetween('diagnosed_at', [$start, $end])
            ->get(['diagnosis_code', 'diagnosis_description'])
            ->groupBy(fn (Diagnosis $diagnosis): string => ($diagnosis->diagnosis_code ?: 'NO-CODE').'|'.$diagnosis->diagnosis_description)
            ->map(function (Collection $group): array {
                /** @var Diagnosis $diagnosis */
                $diagnosis = $group->first();

                return [
                    'description' => $diagnosis->diagnosis_description,
                    'code' => $diagnosis->diagnosis_code,
                    'count' => $group->count(),
                ];
            })
            ->sortByDesc('count')
            ->take(8)
            ->values()
            ->all();
    }

    /** @return array{label: string, value: int, icon: string, tone: string} */
    private function metric(string $label, int $value, string $icon, string $tone): array
    {
        return compact('label', 'value', 'icon', 'tone');
    }
}
