# decisions-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/adr/0001-employee-owns-hr-domain.md`

---
title: "ADR — Employee possiede il dominio HR"
type: decision
status: accepted
module: Employee
created: 2026-11-27
updated: 2026-11-27
---

# Employee possiede il dominio HR

## Contesto

Employee gestisce dipendenti, assenze e presenze, mentre identità e autenticazione appartengono a User.

## Driver della decisione

- separare il dominio HR dall'identità;
- mantenere compatibilità tra connessioni e moduli;
- conservare regole verificabili nei modelli e nelle Action.

## Alternative scartate

- duplicare utenti nel modulo Employee: crea due fonti di verità;
- spostare logica HR in User: viola il confine del dominio.

## Decisione

Employee resta owner di dati e workflow HR e riferisce l'identità User tramite il contratto esistente, senza replicare credenziali.

## Conseguenze

Il modulo mantiene responsabilità chiare; i riferimenti tra database richiedono ID stringa e controlli applicativi.

## Conferma

Verificare modelli, migrazioni e test del modulo con `phpstan analyse Modules/Employee` e Pest scoped.


---

## Fonte: `docs/adr/0002-employee-parental-child-of-user.md`

---
title: "ADR — Il dipendente è un figlio Parental di User sulla tabella users"
type: decision
status: accepted
created: 2026-11-24
updated: 2026-11-24
related:
  - ../../app/Models/Employee.php
  - ../../app/Models/User.php
---

# ADR: il dipendente è un figlio Parental di User sulla tabella `users`

## Contesto

- Un dipendente è prima di tutto una persona che entra nel pannello: password, ruoli, team, consensi, media e log degli
  accessi vengono dal modulo User (`Modules/Employee/app/Models/User.php` estende `Modules\User\Models\BaseUser`).
- I dati di lavoro (`employee_code`, `personal_data`, `contact_data`, `work_data`, `department_id`, `manager_id`,
  `position_id`, `salary_data`) sono propri del dipendente.
- Domanda: tabella `employees` collegata a `users`, o stessa riga con un tipo?

## Driver della decisione

- Unicità del dato: una sola riga per persona, niente duplicati da tenere allineati.
- Riuso del modulo User: password, ruoli, team, consensi e media valgono sullo stesso record, senza codice extra.
- Coerenza col modello Parental già in uso nel progetto (`HasParent`/`HasChildren`).
- L'utente autenticato deve poter essere già un `Employee`, perché policy e relazioni non vadano ricaricate.

## Decisione

`Modules/Employee/app/Models/Employee.php`: `class Employee extends User`, `use HasParent;`, `protected $table = 'users'`.
Single-table inheritance di `tightenco/parental`: il discriminante è la colonna `type` di `users`, e `Employee::query()`
restituisce solo le righe del suo tipo.

## Alternative scartate

- Tabella `employees` 1:1 con `users`: due righe per persona da tenere allineate, join per ogni elenco, e l'utente
  autenticato non sarebbe un `Employee` (le policy dovrebbero ricaricarlo).
- Campi del dipendente direttamente su `BaseUser`: il modulo User, condiviso, conoscerebbe il dominio HR.

## Conseguenze

- Pro: `Auth::user()` può già essere un `Employee`; relazioni di User (ruoli, team, consensi) valgono senza codice.
- Contro: le colonne del dipendente stanno su `users`, quindi sulla connessione `user`, mentre le tabelle del modulo
  (`absence_requests`, `time_records`, ...) stanno sulla connessione `employee`: niente FK tra le due (vedi
  [0003-user-id-string-columns-without-cross-db-fk](decisions-01.md)).
- Le relazioni `workHours`/`leaves` del dipendente puntano a tabelle di un'altra connessione: niente `whereHas` tra
  database diversi.

## Verifica

- `Modules/Employee/tests/Unit/Docs/EmployeeDecisionsTest.php`, test `it keeps Employee a Parental child of User on the users table`
  (source-level, verde; group `employee-parental-child-of-user`).
- `Modules/Employee/tests/Unit/Models/EmployeeTest.php` (`employee uses users table via parental sti`) prova lo stesso a
  runtime ma richiede un database di test con `users` migrata.


---

## Fonte: `docs/adr/0003-user-id-string-columns-without-cross-db-fk.md`

---
title: "ADR — Gli id utente nelle tabelle del modulo sono stringhe da 36, senza FK verso users"
type: decision
status: accepted
created: 2026-11-24
updated: 2026-11-24
related:
  - ../../database/migrations/2026_07_24_000001_create_absence_requests_table.php
  - ../../database/migrations/2026_07_24_000004_create_time_records_table.php
---

