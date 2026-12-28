<?php

declare(strict_types=1);

namespace Modules\Employee\Models;

use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Employee\Enums\TimePunchStateEnum;

/**
 * Timbratura su commessa con convalida ore (TimeApproval).
 *
 * Migrato da dade1987/gestionale_commesse (iTER7) con permesso
 * dell'autore, adattato ai confini Laraxot: in iTER7 TimePunch sta in
 * Interventions e TimeApproval e' solo nel glossario; in Laraxot le ore
 * della persona stanno in Employee e la commessa e' referenziata per id
 * (WorkOrder), senza doppia timbratura.
 *
 * @property int $id
 * @property string $employee_id
 * @property string|null $user_id
 * @property int|null $work_order_id
 * @property CarbonInterface $started_at
 * @property CarbonInterface|null $ended_at
 * @property string|null $approved_by_user_id
 * @property CarbonInterface|null $approved_at
 * @property string|null $notes
 */
final class TimePunch extends Model
{
    protected $table = 'time_punches';

    /** @var array<int, string> */
    protected $guarded = [];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'ended_at' => 'datetime',
            'approved_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<Employee, $this> */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /** Stato derivato: approvata > chiusa (da approvare) > aperta. */
    public function state(): TimePunchStateEnum
    {
        return match (true) {
            $this->approved_at !== null => TimePunchStateEnum::Approved,
            $this->ended_at !== null => TimePunchStateEnum::Closed,
            default => TimePunchStateEnum::Open,
        };
    }

    public function isOpen(): bool
    {
        return $this->state() === TimePunchStateEnum::Open;
    }

    public function isApproved(): bool
    {
        return $this->state() === TimePunchStateEnum::Approved;
    }

    /** Minuti lavorati; null finche' la timbratura e' aperta. */
    public function durationMinutes(?CarbonInterface $now = null): ?int
    {
        $end = $this->ended_at ?? $now;
        if ($end === null) {
            return null;
        }

        return max(0, (int) CarbonImmutable::instance($this->started_at)->diffInMinutes($end));
    }

    /** Costo manodopera in centesimi dal costo orario del dipendente. */
    public function laborCostCents(int $hourlyCostCents): ?int
    {
        $minutes = $this->durationMinutes();
        if ($minutes === null) {
            return null;
        }

        return (int) round($hourlyCostCents * $minutes / 60);
    }
}
