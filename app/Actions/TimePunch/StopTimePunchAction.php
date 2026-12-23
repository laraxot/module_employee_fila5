<?php

declare(strict_types=1);

namespace Modules\Employee\Actions\TimePunch;

use Carbon\CarbonImmutable;
use DomainException;
use Modules\Employee\Models\TimePunch;

/**
 * Chiude la timbratura aperta del dipendente.
 *
 * Migrato da dade1987/gestionale_commesse (iTER7,
 * Interventions/StopTimePunchAction) con permesso dell'autore,
 * adattato ai confini Laraxot (Employee).
 */
final class StopTimePunchAction
{
    public function execute(int $employeeId, ?CarbonImmutable $endedAt = null): TimePunch
    {
        /** @var TimePunch|null $punch */
        $punch = TimePunch::query()
            ->where('employee_id', $employeeId)
            ->whereNull('ended_at')
            ->latest('started_at')
            ->first();
        if ($punch === null) {
            throw new DomainException('Nessuna timbratura aperta da chiudere.');
        }

        $punch->forceFill(['ended_at' => $endedAt ?? CarbonImmutable::now()])->save();

        return $punch;
    }
}
