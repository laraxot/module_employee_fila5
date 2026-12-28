<?php

declare(strict_types=1);

namespace Modules\Employee\Actions\TimePunch;

use Carbon\CarbonImmutable;
use DomainException;
use Modules\Employee\Models\TimePunch;

/**
 * Convalida ore (TimeApproval del glossario iTER7, senza modello in
 * sorgente): il titolare approva una timbratura chiusa; solo le ore
 * approvate entrano nel costo commessa.
 *
 * Migrato da dade1987/gestionale_commesse (iTER7) con permesso
 * dell'autore, adattato ai confini Laraxot (Employee).
 */
final class ApproveTimePunchAction
{
    public function execute(TimePunch $punch, string $approvedByUserId): TimePunch
    {
        if ($punch->isOpen()) {
            throw new DomainException('Non si approva una timbratura ancora aperta.');
        }
        if ($punch->isApproved()) {
            return $punch;
        }

        $punch->forceFill([
            'approved_by_user_id' => $approvedByUserId,
            'approved_at' => CarbonImmutable::now(),
        ])->save();

        return $punch;
    }
}