# ADR: gli id utente nelle tabelle del modulo sono stringhe da 36, senza FK verso `users`

## Contesto

- `BaseUser` usa `HasUuids`: l'id utente è un UUID di 36 caratteri.
- Una colonna intera lo tronca in silenzio (MySQL in modalità non strict, o un cast `(int)`): la richiesta di assenza
  finisce legata all'utente sbagliato o a nessuno (commento nelle migrazioni).
- `users` sta sulla connessione `user`; le tabelle del modulo sulla connessione `employee`
  (`Modules/Employee/app/Models/BaseModel.php`). Con database distinti MySQL non ammette FK tra i due.
- Domanda: che tipo e che vincoli per `user_id`, `decided_by_user_id` e simili?

## Driver della decisione

- Integrità dell'id: l'UUID va conservato intero, mai troncato da un cast o da una colonna intera.
- Portabilità multi-database: `users` può stare su un'altra connessione, dove MySQL non ammette FK.
- Uniformità tra driver: la stringa da 36 funziona uguale su SQLite e MySQL.

## Decisione

- `$table->string('<colonna>', 36)` per `absence_requests.user_id`, `absence_requests.decided_by_user_id`,
  `time_records.user_id`.
- Nessuna FK verso `users`: l'integrità è applicativa (relazioni Eloquent), come dichiarato nei commenti delle migrazioni.

## Alternative scartate

- `foreignUuid(...)->constrained()`: fallisce quando `users` è su un altro database.
- `unsignedBigInteger`: tronca l'UUID.
- `uuid()`: corretto sui database che lo supportano, ma SQLite e MySQL lo trattano diversamente; la stringa da 36 è uguale ovunque.

## Conseguenze

- Pro: funziona con un database solo o con utenti separati.
- Contro: cancellare un utente non cancella né annulla le righe del modulo.
- Debito: `create_work_hours_table` usa ancora `uuid('employee_id')` con `foreign()` verso `users`, e
  `AbsenceRequestsTable` passa `(int) Auth::id()` ad Approve/Reject: con id UUID `decided_by_user_id` riceve un valore
  troncato. Da correggere (decisione per chi mantiene il modulo).

## Verifica

`Modules/Employee/tests/Unit/Docs/EmployeeDecisionsTest.php`, test `it stores user ids as 36-char strings without a cross-database foreign key`
(source-level, verde). `Modules/Employee/tests/Feature/UserIdColumnsAcceptUuidTest.php` controlla lo schema reale ma
richiede le tabelle migrate nel database di test.


---

## Fonte: `docs/adr/0004-domain-enums-over-model-constants.md`

---
title: "ADR — Stati e tipi del dominio HR sono enum, non costanti dei modelli"
type: decision
status: accepted
created: 2026-11-24
updated: 2026-11-24
related:
  - ../bmad/domain-enums-over-model-constants.md
  - ../../app/Enums/AbsenceRequestStatusEnum.php
---

# ADR: stati e tipi del dominio HR sono enum, non costanti dei modelli

## Contesto

- Stati e tipi di richieste di assenza, timbrature e ore lavorate erano costanti stringa sparse nei modelli; form,
  factory, query e policy le ripetevano a mano.
- La decisione esiste in forma breve in `docs/bmad/domain-enums-over-model-constants.md`.
- Domanda: dove sta il vocabolario finito del dominio?

## Driver della decisione

- Un solo elenco tipizzato: stati e tipi del dominio in un punto solo, con etichette tradotte.
- Tipo sicuro ai confini: form, factory, query e policy non ripetono stringhe a mano né scrivono valori fuori lista.
- Separazione netta: il vocabolario di dominio non si mescola alle costanti tecniche dei modelli.

## Decisione

- Backed enum in `app/Enums/`: `AbsenceRequestStatusEnum`, `AbsenceRequestTypeEnum`, `TimeEntryStatusEnum`,
  `WorkHourStatusEnum`, `WorkHourTypeEnum`.
- Il database conserva le stesse stringhe; ai confini (query, factory, form, persistenza) si usa `->value`
  (es. `ApproveAbsenceRequestAction`).
- Costanti tecniche (percorsi, chiavi di cache, limiti numerici) restano costanti.

## Alternative scartate

- Costanti `STATUS_*` nei modelli: nessun tipo, nessuna etichetta tradotta, facile scrivere un valore fuori elenco.
- Colonne `enum` del database come unica fonte: cambiano solo con una migrazione e il codice non le vede.

## Conseguenze

- Pro: un solo elenco, tipizzato, con etichette.
- Debito: `WorkHour::TYPES` e `WorkHour::STATUSES` restano come liste legacy derivate dagli enum; la migrazione
  `create_work_hours_table` usa ancora colonne `enum` con i valori scritti a mano.

