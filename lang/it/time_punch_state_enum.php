<?php

declare(strict_types=1);
/*
 * Chiavi lette da Modules\Xot\Traits\EnumTrait tramite TransTrait::transClass():
 * `employee::time_punch_state_enum.values.<valore>.<attributo>` (suffisso Enum nel nome file).
 */

return [
    'values' => [
        'open' => [
            'label' => 'Sta lavorando',
            'color' => 'info',
            'icon' => 'heroicon-o-play',
            'description' => 'Timbratura aperta, lavoro in corso',
        ],
        'closed' => [
            'label' => 'Da approvare',
            'color' => 'warning',
            'icon' => 'heroicon-o-clock',
            'description' => 'Timbratura chiusa, ore da convalidare',
        ],
        'approved' => [
            'label' => 'Ore approvate',
            'color' => 'success',
            'icon' => 'heroicon-o-check-circle',
            'description' => 'Ore convalidate, entrano nel costo commessa',
        ],
    ],
];
