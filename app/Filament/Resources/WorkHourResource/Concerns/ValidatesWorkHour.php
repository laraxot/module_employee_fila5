<?php

declare(strict_types=1);

namespace Modules\Employee\Filament\Resources\WorkHourResource\Concerns;

use Filament\Notifications\Notification;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Modules\Employee\Enums\WorkHourStatusEnum;
use Modules\Employee\Models\WorkHour;

/**
 * Regole comuni a nuova timbratura e modifica: niente doppioni e
 * approvazione firmata da chi la concede.
 */
trait ValidatesWorkHour
{
    /** @param array<string, mixed> $data */
    protected function haltOnDuplicate(array $data, ?WorkHour $current = null): void
    {
        $timestamp = $data['timestamp'] ?? null;
        if (! is_string($timestamp) && ! $timestamp instanceof \DateTimeInterface) {
            return;
        }

        $duplicate = WorkHour::query()
            ->where('employee_id', $data['employee_id'] ?? null)
            ->where('type', $data['type'] ?? null)
            ->where('timestamp', Carbon::parse($timestamp))
            ->when($current !== null, static fn ($query) => $query->whereKeyNot($current?->getKey()))
            ->exists();

        if (! $duplicate) {
            return;
        }

        Notification::make()
            ->danger()
            ->title((string) __('employee::work_hour.duplicate.title'))
            ->body((string) __('employee::work_hour.duplicate.body'))
            ->send();

        $this->halt();
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function signDecision(array $data): array
    {
        $status = $data['status'] ?? null;
        $status = $status instanceof WorkHourStatusEnum ? $status : WorkHourStatusEnum::tryFrom(is_string($status) ? $status : '');
        $decided = $status !== null && $status !== WorkHourStatusEnum::PENDING;

        $data['approved_by'] = $decided ? Auth::id() : null;
        $data['approved_at'] = $decided ? now() : null;

        return $data;
    }
}
