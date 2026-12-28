<?php

declare(strict_types=1);

return [
    'values' => [
        'clock_in' => [
            'label' => 'Entrata',
            'color' => 'success',
            'icon' => 'heroicon-o-arrow-right-end-on-rectangle',
            'description' => 'Inizio della giornata',
        ],
        'clock_out' => [
            'label' => 'Uscita',
            'color' => 'gray',
            'icon' => 'heroicon-o-arrow-right-start-on-rectangle',
            'description' => 'Fine della giornata',
        ],
        'break_start' => [
            'label' => 'Inizio pausa',
            'color' => 'warning',
            'icon' => 'heroicon-o-pause',
            'description' => 'La pausa comincia',
        ],
        'break_end' => [
            'label' => 'Fine pausa',
            'color' => 'info',
            'icon' => 'heroicon-o-play',
            'description' => 'Si riprende a lavorare',
        ],
    ],
];
