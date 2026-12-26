<?php

declare(strict_types=1);

namespace Modules\Employee\Actions\Gateways;

use Illuminate\Support\Facades\DB;
use Modules\Employee\Actions\Gateways\Concerns\MapsGatewaySchema;
use Modules\Employee\Models\Employee;
use Modules\Employee\Models\WorkHour;

/**
 * Operazione proprietaria employee.record_hours (outbox
 * ore.segnate): ore su WorkHour reale, dipendente risolto
 * dall'utente, idempotente solo con colonna
 * gateway_idempotency_key (migration additiva nel pacchetto).
 * Nessun costo/paga nel payload o nella scrittura.
 */
final class EmployeeRecordHoursGatewayAction
{
    use MapsGatewaySchema;

    /** @param array<string, mixed> $payload */
    public function execute(array $payload): bool
    {
        if ($this->hasPriceKeys($payload)) {
            return false;
        }
        $userId = $this->payloadInt($payload, 'user_id');
        $jobId = $this->payloadString($payload, 'job_id', 128);
        $key = $this->payloadString($payload, 'idempotency_key', 191);
        $minutes = $payload['minutes'] ?? null;
        $workedOn = $this->payloadString($payload, 'worked_on', 10);
        if ($userId === null || $jobId === null || $key === null
            || ! is_int($minutes) || $minutes < 1 || $minutes > 1440
            || $workedOn === null || preg_match('/^\d{4}-\d{2}-\d{2}$/', $workedOn) !== 1
            || ! class_exists(Employee::class) || ! class_exists(WorkHour::class)) {
            return false;
        }
        $employeeUserColumn = $this->column(Employee::class, ['user_id']);
        if ($employeeUserColumn === null || $this->tenantColumn(Employee::class) === null) {
            return false;
        }
        $employee = Employee::query()->where($employeeUserColumn, $userId)->first();
        if (! $employee instanceof Employee) {
            return false;
        }
        $employeeColumn = $this->column(WorkHour::class, ['employee_id']);
        $minutesColumn = $this->column(WorkHour::class, ['minutes', 'duration_minutes']);
        $hoursColumn = $this->column(WorkHour::class, ['hours', 'duration_hours']);
        $dateColumn = $this->column(WorkHour::class, ['worked_on', 'date', 'work_date']);
        $jobColumn = $this->column(WorkHour::class, ['work_order_id', 'job_id']);
        $keyColumn = $this->column(WorkHour::class, ['gateway_idempotency_key', 'idempotency_key', 'external_reference']);
        if ($employeeColumn === null || $dateColumn === null || $jobColumn === null || $keyColumn === null
            || ($minutesColumn === null && $hoursColumn === null)) {
            return false;
        }

        return DB::transaction(function () use ($employee, $jobId, $key, $minutes, $workedOn, $employeeColumn, $minutesColumn, $hoursColumn, $dateColumn, $jobColumn, $keyColumn): bool {
            $existing = WorkHour::query()->where($keyColumn, $key)->lockForUpdate()->first();
            if ($existing !== null) {
                return (string) $existing->getAttribute($employeeColumn) === (string) $employee->getKey();
            }
            $workHour = new WorkHour;
            $workHour->setAttribute($employeeColumn, $employee->getKey());
            $workHour->setAttribute($jobColumn, $jobId);
            $workHour->setAttribute($dateColumn, $workedOn);
            if ($minutesColumn !== null) {
                $workHour->setAttribute($minutesColumn, $minutes);
            } else {
                $workHour->setAttribute($hoursColumn, round($minutes / 60, 2));
            }
            $workHour->setAttribute($keyColumn, $key);
            $tenantColumn = $this->tenantColumn(WorkHour::class);
            $employeeTenantColumn = $this->tenantColumn(Employee::class);
            if ($tenantColumn !== null && $employeeTenantColumn !== null) {
                $workHour->setAttribute($tenantColumn, $employee->getAttribute($employeeTenantColumn));
            }

            return $workHour->save();
        });
    }
}
