<?php

declare(strict_types=1);

namespace Modules\Employee\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Modules\Xot\Traits\EnumTrait;

/**
 * Tipo di timbratura.
 * Label, colore, icona e descrizione nelle traduzioni
 * (`employee::work_hour_type_enum.values.<valore>.*`), mai hardcoded.
 */
enum WorkHourTypeEnum: string implements HasColor, HasIcon, HasLabel
{
    use EnumTrait;

    case CLOCK_IN = 'clock_in';
    case CLOCK_OUT = 'clock_out';
    case BREAK_START = 'break_start';
    case BREAK_END = 'break_end';

    /**
     * Get all enum values as array.
     *
     * @return array<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
