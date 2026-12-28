<?php

declare(strict_types=1);

namespace Modules\Employee\Actions\Gateways;

use Modules\Employee\Actions\Gateways\Concerns\MapsGatewaySchema;
use Modules\User\Models\User;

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
        $userId = $this->payloadUserId($payload);
        $role = $this->canonicalRole($payload['role'] ?? null);
        if ($teamId === null || $userId === null || $role === null) {
            return [];
        }
        $jobId = $payload['job_id'] ?? null;
        if (is_string($jobId) && trim($jobId) !== '') {
            return [];
        }
        // La persona e' la riga users (STI): la ditta e' quella corrente dell'utente.
        $query = User::query()->where('current_team_id', $teamId)->where('is_active', true);
        if ($role === 'worker') {
            $query->whereKey($userId);
        }
        $items = [];
        foreach ($query->orderBy('name')->limit(200)->get(['id', 'name']) as $person) {
            $items[] = [
                'employee_id' => (string) $person->getKey(),
                'user_id' => (string) $person->getKey(),
                'display_name' => (string) $person->name,
                'role_label' => null,
            ];
        }

        return ['team_id' => $teamId, 'items' => $items];
    }
}
