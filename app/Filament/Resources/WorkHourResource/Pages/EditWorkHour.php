<?php

declare(strict_types=1);

namespace Modules\Employee\Filament\Resources\WorkHourResource\Pages;

use Modules\Employee\Filament\Resources\WorkHourResource;
use Modules\Employee\Filament\Resources\WorkHourResource\Concerns\ValidatesWorkHour;
use Modules\Employee\Models\WorkHour;
use Modules\Xot\Filament\Resources\Pages\XotBaseEditRecord;

/** Una timbratura si corregge, non si cancella: resta la prova delle ore. */
class EditWorkHour extends XotBaseEditRecord
{
    use ValidatesWorkHour;

    protected static string $resource = WorkHourResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getRecordReturnUrl($this->getResourceUrl('index'));
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $record = $this->getRecord();
        $this->haltOnDuplicate($data, $record instanceof WorkHour ? $record : null);

        return $this->signDecision($data);
    }
}
