<?php

declare(strict_types=1);

namespace Modules\Employee\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Squadra di cantiere: gruppo di dipendenti assegnabile insieme.
 * In iTER7 non esiste un modello squadra (glossario senza squadra);
 * aggiunto in Employee per il giro artigiano Fabrino, una sola
 * anagrafica persona.
 *
 * Migrato da dade1987/gestionale_commesse (iTER7) con permesso
 * dell'autore, adattato ai confini Laraxot.
 *
 * @property int $id
 * @property string $name
 * @property int|null $leader_employee_id
 * @property bool $is_active
 */
final class Team extends Model
{
    protected $table = 'teams';

    /** @var array<int, string> */
    protected $guarded = [];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    /** @return BelongsToMany<Employee, $this> */
    public function employees(): BelongsToMany
    {
        return $this->belongsToMany(Employee::class, 'employee_team');
    }
}
