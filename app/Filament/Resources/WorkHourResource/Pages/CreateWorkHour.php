<?php

declare(strict_types=1);

namespace Modules\Employee\Filament\Resources\WorkHourResource\Pages;

use Modules\Employee\Filament\Resources\WorkHourResource;
use Modules\Employee\Filament\Resources\WorkHourResource\Concerns\ValidatesWorkHour;
use Modules\Xot\Filament\Resources\Pages\XotBaseCreateRecord;

class CreateWorkHour extends XotBaseCreateRecord
{
    use ValidatesWorkHour;

    protected static string $resource = WorkHourResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getRecordReturnUrl($this->getResourceUrl('index'));
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $this->haltOnDuplicate($data);

        return $this->signDecision($data);
    }
}
