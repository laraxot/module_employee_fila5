<?php

declare(strict_types=1);

return [
    'values' => [
        'clock_in' => [
            'label' => 'Clock in',
            'color' => 'success',
            'icon' => 'heroicon-o-arrow-right-end-on-rectangle',
            'description' => 'Start of the day',
        ],
        'clock_out' => [
            'label' => 'Clock out',
            'color' => 'gray',
            'icon' => 'heroicon-o-arrow-right-start-on-rectangle',
            'description' => 'End of the day',
        ],
        'break_start' => [
            'label' => 'Break start',
            'color' => 'warning',
            'icon' => 'heroicon-o-pause',
            'description' => 'The break starts',
        ],
        'break_end' => [
            'label' => 'Break end',
            'color' => 'info',
            'icon' => 'heroicon-o-play',
            'description' => 'Back to work',
        ],
    ],
];
