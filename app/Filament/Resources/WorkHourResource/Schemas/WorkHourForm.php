<?php

declare(strict_types=1);

namespace Modules\Employee\Filament\Resources\WorkHourResource\Schemas;

use App\Support\AccountFeatures;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Section;
use Illuminate\Support\Facades\Auth;
use Modules\Employee\Enums\WorkHourStatusEnum;
use Modules\Employee\Enums\WorkHourTypeEnum;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceForm;

/** Una timbratura: chi, che cosa (entrata, uscita, pausa) e quando. */
class WorkHourForm extends XotBaseResourceForm
{
    /**
     * @return array<string|int, Component>
     */
    public function getFormSchema(): array
    {
        return [
            'details' => Section::make()
                ->columnSpanFull()
                ->schema([
                    'employee_id' => Select::make('employee_id')
                        ->options(static fn (): array => AccountFeatures::companyUserOptions(Auth::user()))
                        ->searchable()
                        ->preload()
                        ->required(),
                    'type' => Select::make('type')
                        ->options(WorkHourTypeEnum::class)
                        ->required(),
                    'timestamp' => DateTimePicker::make('timestamp')
                        ->seconds(false)
                        ->default(now())
                        ->maxDate(now()->addDay())
                        ->required(),
                    'status' => Select::make('status')
                        ->options(WorkHourStatusEnum::class)
                        ->default(WorkHourStatusEnum::PENDING)
                        ->required(),
                    'notes' => Textarea::make('notes')
                        ->maxLength(1000)
                        ->columnSpanFull(),
                ])
                ->columns(2),
        ];
    }
}
