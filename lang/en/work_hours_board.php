<?php

declare(strict_types=1);

return [
    'columns' => [
        'worked' => ['label' => 'Hours'],
        'added' => ['label' => 'Added'],
        'reduced' => ['label' => 'Reduced'],
        'contract' => ['label' => 'Contract'],
        'from_contract' => ['label' => 'Per contract'],
        'day' => ['label' => 'Day'],
        'punches' => ['label' => 'Clockings'],
    ],
    'messages' => [
        'none' => ['message' => 'None'],
    ],
    'sections' => [
        'tolerance' => ['title' => 'Tolerance thresholds active'],
    ],
    'tolerance' => [
        'detail' => ['label' => 'Clock in ±15min, clock out ±15min'],
    ],
    'week' => 'Week from :from to :to',
    'caption' => 'Your hours this week',
    'previous' => 'Previous week',
    'next' => 'Next week',
    'open' => 'still at work',
];
