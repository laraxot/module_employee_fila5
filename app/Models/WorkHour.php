<?php

declare(strict_types=1);

namespace Modules\Employee\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Employee\Database\Factories\WorkHourFactory;
use Modules\Employee\Enums\WorkHourStatusEnum;
use Modules\Employee\Enums\WorkHourTypeEnum;
use Modules\TechPlanner\Models\Profile;
use Modules\User\Models\User;

/**
 * Class WorkHour.
 *
 * @property int $id
 * @property string $employee_id
 * @property WorkHourTypeEnum $type
 * @property Carbon $timestamp
 * @property float|null $location_lat
 * @property float|null $location_lng
 * @property string|null $location_name
 * @property array<string, mixed>|null $device_info
 * @property string|null $photo_path
 * @property string|null $notes
 * @property WorkHourStatusEnum $status
 * @property string|null $approved_by
 * @property Carbon|null $approved_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Employee $employee
 * @property-read User|null $approvedBy
 * @property-read Profile|null $creator
 * @property-read string $formatted_date
 * @property-read string $formatted_date_time
 * @property-read string $formatted_time
 * @property-read Profile|null $updater
 *
 * @method static Builder<static>|WorkHour forDate(\Carbon\Carbon $date)
 * @method static Builder<static>|WorkHour forEmployee(string $employeeId)
 * @method static Builder<static>|WorkHour newModelQuery()
 * @method static Builder<static>|WorkHour newQuery()
 * @method static Builder<static>|WorkHour ofType(string $type)
 * @method static Builder<static>|WorkHour query()
 * @method static Builder<static>|WorkHour today()
 * @method static Builder<static>|WorkHour whereApprovedAt($value)
 * @method static Builder<static>|WorkHour whereApprovedBy($value)
 * @method static Builder<static>|WorkHour whereCreatedAt($value)
 * @method static Builder<static>|WorkHour whereDeviceInfo($value)
 * @method static Builder<static>|WorkHour whereEmployeeId($value)
 * @method static Builder<static>|WorkHour whereId($value)
 * @method static Builder<static>|WorkHour whereLocationLat($value)
 * @method static Builder<static>|WorkHour whereLocationLng($value)
 * @method static Builder<static>|WorkHour whereLocationName($value)
 * @method static Builder<static>|WorkHour whereNotes($value)
 * @method static Builder<static>|WorkHour wherePhotoPath($value)
 * @method static Builder<static>|WorkHour whereStatus($value)
 * @method static Builder<static>|WorkHour whereTimestamp($value)
 * @method static Builder<static>|WorkHour whereType($value)
 * @method static Builder<static>|WorkHour whereUpdatedAt($value)
 *
 * @property-read Profile|null $deleter
 *
 * @method static WorkHourFactory factory($count = null, $state = [])
 *
 * @mixin \Eloquent
 */
class WorkHour extends BaseModel
{
    /**
     * Legacy list of punch types (SSoT: WorkHourTypeEnum).
     *
     * @var list<string>
     */
    public const array TYPES = [
        WorkHourTypeEnum::CLOCK_IN->value,
        WorkHourTypeEnum::CLOCK_OUT->value,
        WorkHourTypeEnum::BREAK_START->value,
        WorkHourTypeEnum::BREAK_END->value,
    ];

