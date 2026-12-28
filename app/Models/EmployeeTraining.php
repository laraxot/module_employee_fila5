<?php

declare(strict_types=1);

namespace Modules\Employee\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Media\Models\Media;

/**
 * Formazione del dipendente (corso, patentino) con scadenza.
 *
 * Migrato da dade1987/gestionale_commesse (iTER7, Modules/HR) con
 * permesso dell'autore, adattato ai confini Laraxot (HR -> Employee);
 * l'attestato e' un file in Media.
 *
 * @property int $id
 * @property string $employee_id
 * @property int|null $media_id
 * @property string $name
 * @property CarbonInterface|null $completed_at
 * @property CarbonInterface|null $expires_at
 * @property string|null $notes
 */
final class EmployeeTraining extends Model
{
    protected $table = 'employee_trainings';

    /** @var array<int, string> */
    protected $guarded = [];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['completed_at' => 'date', 'expires_at' => 'date'];
    }

    /** @return BelongsTo<Employee, $this> */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /** @return BelongsTo<Media, $this> */
    public function media(): BelongsTo
    {
        return $this->belongsTo(Media::class);
    }

    public function isExpired(?CarbonInterface $today = null): bool
    {
        return $this->expires_at !== null
            && $this->expires_at->lt(($today ?? now())->startOfDay());
    }
}
