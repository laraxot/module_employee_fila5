<?php

declare(strict_types=1);

/**
 * Adapter gateway Fabrino Employee: fail-closed prima del database.
 * I casi con dati veri (due ditte, due operai) vanno provati sui
 * submodule montati su zorin prima di accendere le env.
 */

use Modules\Employee\Actions\Gateways\EmployeeAssignmentsGatewayAction;
use Modules\Employee\Actions\Gateways\EmployeeRecordHoursGatewayAction;

test('ore con costo nel payload vengono negate', function (): void {
    expect((new EmployeeRecordHoursGatewayAction)->execute(
        ['user_id' => 2, 'job_id' => '3', 'minutes' => 60, 'worked_on' => '2026-12-26',
            'idempotency_key' => 'k1', 'hourly_cost' => 20]
    ))->toBeFalse();
});

test('assegnazioni senza tenant restano da collegare', function (): void {
    expect((new EmployeeAssignmentsGatewayAction)->execute([]))->toBe([]);
});
