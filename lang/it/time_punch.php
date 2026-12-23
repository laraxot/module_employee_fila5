<?php

declare(strict_types=1);

// Italiano semplice per l'artigiano. Migrazione iTER7 -> Employee.
return [
    'label' => 'Timbratura',
    'plural_label' => 'Timbrature',
    'navigation_group' => 'Persone',
    'fields' => [
        'employee' => 'Chi lavora',
        'work_order' => 'Commessa',
        'started_at' => 'Inizio',
        'ended_at' => 'Fine',
        'approved_at' => 'Ore approvate il',
        'hourly_cost' => 'Costo all ora',
    ],
    'actions' => [
        'start' => 'Inizia lavoro',
        'stop' => 'Finisci lavoro',
        'approve' => 'Approva le ore',
    ],
    'states' => [
        'open' => 'Sta lavorando',
        'closed' => 'Da approvare',
        'approved' => 'Ore approvate',
    ],
];
