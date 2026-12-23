<?php

declare(strict_types=1);

use Carbon\CarbonImmutable;
use Modules\Employee\Models\TimePunch;

// Migrazione iTER7 -> Employee: logica pura, senza database.
test('timbratura chiusa calcola minuti e costo manodopera', function (): void {
    $punch = new TimePunch([
        'started_at' => CarbonImmutable::parse('2026-12-23 08:00'),
        'ended_at' => CarbonImmutable::parse('2026-12-23 10:30'),
    ]);

    expect($punch->isOpen())->toBeFalse()
        ->and($punch->durationMinutes())->toBe(150)
        ->and($punch->laborCostCents(3000))->toBe(7500)
        ->and($punch->isApproved())->toBeFalse();
});

test('timbratura aperta non ha durata senza adesso', function (): void {
    $punch = new TimePunch(['started_at' => CarbonImmutable::parse('2026-12-23 08:00')]);

    expect($punch->isOpen())->toBeTrue()
        ->and($punch->durationMinutes())->toBeNull()
        ->and($punch->laborCostCents(3000))->toBeNull();
});
