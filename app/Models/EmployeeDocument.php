<?php

declare(strict_types=1);

namespace Modules\Employee\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Media\Models\Media;

/**
 * Documento del dipendente: il file sta in Media (Document dentro
 * Media, mai modulo top-level), qui solo il legame con la persona.
 *
 * Migrato da dade1987/gestionale_commesse (iTER7, Modules/HR) con
 * permesso dell'autore, adattato ai confini Laraxot (HR -> Employee).
 *
 * @property int $id
 * @property string $employee_id
 * @property int $media_id
 * @property string|null $title
 * @property string|null $kind
 */
final class EmployeeDocument extends Model
{
    protected $table = 'employee_documents';

    /** @var array<int, string> */
    protected $guarded = [];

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
}
