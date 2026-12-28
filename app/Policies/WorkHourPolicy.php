<?php

declare(strict_types=1);

namespace Modules\Employee\Policies;

use Modules\Employee\Models\WorkHour;
use Modules\User\Models\Policies\UserBasePolicy;
use Modules\Xot\Contracts\UserContract;

/**
 * Ognuno vede le proprie timbrature; chi ha `Manage:WorkHour` vede, aggiunge e corregge quelle di tutti.
 * Le timbrature non si eliminano: sono la base delle ore pagate.
 */
class WorkHourPolicy extends UserBasePolicy
{
    public function manage(UserContract $user): bool
    {
        return $user->can('Manage:WorkHour');
    }

    public function viewAny(UserContract $user): bool
    {
        return true;
    }

    public function view(UserContract $user, WorkHour $workHour): bool
    {
        $id = $user->getAuthIdentifier();

        return $this->manage($user) || (is_scalar($id) && (string) $id === (string) $workHour->employee_id);
    }

    public function create(UserContract $user): bool
    {
        return $this->manage($user);
    }

    public function update(UserContract $user, WorkHour $_workHour): bool
    {
        return $this->manage($user);
    }

    public function delete(UserContract $_user, WorkHour $_workHour): bool
    {
        return false;
    }

    public function deleteAny(UserContract $_user): bool
    {
        return false;
    }
}
