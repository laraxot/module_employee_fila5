<?php

declare(strict_types=1);

namespace Modules\Employee\Filament\Resources\WorkHourResource\Tables;

use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;

class WorkHoursTable extends XotBaseResourceTable
{
    /**
     * @return array<string, Column>
     */
    public function getTableColumns(): array
    {
        return [
            // Telefono: sotto `sm` ogni riga e' una card (HasXotTable::stackedOnMobile) con una riga per colonna.
            // Restano chi, cosa, quando, stato; il resto compare da `md` (la ricerca per id/luogo funziona comunque).
            'id' => IDColumn::make('id')->toggleable(isToggledHiddenByDefault: true),
            'employee.name' => TextColumn::make('employee.name'),
            'type' => TextColumn::make('type')
                ->badge(),
            'timestamp' => TextColumn::make('timestamp')->dateTime('d/m/Y H:i')->sortable(),
            'location_name' => TextColumn::make('location_name')->searchable()->limit(30)->visibleFrom('md'),
            'status' => TextColumn::make('status')
                ->badge(),
            'approved_by' => TextColumn::make('approvedBy.name')->sortable()->searchable()->visibleFrom('md'),
            'approved_at' => TextColumn::make('approved_at')->dateTime('d/m/Y H:i')->sortable()->visibleFrom('md'),
            'created_at' => TextColumn::make('created_at')
                ->dateTime('d/m/Y H:i')
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),
        ];
    }
}
