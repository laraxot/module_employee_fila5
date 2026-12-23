<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fusione HR -> Employee da iTER7 (dade1987/gestionale_commesse,
 * permesso dell'autore): documenti, formazione, visite mediche,
 * timbrature con convalida, squadre, costo orario.
 * Idempotente: crea solo cio' che manca, non tocca le tabelle
 * esistenti del modulo (employees, absence_requests, time_entries).
 * I file stanno in Media: media_id senza FK cross-modulo.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('employees') && ! Schema::hasColumn('employees', 'hourly_cost_cents')) {
            Schema::table('employees', static function (Blueprint $table): void {
                $table->unsignedInteger('hourly_cost_cents')->nullable();
            });
        }

        if (! Schema::hasTable('employee_documents')) {
            Schema::create('employee_documents', static function (Blueprint $table): void {
                $table->id();
                $table->foreignId('employee_id')->index();
                $table->unsignedBigInteger('media_id')->index();
                $table->string('title')->nullable();
                $table->string('kind')->nullable();
                $table->timestamps();
                $table->unique(['employee_id', 'media_id']);
            });
        }

        if (! Schema::hasTable('employee_trainings')) {
            Schema::create('employee_trainings', static function (Blueprint $table): void {
                $table->id();
                $table->foreignId('employee_id')->index();
                $table->unsignedBigInteger('media_id')->nullable()->index();
                $table->string('name');
                $table->date('completed_at')->nullable();
                $table->date('expires_at')->nullable()->index();
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('employee_medical_visits')) {
            Schema::create('employee_medical_visits', static function (Blueprint $table): void {
                $table->id();
                $table->foreignId('employee_id')->index();
                $table->unsignedBigInteger('media_id')->nullable()->index();
                $table->date('visited_at');
                $table->date('expires_at')->nullable()->index();
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('time_punches')) {
            Schema::create('time_punches', static function (Blueprint $table): void {
                $table->id();
                $table->foreignId('employee_id')->index();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->unsignedBigInteger('work_order_id')->nullable()->index();
                $table->dateTime('started_at');
                $table->dateTime('ended_at')->nullable();
                $table->unsignedBigInteger('approved_by_user_id')->nullable();
                $table->dateTime('approved_at')->nullable();
                $table->text('notes')->nullable();
                $table->timestamps();
                $table->index(['employee_id', 'ended_at']);
            });
        }

        if (! Schema::hasTable('teams')) {
            Schema::create('teams', static function (Blueprint $table): void {
                $table->id();
                $table->string('name');
                $table->unsignedBigInteger('leader_employee_id')->nullable()->index();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('employee_team')) {
            Schema::create('employee_team', static function (Blueprint $table): void {
                $table->id();
                $table->foreignId('team_id')->index();
                $table->foreignId('employee_id')->index();
                $table->timestamps();
                $table->unique(['team_id', 'employee_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_team');
        Schema::dropIfExists('teams');
        Schema::dropIfExists('time_punches');
        Schema::dropIfExists('employee_medical_visits');
        Schema::dropIfExists('employee_trainings');
        Schema::dropIfExists('employee_documents');
        if (Schema::hasTable('employees') && Schema::hasColumn('employees', 'hourly_cost_cents')) {
            Schema::table('employees', static function (Blueprint $table): void {
                $table->dropColumn('hourly_cost_cents');
            });
        }
    }
};
