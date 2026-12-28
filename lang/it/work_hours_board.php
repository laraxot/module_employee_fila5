<?php

declare(strict_types=1);

return [
    'columns' => [
        'worked' => ['label' => 'Ore'],
        'added' => ['label' => 'Aggiunte'],
        'reduced' => ['label' => 'Ridotte'],
        'contract' => ['label' => 'Contratto'],
        'from_contract' => ['label' => 'Da contratto'],
        'day' => ['label' => 'Giorno'],
        'punches' => ['label' => 'Timbrature'],
    ],
    'messages' => [
        'none' => ['message' => 'Nessuna'],
    ],
    'sections' => [
        'tolerance' => ['title' => 'Soglie di tolleranza attive'],
    ],
    'tolerance' => [
        'detail' => ['label' => 'Entrata ±15min, uscita ±15min'],
    ],
    'week' => 'Settimana dal :from al :to',
    'caption' => 'Le tue ore della settimana',
    'previous' => 'Settimana prima',
    'next' => 'Settimana dopo',
    'open' => 'ancora al lavoro',
];
