<?php

declare(strict_types=1);
/*
 * Chiavi lette da Modules\Xot\Traits\EnumTrait tramite TransTrait::transClass():
 * `employee::time_punch_state_enum.values.<valore>.<attributo>` (suffisso Enum nel nome file).
 */

return [
    'values' => [
        'open' => [
            'label' => 'Working',
            'color' => 'info',
            'icon' => 'heroicon-o-play',
            'description' => 'Open time punch, work in progress',
        ],
        'closed' => [
            'label' => 'To approve',
            'color' => 'warning',
            'icon' => 'heroicon-o-clock',
            'description' => 'Closed time punch, hours to validate',
        ],
        'approved' => [
            'label' => 'Hours approved',
            'color' => 'success',
            'icon' => 'heroicon-o-check-circle',
            'description' => 'Validated hours, counted in job cost',
        ],
    ],
];
