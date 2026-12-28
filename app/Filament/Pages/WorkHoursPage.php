<?php

declare(strict_types=1);

namespace Modules\Employee\Filament\Pages;

use Illuminate\Support\Facades\Auth;
use Modules\Employee\Models\WorkHour;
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

    /** @return array{currentStatus: string, workHoursToday: string} */
    public function getViewData(): array
    {
        $employeeId = (string) Auth::id();
        $minutes = (int) round(WorkHour::calculateWorkedHours($employeeId) * 60);

        return [
            'currentStatus' => (string) __('employee::work_hours.page.statuses.'.WorkHour::getCurrentStatus($employeeId)),
            'workHoursToday' => sprintf('%d:%02d', intdiv($minutes, 60), $minutes % 60),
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
