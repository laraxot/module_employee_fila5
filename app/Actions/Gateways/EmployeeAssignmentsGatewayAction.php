<?php

declare(strict_types=1);

namespace Modules\Employee\Actions\Gateways;

use Modules\Employee\Actions\Gateways\Concerns\MapsGatewaySchema;
use Modules\Employee\Models\Employee;

/**
 * Operazione proprietaria employee.assignments: personale unico
 * Employee (HR fuso qui), DTO senza costo orario/paga. Operaio
 * solo se stesso. L'assegnazione a una commessa sta in
 * WorkOrderAssignment (WorkOrder): con job_id e senza relazione
 * dichiarata sul modello Employee si nega ([]), mai tutta la
 * squadra spacciata per assegnata a quel lavoro.
 */
final class EmployeeAssignmentsGatewayAction
{
    use MapsGatewaySchema;

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function execute(array $payload): array
    {
        $teamId = $this->payloadInt($payload, 'team_id');
        $userId = $this->payloadInt($payload, 'user_id');
        $role = $this->canonicalRole($payload['role'] ?? null);
        if ($teamId === null || $userId === null || $role === null || ! class_exists(Employee::class)) {
            return [];
        }
        $jobId = $payload['job_id'] ?? null;
        if (is_string($jobId) && trim($jobId) !== '') {
            return [];
        }
        $userColumn = $this->column(Employee::class, ['user_id']);
        if ($role === 'worker' && $userColumn === null) {
            return [];
        }
        $query = Employee::query();
        if (! $this->scopeTenant($query, Employee::class, $teamId)) {
            return [];
        }
        if ($role === 'worker') {
            $query->where($userColumn, $userId);
        }
        $items = [];
        foreach ($query->orderBy('id')->limit(200)->get() as $employee) {
            $displayName = $this->stringAttribute($employee, ['name', 'full_name', 'display_name']);
            if ($displayName === null) {
                $first = $this->stringAttribute($employee, ['first_name']);
                $last = $this->stringAttribute($employee, ['last_name', 'surname']);
                $displayName = trim(($first ?? '').' '.($last ?? '')) ?: null;
            }
            if ($displayName === null) {
                return [];
            }
            $items[] = [
                'employee_id' => (string) $employee->getKey(),
                'user_id' => $userColumn === null ? null : $this->intAttribute($employee, [$userColumn]),
                'display_name' => $displayName,
                'role_label' => $this->stringAttribute($employee, ['role_label', 'job_title', 'position_name']),
            ];
        }

        return ['team_id' => $teamId, 'items' => $items];
    }
}