## Verifica

`Modules/Employee/tests/Unit/Docs/EmployeeDecisionsTest.php`, test `it keeps domain vocabularies in enums, not in model constants`:
fallisce se un modello di `app/Models` dichiara una costante `STATUS_*` o `TYPE_*`.


---

## Fonte: `docs/adr/README.md`

---
title: "ADR — modulo Employee"
type: index
tags: [adr, decisioni, employee, hr]
created: 2026-11-24
updated: 2026-11-27
---

# ADR del modulo Employee

Il **perché** della forma dei dati HR: il dipendente è un utente (stessa riga di `users`), gli id utente nelle tabelle
del modulo sono stringhe senza FK perché `users` può stare su un altro database, stati e tipi sono enum.

Leggili prima di aggiungere una tabella che punta a un utente, un modello "figlio" di User o un nuovo stato.
Formato e regole: `Modules/Xot/docs/rules/action-behavioral-contract.md`.

Un file per decisione, nome `NNNN-argomento-in-kebab-case.md` senza date (la data sta nella frontmatter);
eccezioni: `README.md`, `index.md`, `0000-template.md`. Ogni ADR ha le sezioni `Contesto`, `Driver della decisione`,
`Alternative scartate`, `Decisione`, `Conseguenze`, `Conferma` (o `Verifica`).

## Decisioni

- [0001](decisions-01.md) — Employee possiede il dominio HR (accepted).
- [0002](decisions-01.md) — `Employee extends User`, `HasParent`, tabella `users` (accepted).
- [0003](decisions-01.md) — UUID non troncato, nessun vincolo tra connessioni (accepted).
- [0004](decisions-01.md) — stati e tipi in `app/Enums`, `->value` ai confini (accepted).

Elenco con stato e conferma: [index.md](decisions-01.md).

## Harness minimo: ownership, evidenza e recupero (2026-11-27)

Questo indice appartiene a **module_employee_fila5**: ogni decisione su codice, dominio o tema va nell'ADR del package owner; il root registra soltanto i vincoli di composizione. Un ADR richiede una scelta reale con alternative e conseguenze, più una **Conferma** ripetibile (oppure la dichiarazione esplicita che manca). Non creare ADR fittizi per riempire un indice.

- [Confine LaravelDay/harness Xot](https://github.com/laraxot/module_xot_fila5/blob/dev/docs/adr/0042-laravel-day-harness-adoption-boundary.md); [ownership root](https://github.com/laraxot/base_ptvx_fila5/blob/dev/docs/adr/0001-harness-minimo-e-ownership.md).
- **BMAD**: la story owner-local conserva `scope`, `must_not_change`, `evidence`, `approval_required` nei cambi rischiosi.
- **ECC**: nessun marker di merge; distinguere la prova eseguita dal semplice riferimento a un test; se la conferma non è disponibile segnare `non eseguita`.
- **Second Brain**: QMD/Graphify e `.harness/memory/{facts,lessons}.md` sono puntatori a evidenza datata, non copie degli ADR. [Runbook](https://github.com/laraxot/base_ptvx_fila5/blob/dev/docs/harness/README.md) · [Rollout #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).


---

## Fonte: `docs/adr/index.md`

---
title: "Indice degli ADR — Employee"
type: index
module: Employee
status: active
updated: 2026-11-27
---

# Indice degli ADR — Employee

| ADR | Stato | Perché | Conferma |
|---|---|---|---|
| [0001-employee-owns-hr-domain](decisions-01.md) | accepted | Employee è l'owner di dipendenti, assenze e presenze; l'identità resta di User. | `phpstan analyse Modules/Employee` e Pest scoped |
| [0002-employee-parental-child-of-user](decisions-01.md) | accepted | Il dipendente è un figlio Parental di User sulla tabella `users`: una sola riga per persona, `Auth::user()` può essere un `Employee`. | Sì: `EmployeeDecisionsTest.php`, group `employee-parental-child-of-user` |
| [0003-user-id-string-columns-without-cross-db-fk](decisions-01.md) | accepted | Gli id utente nelle tabelle del modulo sono stringhe da 36, senza FK verso `users` (connesioni diverse). | Sì: `EmployeeDecisionsTest.php`, group `employee-user-id-string-columns` |
| [0004-domain-enums-over-model-constants](decisions-01.md) | accepted | Stati e tipi del dominio HR sono backed enum in `app/Enums`, non costanti dei modelli. | Sì: `EmployeeDecisionsTest.php`, group `employee-domain-enums` |

Formato e regole: [README](decisions-01.md).
