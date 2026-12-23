<?php

declare(strict_types=1);

namespace Modules\Employee\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Modules\Xot\Traits\EnumTrait;

/**
 * Stato della timbratura, derivato dai timestamp (nessuna colonna stato):
 * aperta finche' non chiusa, da approvare finche' non convalidata.
 * Label, colore, icona e descrizione nelle traduzioni
 * (`employee::time_punch_state_enum.values.<valore>.*`), mai hardcoded.
 *
 * Migrato da dade1987/gestionale_commesse (iTER7) con permesso
 * dell'autore, adattato ai confini Laraxot (Employee).
 */
enum TimePunchStateEnum: string implements HasColor, HasIcon, HasLabel
{
    use EnumTrait;

    case Open = 'open';
    case Closed = 'closed';
    case Approved = 'approved';
}