    /**
     * Legacy list of approval statuses (SSoT: WorkHourStatusEnum).
     *
     * @var list<string>
     */
    public const array STATUSES = [
        WorkHourStatusEnum::PENDING->value,
        WorkHourStatusEnum::APPROVED->value,
        WorkHourStatusEnum::REJECTED->value,
    ];

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'work_hours';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'employee_id',
        'type',
        'timestamp',
        'location_lat',
        'location_lng',
        'location_name',
        'device_info',
        'photo_path',
        'notes',
        'status',
        'approved_by',
        'approved_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'timestamp' => 'datetime',
            'location_lat' => 'decimal:8',
            'location_lng' => 'decimal:8',
            'device_info' => 'array',
            'approved_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'type' => WorkHourTypeEnum::class,
            'status' => WorkHourStatusEnum::class,
        ];
    }

    /**
     * Get the employee that owns the work hour record.
     *
     * @return BelongsTo<User, $this>
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    /**
     * Get the user who approved the time entry.
     *
     * @return BelongsTo<User, $this>
     */
    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Scope a query to only include work hours for a specific employee.
     *
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeForEmployee(Builder $query, string $employeeId): Builder
    {
        return $query->where('employee_id', $employeeId);
    }

    /**
     * Scope a query to only include work hours of a specific type.
     *
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeOfType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }

    /**
     * Scope a query to only include work hours for a specific date.
     *
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeForDate(Builder $query, Carbon $date): Builder
    {
        return $query->whereDate('timestamp', $date);
    }

    /**
     * Scope a query to only include work hours for today.
     *
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeToday(Builder $query): Builder
    {
        return $query->whereDate('timestamp', Carbon::today());
    }

    /**
     * Get the formatted time.
     */
    public function getFormattedTimeAttribute(): string
    {
        return $this->timestamp->format('H:i:s');
    }

    /**
     * Get the formatted date.
     */
    public function getFormattedDateAttribute(): string
    {
        return $this->timestamp->format('d/m/Y');
    }

    /**
     * Get the formatted date and time.
     */
    public function getFormattedDateTimeAttribute(): string
    {
        return $this->timestamp->format('d/m/Y H:i:s');
    }

    /**
     * Check if the work hour is a clock in.
     */
    public function isClockIn(): bool
    {
        return $this->type === WorkHourTypeEnum::CLOCK_IN;
    }

    /**
     * Check if the work hour is a clock out.
     */
    public function isClockOut(): bool
    {
        return $this->type === WorkHourTypeEnum::CLOCK_OUT;
    }

    /**
     * Check if the work hour is a break start.
     */
    public function isBreakStart(): bool
    {
        return $this->type === WorkHourTypeEnum::BREAK_START;
    }

    /**
     * Check if the work hour is a break end.
     */
    public function isBreakEnd(): bool
    {
        return $this->type === WorkHourTypeEnum::BREAK_END;
    }

    /**
     * Get the last work hour entry for an employee on a specific date.
     */
    public static function getLastEntryForEmployee(string $employeeId, ?Carbon $date = null): ?WorkHour
    {
        $date ??= Carbon::today();

        $result = static::query()
            ->forEmployee($employeeId)
            ->forDate($date)
            ->orderBy('timestamp', 'desc')
            ->first();

        return $result instanceof WorkHour ? $result : null;
    }

    /**
     * Get the next expected action for an employee based on their last entry.
     */
    public static function getNextAction(string $employeeId, ?Carbon $date = null): string
    {
        $lastEntry = static::getLastEntryForEmployee($employeeId, $date);

        if (! $lastEntry) {
            return WorkHourTypeEnum::CLOCK_IN->value;
        }

        return match ($lastEntry->type) {
            WorkHourTypeEnum::CLOCK_IN => WorkHourTypeEnum::BREAK_START->value,
            WorkHourTypeEnum::BREAK_START => WorkHourTypeEnum::BREAK_END->value,
            WorkHourTypeEnum::BREAK_END => WorkHourTypeEnum::CLOCK_OUT->value,
            WorkHourTypeEnum::CLOCK_OUT => WorkHourTypeEnum::CLOCK_IN->value,
        };
    }

    /**
     * Validate if a new entry is allowed based on the last entry.
     */
    public static function isValidNextEntry(string $employeeId, string $type, ?Carbon $date = null): bool
    {
        $expectedAction = static::getNextAction($employeeId, $date);

        return $expectedAction === $type;
    }

    /**
     * Get all work hours for an employee on a specific date.
     *
     * @return EloquentCollection<int, WorkHour>
     */
    public static function getTodayEntries(
        string $employeeId,
        ?Carbon $date = null,
    ): EloquentCollection {
        $date ??= Carbon::today();

        /** @var EloquentCollection<int, WorkHour> $entries */
        $entries = static::query()
            ->forEmployee($employeeId)
            ->forDate($date)
            ->orderBy('timestamp', 'asc')
            ->get();

        return $entries;
    }

    /**
     * Calculate total worked hours for an employee on a specific date.
     *
     * @return float Hours worked
     */
    public static function calculateWorkedHours(string $employeeId, ?Carbon $date = null): float
    {
        $entries = static::getTodayEntries($employeeId, $date);

        if ($entries->isEmpty()) {
            return 0.0;
        }

        $totalMinutes = 0;
        $clockInTime = null;

        /** @var WorkHour $entry */
        foreach ($entries as $entry) {
            if (! ($entry instanceof WorkHour)) {
                continue;
            }
            switch ($entry->type) {
                case WorkHourTypeEnum::CLOCK_IN:
                    $clockInTime = $entry->timestamp;
                    break;

                case WorkHourTypeEnum::BREAK_START:
                    if ($clockInTime) {
                        $totalMinutes += $clockInTime->diffInMinutes($entry->timestamp);
                    }
                    $clockInTime = null;
                    break;

                case WorkHourTypeEnum::BREAK_END:
                    $clockInTime = $entry->timestamp; // Resume work
                    break;

                case WorkHourTypeEnum::CLOCK_OUT:
                    if ($clockInTime) {
                        $totalMinutes += $clockInTime->diffInMinutes($entry->timestamp);
                        $clockInTime = null;
                    }
                    break;
            }
        }

        // Giornata ancora aperta: conta anche il lavoro in corso, fino ad adesso.
        if ($clockInTime !== null && $clockInTime->isToday()) {
            $totalMinutes += $clockInTime->diffInMinutes(now());
        }

        return round($totalMinutes / 60, 2);
    }

    /**
     * Get the current status for an employee.
     */
    public static function getCurrentStatus(string $employeeId, ?Carbon $date = null): string
    {
        $lastEntry = static::getLastEntryForEmployee($employeeId, $date);

        if (! $lastEntry) {
            return 'not_clocked_in';
        }

        return match ($lastEntry->type) {
            WorkHourTypeEnum::CLOCK_IN => 'clocked_in',
            WorkHourTypeEnum::BREAK_START => 'on_break',
            WorkHourTypeEnum::BREAK_END => 'clocked_in',
            WorkHourTypeEnum::CLOCK_OUT => 'clocked_out',
        };
    }
}
