<?php

declare(strict_types=1);

use Carbon\CarbonImmutable;
use Modules\Employee\Enums\TimePunchStateEnum;
use Modules\Employee\Models\TimePunch;
use Modules\Employee\Tests\TestCase;

uses(TestCase::class);

// Migrazione iTER7 -> Employee: logica pura, senza database.
test('timbratura chiusa calcola minuti e costo manodopera', function (): void {
    $punch = new TimePunch([
        'started_at' => CarbonImmutable::parse('2026-12-23 08:00'),
        'ended_at' => CarbonImmutable::parse('2026-12-23 10:30'),
    ]);

    expect($punch->isOpen())->toBeFalse()
        ->and($punch->durationMinutes())->toBe(150)
        ->and($punch->laborCostCents(3000))->toBe(7500)
        ->and($punch->isApproved())->toBeFalse()
        ->and($punch->state())->toBe(TimePunchStateEnum::Closed);
});

test('timbratura aperta non ha durata senza adesso', function (): void {
    $punch = new TimePunch(['started_at' => CarbonImmutable::parse('2026-12-23 08:00')]);

    expect($punch->state())->toBe(TimePunchStateEnum::Open)
        ->and($punch->isOpen())->toBeTrue()
        ->and($punch->durationMinutes())->toBeNull()
        ->and($punch->laborCostCents(3000))->toBeNull();
});

test('timbratura approvata ha stato approved', function (): void {
    $punch = new TimePunch([
        'started_at' => CarbonImmutable::parse('2026-12-23 08:00'),
        'ended_at' => CarbonImmutable::parse('2026-12-23 10:30'),
        'approved_at' => CarbonImmutable::parse('2026-12-23 18:00'),
    ]);

    expect($punch->state())->toBe(TimePunchStateEnum::Approved)
        ->and($punch->isApproved())->toBeTrue()
        ->and(array_column(TimePunchStateEnum::cases(), 'value'))
        ->toBe(['open', 'closed', 'approved']);
});
