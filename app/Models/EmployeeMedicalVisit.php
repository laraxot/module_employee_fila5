<?php

declare(strict_types=1);

namespace Modules\Employee\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Media\Models\Media;

/**
 * Visita medica del dipendente con scadenza; referto in Media.
 *
 * Migrato da dade1987/gestionale_commesse (iTER7, Modules/HR) con
 * permesso dell'autore, adattato ai confini Laraxot (HR -> Employee).
 *
 * @property int $id
 * @property string $employee_id
 * @property int|null $media_id
 * @property CarbonInterface $visited_at
 * @property CarbonInterface|null $expires_at
 * @property string|null $notes
 */
final class EmployeeMedicalVisit extends Model
{
    protected $table = 'employee_medical_visits';

    /** @var array<int, string> */
    protected $guarded = [];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['visited_at' => 'date', 'expires_at' => 'date'];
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
