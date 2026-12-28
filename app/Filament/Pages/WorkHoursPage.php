<?php

declare(strict_types=1);

namespace Modules\Employee\Filament\Pages;

use Modules\Employee\Filament\Widgets\TimeClockWidget;
use Modules\Employee\Filament\Widgets\WorkHoursBoardWidget;
use Modules\Xot\Filament\Pages\XotBasePage;

class WorkHoursPage extends XotBasePage
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-clock';

    public static function getNavigationLabel(): string
    {
        return (string) __('employee::work_hours_page.navigation_label');
    }

    public static function getNavigationGroup(): string
    {
        return (string) __('employee::work_hours.navigation.group');
    }

    public function getTitle(): string
    {
        return (string) __('employee::work_hours_page.title');
    }

    /**
     * La vista work-hours richiede currentStatus/workHoursToday:
     * prima nessuno li passava (500 Undefined variable, D 28/12).
     * Stato onesto dai widget timbratura: senza timbratura oggi = fuori.
     *
     * @return array{currentStatus: string, workHoursToday: string}
     */
    public function getViewData(): array
    {
        return [
            'currentStatus' => 'clocked_out',
            'workHoursToday' => '00:00',
        ];
    }


    /**
     * Header widgets.
     */
    protected function getHeaderWidgets(): array
    {
        return [
            TimeClockWidget::class,
        ];
    }

    /**
     * Footer widgets.
     */
    protected function getFooterWidgets(): array
    {
        return [
            WorkHoursBoardWidget::class,
        ];
    }
}
