<?php

declare(strict_types=1);

namespace App\Services\Reporting;

use App\Models\Appointment;
use App\Models\LaboratoryTest;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\User;
use App\Models\VitalSign;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

final class DashboardTrendService
{
    /** @return array{title: string, description: string, labels: array<int, string>, values: array<int, int>, total: int} */
    public function build(User $user): array
    {
        $role = $user->primaryRole()?->slug ?? 'hospital_staff';
        $end = CarbonImmutable::today()->endOfDay();
        $start = $end->subDays(6)->startOfDay();
        $days = collect(range(0, 6))->map(fn (int $offset): CarbonImmutable => $start->addDays($offset));

        [$title, $description, $query, $column] = match ($role) {
            'doctor' => ['Assigned appointments', 'Your scheduled appointments during the last seven days.', Appointment::query()->where('assigned_doctor_id', $user->getKey()), 'scheduled_at'],
            'nurse' => ['Vital-sign activity', 'Observations you recorded during the last seven days.', VitalSign::query()->where('recorded_by', $user->getKey()), 'measured_at'],
            'records_officer' => ['Patient registrations', 'New patient records registered during the last seven days.', Patient::query(), 'registration_date'],
            'laboratory_scientist' => ['Completed laboratory work', 'Tests completed during the last seven days.', LaboratoryTest::query()->where('assigned_to', $user->getKey())->where('status', 'completed'), 'completed_at'],
            'pharmacist' => ['Dispensing activity', 'Prescriptions you dispensed during the last seven days.', Prescription::query()->where('dispensed_by', $user->getKey())->where('status', 'dispensed'), 'dispensed_at'],
            default => ['Patient registrations', 'Hospital patient-registration activity during the last seven days.', Patient::query(), 'registration_date'],
        };

        $values = $this->dailyCounts($query, $column, $start, $end, $days);

        return [
            'title' => $title,
            'description' => $description,
            'labels' => $days->map(fn (CarbonInterface $day): string => $day->format('D'))->all(),
            'values' => $values,
            'total' => array_sum($values),
        ];
    }

    /**
     * @param Builder<*> $query
     * @param  Collection<int, CarbonInterface>  $days
     * @return array<int, int>
     */
    private function dailyCounts(Builder $query, string $column, CarbonImmutable $start, CarbonImmutable $end, Collection $days): array
    {
        $counts = $query->whereNotNull($column)->whereBetween($column, [$start, $end])->get([$column])
            ->countBy(fn ($model): string => $model->{$column}->format('Y-m-d'));

        return $days->map(fn (CarbonInterface $day): int => (int) $counts->get($day->format('Y-m-d'), 0))->all();
    }
}
