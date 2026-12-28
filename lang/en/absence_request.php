<?php

declare(strict_types=1);

return [
    'label' => 'Absence Request',
    'plural_label' => 'Absence Requests',
    'navigation_group' => 'Attendance & Absences',
    'fields' => [
        'section' => 'Request details',
        'user' => 'Employee',
        'type' => 'Type',
        'status' => 'Status',
        'starts_at' => 'Starts at',
        'ends_at' => 'Ends at',
        'notes' => 'Notes',
        'decided_by' => 'Decided by',
        'decided_at' => 'Decided at',
        'created_at' => ['label' => 'Created on'],
        'user_id' => ['label' => 'Person'],
    ],
    'types' => ['vacation' => 'Vacation', 'leave' => 'Leave', 'sick' => 'Sick leave', 'injury' => 'Injury'],
    'statuses' => ['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'],
    'actions' => ['approve' => 'Approve', 'reject' => 'Reject'],
    'navigation' => [
        'label' => 'Absence requests',
        'icon' => 'heroicon-o-calendar-days',
        'sort' => 30,
        'group' => 'Team and vehicles',
    ],
    'model' => ['create' => 'New absence request'],
];
