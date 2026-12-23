<?php

declare(strict_types=1);

namespace Modules\Employee\Actions\Personnel;

use Modules\Employee\Models\EmployeeDocument;
use Modules\Employee\Models\EmployeeMedicalVisit;
use Modules\Employee\Models\EmployeeTraining;

/**
 * Aggiunge documento, formazione o visita medica al dipendente
 * (file in Media, referenziato per media_id).
 *
 * Migrato da dade1987/gestionale_commesse (iTER7, HR
 * AddEmployeeDocument/Training/MedicalVisitAction) con permesso
 * dell'autore, adattato ai confini Laraxot (HR -> Employee).
 */
final class AddEmployeeRecordAction
{
    public function document(int $employeeId, int $mediaId, ?string $title = null, ?string $kind = null): EmployeeDocument
    {
        /** @var EmployeeDocument $record */
        $record = EmployeeDocument::query()->firstOrCreate(
            ['employee_id' => $employeeId, 'media_id' => $mediaId],
            ['title' => $title, 'kind' => $kind],
        );

        return $record;
    }

    public function training(int $employeeId, string $name, ?string $completedAt = null, ?string $expiresAt = null, ?int $mediaId = null): EmployeeTraining
    {
        /** @var EmployeeTraining $record */
        $record = EmployeeTraining::query()->create([
            'employee_id' => $employeeId,
            'name' => $name,
            'completed_at' => $completedAt,
            'expires_at' => $expiresAt,
            'media_id' => $mediaId,
        ]);

        return $record;
    }

    public function medicalVisit(int $employeeId, string $visitedAt, ?string $expiresAt = null, ?int $mediaId = null): EmployeeMedicalVisit
    {
        /** @var EmployeeMedicalVisit $record */
        $record = EmployeeMedicalVisit::query()->create([
            'employee_id' => $employeeId,
            'visited_at' => $visitedAt,
            'expires_at' => $expiresAt,
            'media_id' => $mediaId,
        ]);

        return $record;
    }
}
