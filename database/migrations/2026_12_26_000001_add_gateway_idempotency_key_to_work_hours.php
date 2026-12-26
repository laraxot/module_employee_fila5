<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Chiave idempotente gateway Fabrino sulle ore offline (WorkHour).
 * Additiva e guardata: tocca solo tabelle esistenti e colonne
 * assenti, cosi' resta sicura se il modulo ha gia' la sua chiave.
 */
return new class extends Migration
{
    /** @var list<string> */
    private array $tables = ['work_hours'];

    /** @var array<string, string> colonna => tipo */
    private array $columns = ['gateway_idempotency_key' => 'unique_string'];

    public function up(): void
    {
        foreach ($this->tables as $table) {
            if (! Schema::hasTable($table)) {
                continue;
            }
            foreach ($this->columns as $column => $type) {
                if (Schema::hasColumn($table, $column)) {
                    continue;
                }
                Schema::table($table, function (Blueprint $blueprint) use ($column, $type): void {
                    match ($type) {
                        'boolean' => $blueprint->boolean($column)->default(false),
                        'timestamp' => $blueprint->timestamp($column)->nullable(),
                        'unique_string' => $blueprint->string($column, 191)->nullable()->unique(),
                        default => $blueprint->string($column, 64)->nullable(),
                    };
                });
            }
        }
    }

    public function down(): void
    {
        foreach ($this->tables as $table) {
            if (! Schema::hasTable($table)) {
                continue;
            }
            foreach (array_keys($this->columns) as $column) {
                if (Schema::hasColumn($table, $column)) {
                    Schema::table($table, function (Blueprint $blueprint) use ($column): void {
                        $blueprint->dropColumn($column);
                    });
                }
            }
        }
    }
};
