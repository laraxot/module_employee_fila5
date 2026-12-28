<?php

declare(strict_types=1);

namespace Modules\Employee\Actions\Gateways;

use Modules\WorkOrder\Actions\RecordWorkedMinutesAction;
use Modules\Employee\Actions\Gateways\Concerns\MapsGatewaySchema;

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
        $userId = $this->payloadUserId($payload);
        $jobId = $this->payloadString($payload, 'job_id', 128);
        $key = $this->payloadString($payload, 'idempotency_key', 191);
        $minutes = $payload['minutes'] ?? null;
        $workedOn = $this->payloadString($payload, 'worked_on', 10);
        if ($userId === null || $jobId === null || $key === null
            || ! is_int($minutes) || $minutes < 1 || $minutes > 1440
            || $workedOn === null || preg_match('/^\d{4}-\d{2}-\d{2}$/', $workedOn) !== 1) {
            return false;
        }

        return app(RecordWorkedMinutesAction::class)->execute($userId, $jobId, $minutes, $workedOn, $key);
    }
}
