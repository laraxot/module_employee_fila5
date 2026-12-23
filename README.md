# Employee — le persone della ditta: squadre, ore, ferie

Modulo Laraxot per Laravel 13 e Filament 5.

## Scopo: perché esiste

Una ditta è le sue persone: chi c'è in squadra, chi è in ferie, quante
ore ha lavorato su una commessa. Employee è l'unico mattoncino del
personale: anagrafica dipendenti, struttura in reparti e ruoli,
timbrature e assenze stanno qui, in un solo posto. Non esiste un
modulo HR separato con una seconda anagrafica dipendenti: HR deve
diventare Employee.

## Cosa fa

Verificato nel codice (`app/Models`, `app/Actions`):

- Modelli `Employee`, `Department`, `Position`: dipendenti, reparti
  e posizioni/ruoli.
- Ore e timbrature: `TimeEntry`, `TimeRecord`, `WorkHour`, con
  `BuildWorkHoursForRangeAction`, `BuildWeeklyTimeTableAction`,
  `BuildTimelineVisualizationAction`, `ExportTimeDataAction` e
  action in `app/Actions/TimeTracking`.
- Assenze: `AbsenceRequest` con `CreateAbsenceRequestAction`,
  `ApproveAbsenceRequestAction`, `RejectAbsenceRequestAction`.
- `GetCurrentEmployeeDataAction`: dati del dipendente corrente.
- Pannello Filament (`app/Filament` con Resources, Pages, Widgets).

## Confini: cosa non fa

- Non è l'account di accesso: login e permessi stanno in **User**;
  Employee è la persona in ditta, collegata all'utente.
- Non gestisce la commessa: assegnazioni e avanzamento stanno in
  **WorkOrder**; Employee fornisce persone e ore.
- Non fa paghe e contributi: export ore per il consulente del lavoro,
  niente cedolini.
- Da verificare: documenti dipendente, formazione e visite mediche
  (oggi in HR) sono da fondere qui; nel codice attuale non ci sono
  ancora quei modelli.

## Installazione come submodule Laraxot

```bash
git submodule add git@github.com:laraxot/module_employee_fila5.git laravel/Modules/Employee
```

Poi va attivato in `laravel/modules_statuses.json`
(`"Employee": true`) e si eseguono le migrazioni del modulo.
Namespace: `Modules\Employee\`.

## Stack

Laravel 13, Filament 5, PHP 8.3+, pattern Laraxot/XotBase.

## Documentazione

- [docs/](docs/) nella repo: indice, filosofia, architettura, ADR,
  contratti e specifiche del modulo.
