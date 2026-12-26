# Adapter gateway Fabrino — Employee

Operazioni proprietarie: assignments, record_hours. Contratto payload/risposta nella
base Fabrino, `docs/wiki/gateway-dominio.md` (14 operazioni, env
`FABRINO_GATEWAY_*_ACTION`, spente di default).

Modelli reali: Employee, WorkHour da README staging verificato nel codice; ricensire GitHub a quota libera; assegnazione per commessa resta in WorkOrder. Le colonne non sono inventate: l'adapter
legge solo colonne esistenti (candidati in `MapsGatewaySchema`),
tenant assente o campo obbligatorio assente = vuoto/false
(fail-closed, il front mostra "da collegare"). Extra e scheda
operaio senza prezzi; payload con campi economici negato.

Accensione: migration additiva del pacchetto se presente, Pest del
modulo, prova due ditte/due operai sui submodule montati, poi una
env alla volta. Ridurre i candidati colonna alla colonna vera e
aggiornare questa pagina con la prova.

## Census colonne reali (dev d192f633, 2026-12-26)

Modelli: AbsenceRequest, Department, Employee, EmployeeDocument,
EmployeeMedicalVisit, EmployeeTraining, Position, Team, TimeEntry,
TimePunch, TimeRecord, WorkHour (+Admin/User/BaseModel).
`Employee` usa tabella `users` (fillable user_id, employee_code,
personal/contact/work_data, status, department_id, manager_id,
position_id). `WorkHour` (tabella work_hours) e' una timbratura:
employee_id, type, timestamp, location_*, notes, status,
approved_by/at — nessuna colonna minuti/ore/data/commessa.
Quindi `record_hours` resta fail-closed finche' non si decide la
superficie vera (TimeEntry: clock_in/out, total_hours) o una
colonna durata: non accendere l'env prima di quella decisione.
