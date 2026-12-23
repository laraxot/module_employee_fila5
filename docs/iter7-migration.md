# Migrazione iTER7 -> Employee

Fonte: `dade1987/gestionale_commesse` (iTER7), permesso dell'autore
riferito da Marco il 2026-12-23. Adattato ai confini Laraxot, non
copiata la struttura piatta.

## Fusioni

- `Modules/HR` -> **Employee** (unica anagrafica persona; mai HR
  top-level): `EmployeeDocument`, `EmployeeTraining`,
  `EmployeeMedicalVisit` con file in **Media** (`media_id`), come in
  sorgente dove il media era gia' polimorfico.
- `Modules/Interventions/TimePunch` -> **Employee**: timbratura della
  persona, commessa referenziata per `work_order_id` (WorkOrder
  assorbe Intervention; niente doppie timbrature).
- `TimeApproval`: in sorgente solo nel glossario, nessun modello.
  Implementata come convalida sulla timbratura chiusa
  (`approved_by_user_id`, `approved_at`, `ApproveTimePunchAction`).
- Ferie/assenze: gia' presenti nel modulo (`AbsenceRequest` con
  azioni approve/reject), non duplicate. Presenze giornaliere iTER7
  (`Attendance`) coperte da `TimeEntry`/`WorkHour` esistenti.
- Squadre (`Team` + pivot) e costo orario
  (`employees.hourly_cost_cents`): assenti in sorgente, richiesti dal
  giro Fabrino (assegnazione squadra, margine commessa).

## Residui

- Schermate Filament per documenti/formazione/visite/timbrature e
  relation manager su Employee: da fare al bootstrap Fabrino.
- Relazioni inverse su `Employee` esistente (documents/trainings/
  medicalVisits/timePunches/teams) da aggiungere senza rompere il
  modello attuale: non toccato in questa passata.
- Verifica su app viva (migrazione + test Pest nel modulo) al
  bootstrap: qui solo `php -l`.
