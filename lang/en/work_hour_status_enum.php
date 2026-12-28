<?php

declare(strict_types=1);

return [
    'values' => [
        'pending' => [
            'label' => 'Pending',
            'color' => 'warning',
            'icon' => 'heroicon-o-clock',
            'description' => 'Waiting for approval',
        ],
        'approved' => [
            'label' => 'Approved',
            'color' => 'success',
            'icon' => 'heroicon-o-check-circle',
            'description' => 'Hours confirmed',
        ],
        'rejected' => [
            'label' => 'Rejected',
            'color' => 'danger',
            'icon' => 'heroicon-o-x-circle',
            'description' => 'Hours not confirmed',
        ],
    ],
];
