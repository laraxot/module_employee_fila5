<?php

declare(strict_types=1);

return [
    'values' => [
        'pending' => [
            'label' => 'Da approvare',
            'color' => 'warning',
            'icon' => 'heroicon-o-clock',
            'description' => 'In attesa di conferma',
        ],
        'approved' => [
            'label' => 'Approvata',
            'color' => 'success',
            'icon' => 'heroicon-o-check-circle',
            'description' => 'Ore confermate',
        ],
        'rejected' => [
            'label' => 'Respinta',
            'color' => 'danger',
            'icon' => 'heroicon-o-x-circle',
            'description' => 'Ore non confermate',
        ],
    ],
];
