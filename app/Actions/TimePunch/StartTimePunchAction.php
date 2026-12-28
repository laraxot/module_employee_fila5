<?php

declare(strict_types=1);

namespace Modules\Employee\Actions\TimePunch;

use Carbon\CarbonImmutable;
use DomainException;
use Modules\Employee\Models\TimePunch;

/**
 * Apre una timbratura; una sola aperta per dipendente.
 *
 * Migrato da dade1987/gestionale_commesse (iTER7,
 * Interventions/StartTimePunchAction) con permesso dell'autore,
 * adattato: la persona e' Employee, la commessa e' un id WorkOrder.
 */
final class StartTimePunchAction
{
    public function execute(
        string $employeeId,
        ?int $workOrderId = null,
        ?string $userId = null,
        ?CarbonImmutable $startedAt = null,
    ): TimePunch {
        $open = TimePunch::query()
            ->where('employee_id', $employeeId)
            ->whereNull('ended_at')
            ->exists();
        if ($open) {
            throw new DomainException('Il dipendente ha gia una timbratura aperta.');
        }

        /** @var TimePunch $punch */
        $punch = TimePunch::query()->create([
            'employee_id' => $employeeId,
            'user_id' => $userId,
            'work_order_id' => $workOrderId,
            'started_at' => $startedAt ?? CarbonImmutable::now(),
            'ended_at' => null,
        ]);

        return $punch;
    }
}
