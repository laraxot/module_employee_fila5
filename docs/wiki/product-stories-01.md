# product-stories-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/bmad/README.md`

---
title: "README"
type: note
tags: [documentation]
created: 2026-10-06
updated: 2026-10-06
qmd: "README"
issues: []
discussions: []
---

# Employee bmad docs

This folder contains BMAD method documentation for the Employee module.

---

## Fonte: `docs/stories/0001-phpstan-paramtype-coverage.story.md`

---
title: "EMP-7.1: PHPStan — dichiarare i param type mancanti (gate typeCoverage 99 % full-tree)"
type: story
module: Employee
epic: "7 - PHPStan contracts"
story_id: "EMP-7.1"
slug: phpstan-paramtype-coverage
status: done-pending-commit
points: 2
created: 2026-09-03
updated: 2026-10-28
repository: git@github.com:laraxot/module_employee_fila5.git
related:
  - "../../../Xot/docs/stories/17.17.phpstan-modules-typecoverage-zero.story.md"
  - "../../../../../bashscripts/ai/wiki/memories/typecoverage-global-threshold-full-tree-only.md"
---

# EMP-7.1 — Param type mancanti nel modulo Employee

## GitHub (tracciamento)

| Artefatto | URL |
|---|---|
| Issue (base) | https://github.com/laraxot/base_techplanner_fila5/issues/55 |
| Issue (module_employee_fila5) | https://github.com/laraxot/module_employee_fila5/issues/4 |

## User story

Come **maintainer del modulo Employee**,
voglio **ogni parametro di metodo e closure tipizzato nativamente**,
così che **il gate full-tree `phpstan analyse Modules` torni verde senza toccare i `.neon`**.

## Contesto

Story coordinatrice: `Modules/Xot/docs/stories/17.17.phpstan-modules-typecoverage-zero.story.md`.

`typeCoverage.paramTypeCoverage` è una **soglia di progetto**, non di modulo:
`tomasvotruba/type-coverage` calcola la percentuale sull'albero passato al comando.
`phpstan analyse Modules/Employee` può dire zero errori mentre l'albero intero è sotto il 99 %.
Il gate di modulo va quindi sempre accoppiato al re-run full-tree.

Errori posseduti da questo modulo nel run full-tree del 2026-09-03 (10):

```
Modules/Employee/app/Actions/BuildTimelineVisualizationAction.php:111	typeCoverage.paramTypeCoverage
Modules/Employee/app/Actions/BuildWeeklyTimeTableAction.php:54	typeCoverage.paramTypeCoverage
Modules/Employee/app/Actions/BuildWeeklyTimeTableAction.php:106	typeCoverage.paramTypeCoverage
Modules/Employee/app/Filament/Widgets/AttendanceOverviewWidget.php:50	typeCoverage.paramTypeCoverage
Modules/Employee/app/Filament/Widgets/LeaveBalanceWidget.php:128	typeCoverage.paramTypeCoverage
Modules/Employee/app/Filament/Widgets/WorkHoursSummaryWidget.php:49	typeCoverage.paramTypeCoverage
Modules/Employee/app/Models/TimeRecord.php:128	typeCoverage.paramTypeCoverage
Modules/Employee/app/Models/TimeRecord.php:139	typeCoverage.paramTypeCoverage
Modules/Employee/app/Models/TimeRecord.php:150	typeCoverage.paramTypeCoverage
Modules/Employee/app/Models/TimeRecord.php:161	typeCoverage.paramTypeCoverage
```

## Vincoli

- Nessuna modifica a `phpstan.neon` o a qualunque altro `.neon`.
- Nessun `@phpstan-ignore`. Nessun `mixed` di comodo: usarlo solo dove la firma del parent
  lo impone.
- Parametri che sovrascrivono firme parent non tipizzate o implementano interfacce di terze
  parti restano non tipizzati per LSP — verificare leggendo la firma del parent prima di
  dichiararli non fixabili.
- Lock `bashscripts/lock/lock.sh` su ogni file prima dell'edit, `unlock.sh` a fine task.

## Acceptance Criteria

- [x] AC1 — Ogni riga della lista sopra non compare più nel run full-tree.
- [x] AC2 — `./vendor/bin/phpstan analyse Modules/Employee --memory-limit=-1` exit code 0.
- [ ] AC3 — `./vendor/bin/pest Modules/Employee` non introduce fallimenti nuovi rispetto al baseline
      pre-modifica (un tipo sbagliato su una closure Filament o Eloquent esplode solo a runtime).
- [x] AC4 — `git diff --name-only` non contiene file `.neon`.
- [ ] AC5 — Modulo committato e pushato su tutti i remote di `laravel/Modules/Employee/.git`.

## Tasks / Subtasks

- [x] T1 (AC1) — Tipizzare i parametri della lista, uno per file, leggendo il contesto d'uso
      reale (non indovinando dal nome).
- [x] T2 (AC2) — PHPStan ok; Pest NON eseguito (`.env.testing` punta a MySQL) — Gate di modulo: PHPStan + Pest sul modulo intero.
- [x] T3 (AC1) — Re-run full-tree e verifica che le righe siano sparite.
- [ ] T4 (AC5) — Commit e push su tutti i remote.

## Analysis (scopo del codice, non solo l'errore)

Causa radice unica: closure e scope Eloquent con parametro senza tipo nativo, anche se il tipo era gia' noto dal
contesto (collection tipizzata, `@param Builder<static>` nel docblock, valore di ritorno di `calculateWorkedHours(): float`).

| File | Parametro | Tipo scelto | Perche' |
|---|---|---|---|
| `BuildTimelineVisualizationAction`, `BuildWeeklyTimeTableAction` | `fn ($entry)` su `Collection<int, WorkHour>` | `WorkHour` | la collection e' gia' annotata; `timestamp` e' cast `Carbon` |
| `BuildWeeklyTimeTableAction` | `fn ($day)` su `$days` | `array` | ogni giorno e' l'array costruito poche righe sopra |
| `LeaveBalanceWidget` | `fn ($requests)` dopo `groupBy('type')` | `Illuminate\Support\Collection` | `groupBy` restituisce una collection di gruppi |
| `WorkHoursSummaryWidget` | `fn ($hours)` su `$dailyHours` | `float` | valori = `WorkHour::calculateWorkedHours(): float` |
| `TimeRecord` (4 scope) | `$query` | `Builder` | allineato al docblock `Builder<static>` gia' presente |
| `AttendanceOverviewWidget` | `afterStateUpdated(function ($state))` | `mixed` | lo state di un campo Filament e' `mixed` per contratto; la closure lo restringe con `is_string`/`null` |

`mixed` solo nell'ultimo caso (vincolo "nessun mixed di comodo" rispettato: non c'e' tipo piu' preciso).

## Result

- Errori `typeCoverage.paramTypeCoverage` nel modulo Employee: **10 -> 0** (run full-tree `phpstan analyse Modules`
  del 2026-10-28, nessuna riga residua su `Modules/Employee/`).
- 6 file toccati, nessun `.neon`, nessun `@phpstan-ignore`.
- Numeri di riga della lista sopra sono quelli del run del 2026-09-03; al 2026-10-28 erano 53/105/52 (spostati di 1-2).
- Non eseguito: Pest (AC3) e commit/push (AC5).

## Owned File/Module Scope

Solo i file elencati sopra, tutti dentro `laravel/Modules/Employee/`.

## Testing

- `./vendor/bin/phpstan analyse Modules/Employee --memory-limit=-1`
- `./vendor/bin/pest Modules/Employee`
- Gate finale (posseduto dalla story coordinatrice): `./vendor/bin/phpstan analyse Modules`


---

## Fonte: `docs/stories/0002-docs-index-audit.story.md`

---
title: "Employee docs — audit indice documentazione"
type: story
module: Employee
story_id: docs-index-audit
slug: docs-index-audit
status: done
created: 2026-09-03
---

# Employee docs — audit indice documentazione

Come maintainer del modulo Employee, voglio un `docs/index.md` che collega tutti i 293 file `.md` per argomento, così da orientarmi senza doverli aprire uno a uno.

Fatto: creato `docs/index.md` con sezioni per argomento (panoramica, architettura, business logic, feature, sviluppo per dominio, implementazione, manutenzione/PHPStan, modelli, pagine, widget, testing, analisi, refactoring, story, wiki interno) e sezione "Storico / da consolidare" per i 66 gruppi di duplicati esatti individuati via `md5sum` (incluso l'intero albero `things-to-develop/`, i doppioni root↔sottocartella, le varianti case-only in `models/` e `wiki/*/INDEX.md`) e per i cluster a contenuto divergente (`business_logic/` vs `business_logic_new/`, `xotbase_extension_rules.md` root vs `architecture/`).

Nessun file `.md` esistente è stato spostato, rinominato o cancellato. `INDEX.md` (preesistente, maiuscolo) resta invariato e citato come riferimento rapido.

Verifica: ogni link in `index.md` risolto contro il filesystem (`comm`/loop bash), un solo "missing" atteso essendo il link a questa stessa story creata subito dopo.


---

## Fonte: `docs/stories/0003-attendance-overview-widget-syntax-fix.story.md`

---
title: "Employee - 8.1.ATTENDANCE-OVERVIEW-WIDGET-SYNTAX-FIX.STORY"
module: Employee
bmad: true
status: active
---
# 8.1: AttendanceOverviewWidget.php Syntax Fix

**Story ID:** 8.1
**Epic:** 8 — PHPStan Bootstrap Fix
**Slug:** attendance-overview-widget-syntax-fix
**Status:** backlog

> Owned by planning until `ready-for-dev`. Sized to one dev-day (~2-8h). No story points.

## Story

As a **CI/CD pipeline**,
I want **PHPStan to bootstrap successfully**,
so that **static analysis can run and detect code quality issues**.

## Acceptance Criteria

1. PHPStan bootstrap completes without syntax errors
2. `AttendanceOverviewWidget.php` has valid PHP syntax (passes `php -l`)
3. `getFormSchema()` method returns proper array structure compatible with Filament v5
4. All Text entries use `->content(fn () => $this->renderMethod($data))` pattern

## Tasks / Subtasks

- [ ] Analyze the invalid syntax in `AttendanceOverviewWidget.php` lines 63-87 (AC: #1)
  - [ ] Identify the incorrect pattern `Text::make(...) : View => view(...)`
  - [ ] Compare with working widget `TeamPresenceWidget.php` (AC: #1)
- [ ] Replace invalid syntax with correct Filament v5 pattern (AC: #2, #3, #4)
  - [ ] Add private render methods for each tab content
  - [ ] Use `Text::make()->content(fn () => $this->renderMethod($data))` pattern
- [ ] Validate syntax with `php -l` (AC: #2)
- [ ] Test PHPStan bootstrap (AC: #1)

## Dev Notes

- **Filament v5 pattern for text content**: Use `Text::make('name')->content(fn () => $this->renderMethod($data))` where `renderMethod` returns a string [Source: TeamPresenceWidget.php:55-56]
- **Working reference**: `Modules/Employee/app/Filament/Widgets/TeamPresenceWidget.php` lines 55-56 and 154-191 show correct implementation
- **Invalid syntax to remove**: Lines 63-67, 73-77, 83-87 have `Text::make('...') : View => view(...)` which is invalid PHP
- **Widget class**: Extends `XotBaseSchemaWidget` which uses Filament Schemas v5 [Inference]

## Testing

- **Approach:** Syntax validation + bootstrap test
- **Key scenarios:** PHPStan bootstrap must complete; `php -l` must pass
- **Per-AC verification:** AC #1 → Run `phpstan analyse`; AC #2 → Run `php -l`; AC #3 → Review method structure; AC #4 → Verify pattern matches TeamPresenceWidget
- **Fixtures / mocks:** None required for syntax fix
- **Edge cases to cover:** None - this is a straightforward syntax correction

## Dependency Maps

- **Blocked by:** None
- **Blocks:** PHPStan analysis on all Modules
- **External:** Filament v5.7.8

## Owned File/Module Scope

- `Modules/Employee/app/Filament/Widgets/AttendanceOverviewWidget.php`

## Learnings from Previous Stories

- Pattern for Filament v5 Schema Widget content: `Text::make()->content(fn () => $this->renderMethod())` (from TeamPresenceWidget analysis)

## Dev Agent Record

_(empty — to be completed by the external dev tool)_


---

## Fonte: `docs/stories/0004-fix-phpstan-timeclock-argument.story.md`

---
title: "Employee - FIX-PHPSTAN-TIMECLOCK-ARGUMENT.STORY"
module: Employee
bmad: true
status: active
---
# Story 5.2: Fix PHPStan Errors — TimeClockPage + WorkHour

**Status**: ready-for-dev  
**Module**: Employee (independent .git)  
**PHPStan errors**: 6 total  
**Effort**: small  
**Owned by**: TBD (needs coordination)

## Errors

### Error 1: Deprecated method form() → schema()
- **File**: `app/Filament/Resources/WorkHourResource/Pages/TimeClockPage.php:79`
- **Type**: `method.deprecated`
- **Message**: Call to deprecated method form() of class Filament\Tables\Filters\BaseFilter: Use `schema()` instead.

### Error 2-3: Argument type `mixed`
- **File**: `app/Filament/Resources/WorkHourResource/Pages/TimeClockPage.php:88,89`
- **Type**: `argument.type`
- **Message**: Parameter #1 $value of function strval expects bool|float|GMP|int|resource|string|null, mixed given.

### Error 4-5: Type coverage WorkHour model
- **File**: `app/Models/WorkHour.php:75,83`
- **Type**: `typeCoverage.constantTypeCoverage`
- **Message**: Out of 148 possible constant types, only 145 - 97.9 % actually have it.

## Root Causes

1. Filament v5 API change: `form()` → `schema()` for filters
2. `strval()` receives mixed argument; needs explicit type inference from context
3. WorkHour constants missing explicit type declarations

## Solution

1. **TimeClockPage line 79**: Replace `->form(` with `->schema(`
2. **TimeClockPage lines 88-89**: Add explicit type to `$value` argument; infer from usage context (likely string)
3. **WorkHour lines 75,83**: Add explicit types to all const declarations (const string X = ..., const int Y = ...)
4. Verify: `phpstan analyse Modules/Employee --no-progress`
5. Run phpmd + pest (coverage UP)
6. Git sync

## Files Modified

- `app/Filament/Resources/WorkHourResource/Pages/TimeClockPage.php` (2 fixes)
- `app/Models/WorkHour.php` (const types)

## Success Criteria

- PHPStan: 0 errors on `Modules/Employee`
- PHPMD: no violations  
- Pest: all pass, coverage ≥ prior
- Git: commit + push to laraxot/dev

## Notes

- No User/Profile replacement needed (simple API migration + const types)
- Filament v5 schema refactoring ongoing in repo
- Coordinate with any concurrent TextEntry migration work


---

## Fonte: `docs/stories/0005-phpstan-fix.story.md`

---
title: "Employee - PHPSTAN-FIX-1788762467.STORY"
module: Employee
bmad: true
status: active
created: 2026-09-07
---



---

## Fonte: `docs/stories/0006-phpstan-batch.story.md`

---
title: "Employee - PHPSTAN-BATCH.STORY"
module: Employee
bmad: true
status: active
---


---

## Fonte: `docs/stories/0007-mobile-ux-pass.story.md`

---
title: "Employee, passata UX mobile (timbratura, ore, richieste di assenza)"
type: story
module: Employee
status: done
created: 2026-10-28
updated: 2026-10-28
tags: [bmad, mobile, ux, filament, timeclock, widget]
qmd: "employee mobile ux timbratura time clock widget work hours absence request visibleFrom polling"
related:
  - ../../../UI/docs/bmad/filament-blueprint.md
  - ../../../UI/docs/table-layout-toggle.md
  - ../../../UI/docs/stories/0007-mobile-ux-pass.story.md
---

# Employee, passata UX mobile

## Richiesta

Studiare e migliorare la UI/UX da telefono (360-430 px) dei flussi del tecnico/dipendente: timbrare entrata/uscita, vedere le ore, chiedere un permesso. Scopo dell'utente, non pulizia del linter.

## Cosa si e' scoperto prima di toccare qualcosa

| Fatto | Evidenza | Conseguenza |
|-------|----------|-------------|
| Il pannello non ha un tema Tailwind: le utility (`flex`, `gap-6`, `h-24`, `text-5xl`, `w-full`, `md:*`...) **non esistono** nel CSS caricato | `public_html/css/filament/filament/app.css` contiene solo `fi-*` e le varianti `md:fi-hidden`/`md:fi-visible`/`*:fi-grid-cols`; zero match per `.w-full`, `.flex-col`, `.hidden`, `.text-lg`. Commento in `Modules/Xot/app/Providers/Filament/AdminPanelProvider.php:30` ("il pannello xot non ha un tema Vite proprio") | Le viste Blade del modulo che usavano utility Tailwind rendevano come blocchi impilati senza spaziatura ne' dimensioni. Le correzioni usano CSS nativo inline (`grid` con `auto-fit/minmax`) o i componenti Filament. |
| `->columns(2)` / `->columns(3)` su `Section` NON e' un problema a 360 px | `vendor/filament/schemas/src/Concerns/HasColumns.php:19-25`: un intero diventa `['lg' => n]`, quindi 1 colonna sotto 1024 px | Nessuna modifica ai `columns()` dei form (l'ipotesi iniziale era sbagliata). |
| Gli input Filament non scatenano lo zoom iOS | `app.css`: `@supports (-webkit-touch-callout:none){input.fi-input{font-size:var(--text-base)}}` | Nessuna modifica ai font degli input. |
| Il pulsante Filament con `wire:click` gia' si disabilita durante la richiesta | `vendor/filament/support/resources/views/components/button/index.blade.php:135-136` (`wire:loading.attr=aria-disabled`, classe `fi-disabled`) | Non serve `wire:loading` extra sul tasto. |
| Le righe di tabella diventano card sotto 640 px | `Modules/Xot/app/Filament/Traits/HasXotTable.php` (`->stackedOnMobile()`), altro agente | Ogni colonna visibile e' una riga della card: meno colonne = card piu' corta. |

## Difetti reali e correzioni

### TimeClockWidget (dashboard Employee, il flusso principale)

| # | Difetto | Dove (prima della modifica) | Correzione |
|---|---------|------------------------------|------------|
| 1 | Tre colonne `flex-1` in riga con altezza fissa `h-24` e nessuna adattabilita': a 360 px il bottone "Timbra entrata" (testo + icona) sta in ~100 px; con le utility inerti il blocco usciva comunque senza layout | `resources/views/filament/widgets/time-clock-widget.blade.php:7,10,20,52` | Griglia `repeat(auto-fit,minmax(min(100%,16rem),1fr))`: 1 colonna su telefono, 3 da ~50 rem, senza media query. Dentro `x-filament::section` (card standard). |
| 2 | Azione primaria piccola (`size="lg"` = 10 px di padding verticale, ~40 px) e non a tutta larghezza | stesso file `:54-68` | `size="xl"`, `width:100%`, `min-height:3.5rem` (56 px). |
| 3 | Il pulsante stava per ultimo, dopo le timbrature: con molte timbrature scendeva fuori dal primo schermo | stesso file `:20-70` | Ordine DOM ora ora -> pulsante -> timbrature (su desktop la riga e' ora / pulsante / timbrature). |
| 4 | Polling `wire:poll.1s`: 1 richiesta al secondo (e anche in scheda in background) per un orologio che mostra solo `H:i`; su rete lenta accoda richieste Livewire e consuma batteria/dati | `time-clock-widget.blade.php:7`; `TimeClockWidget.php:59` (`$pollingInterval = '1s'` e' codice morto: `Filament\Widgets\Widget` non lo legge) | `wire:poll.15s.visible`; proprieta' morta rimossa. |
| 5 | Con il polling piu' lento, `isClockedIn` (proprieta' pubblica tenuta dal client) puo' essere vecchia (altro dispositivo, scheda dimenticata): il guard di `clockIn()`/`clockOut()` si fidava del client e un doppio tocco/due dispositivi creavano due entrate | `TimeClockWidget.php:185-206` | `clockIn()`/`clockOut()` chiamano `updateData()` (rilettura dal DB) prima del guard: la seconda entrata riceve "Sei gia' in sessione". |
| 6 | Testi in italiano nel codice (`Sessione attiva`, `Timbra uscita`, `Sei gia' in sessione`, titolo `Successo`/`Attenzione`) mentre le chiavi esistevano gia' in `lang/it/widgets.php` (`time_clock.*`) e mancavano in `en` | `time-clock-widget.blade.php:23,27,45,59,67`; `TimeClockWidget.php:188,202,235,247` | Vista e widget usano `employee::widgets.time_clock.*`; aggiunta `session_inactive` (it) e l'intero blocco `time_clock` in `lang/en/widgets.php`. Toast solo-titolo, una riga leggibile su schermo stretto. Il testo salvato in `work_hours.notes` e' rimasto identico. |
| 7 | `cursor-pointer hover:scale-105` sulle badge delle timbrature: affordance di hover su un elemento non cliccabile (inutile al tocco) | `time-clock-widget.blade.php:36` | Rimossi; `aria-live="polite"` sul blocco stato/timbrature cosi' lo screen reader annuncia la nuova timbratura. |

### Ore lavorate (pagina `time-clock` della risorsa)

| # | Difetto | Dove | Correzione |
|---|---------|------|------------|
| 8 | Wrapper con `space-y-6` e `grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4`: utility inerti, le due card ("Status Attuale", "Ore Oggi") e la tabella stavano attaccate | `resources/views/filament/pages/work-hours.blade.php:7-8,11,18` | Flex colonna + griglia `auto-fit` inline. |
| 9 | Tabella delle proprie timbrature con `location_name` sempre visibile | `app/Filament/Resources/WorkHourResource/Pages/TimeClockPage.php:70` | `->visibleFrom('md')`. |

### Lista ore (admin) e richieste di assenza

| # | Difetto | Dove | Correzione |
|---|---------|------|------------|
| 10 | Con le card mobile, 11 colonne = 11 righe per timbratura (id, nome, nome completo, email, luogo, approvatore, data approvazione...) | `Tables/WorkHoursTable.php:21-24,35,45-46` | `visibleFrom('md')` su id, `employee.full_name`, `employee.email`, `location_name`, `approvedBy.name`, `approved_at`. Restano dipendente, tipo, quando, stato. La ricerca (server-side) non cambia. |
| 11 | Stessa cosa nelle richieste di assenza (id, decisore) | `Tables/AbsenceRequestsTable.php:55,82-84` | `visibleFrom('md')`. Le azioni Approva/Rifiuta restano con etichetta: su telefono stanno su una riga propria della card, quindi l'etichetta non costa spazio. |
| 12 | "Chiedere un permesso": il campo Dipendente e' obbligatorio e vuoto, con elenco di tutti gli utenti (select con ricerca): un tocco e una ricerca in piu' per scegliere se stessi | `Schemas/AbsenceRequestForm.php:25-29` | `->default(Auth::id())` (int|string: gli id possono essere UUID). Resta modificabile e obbligatorio. |

## Cosa NON e' stato fatto, e perche'

| Tema | Motivo / decisione che spetta all'utente |
|------|-------------------------------------------|
| Nascondere ai dipendenti i campi **Dipendente** e **Stato** nel form di richiesta assenza | **Fatto** in `stories/0008-absence-request-authorization.story.md`. Prima un dipendente poteva impostare la propria richiesta come "Approvata": la policy (`extends UserBasePolicy {}`) negava solo `viewAny`, mentre `create/view/update/delete` non erano scritte e Filament le consente se il metodo manca. Ora campi nascosti ai non gestori, `status`/`user_id` forzati lato server in `CreateAbsenceRequest` e scartati in `EditAbsenceRequest`. |
| Pulsante di timbratura "sticky" in basso (zona del pollice) | Un elemento fisso sul layout Filament (sidebar/topbar, safe-area iOS) tocca lo chrome condiviso (Modules/UI, Modules/Xot). Il pulsante e' stato portato subito sotto l'ora, in alto ma a tutta larghezza. |
| Orologio al secondo senza richieste (Alpine locale) | Il display e' a minuti; l'orologio del server e' quello registrato. Con 15 s il display puo' restare indietro di <15 s a cavallo del minuto; il toast mostra sempre l'ora registrata. Aggiungere Alpine solo se serve il secondo. |
| `WorkHoursPage` + `WorkHoursBoardWidget` (viste `work-hours-board.blade.php`, timeline `grid-cols-8`, `min-height:400px`) | La pagina e' gia' rotta indipendentemente dal telefono: `work-hours.blade.php` richiede `$currentStatus`, `$workHoursToday` e `$this->table`, che `WorkHoursPage` non definisce (li definisce solo `TimeClockPage`). Il widget e' montato solo li'. Decidere se eliminare la pagina o allinearla a `TimeClockPage` prima di investire sulla timeline. |
| Widget non montati (`TodayPresenceWidget`, `UpcomingScheduleWidget`, `PendingRequestsWidget`, `TimeOffBalanceWidget`, `TodoWidget`, ...) | Commentati in `Dashboard.php:46-50`: nessun utente li vede. Hanno le stesse utility Tailwind inerti: quando vengono riattivati vanno riscritti con lo stesso metodo (CSS nativo/componenti Filament). |
| `Dashboard::getWidgetsColumns()` | Non e' un hook Filament (quello e' `getColumns()`, ereditato da `XotBaseDashboard` con `2` = 1 colonna sotto `lg`): codice morto, non toccato. |
| `Http/Livewire/TimeClock` e viste `time-clock.blade.php` / `timeclock.blade.php` | Nessuna `Page` le usa; non raggiungibili. |
| Testi in inglese/italiano hardcoded in `TimeClockPage.php` (label `Date & Time`, `Export`, notifiche), `work-hours.blade.php` (`Status Attuale`, `Ore Oggi`), `WorkHourForm` (`Time Entry Details`) | Preesistenti, non legati al layout: andrebbero spostati in `lang/` in una story dedicata. |
| `AbsenceRequestResource::getEloquentQuery()` usa `request()->is('admin/*')` | Da verificare (non verificato qui, serve browser autenticato): nelle richieste Livewire il path e' quello di aggiornamento, quindi il test potrebbe dare esito diverso dal primo caricamento. |

## Verifica

- `php -l` sui PHP modificati: nessun errore.
- PHPStan (`Modules/Employee Modules/TechPlanner`, max, config del repo): 0 errori.
- Nessun test Pest/artisan/migrate eseguito (DB `*_test` assente, dati sacri); nessuna richiesta POST al server di sviluppo.
- **Non verificato a occhio**: il rendering a 360/390/430 px richiede il login (POST) e non e' stato fatto. Da controllare dopo il login, con le DevTools in modalita' dispositivo: dashboard Employee (widget a una colonna, pulsante a tutta larghezza), `time-clock` (card + tabella), lista ore/assenze (card corte).
- Frontmatter: `python3 -I bashscripts/tools/docs/frontmatter-check.py check` sui file di questa story e dell'indice.


---

## Fonte: `docs/stories/0008-absence-request-authorization.story.md`

---
title: "Employee, autorizzazione delle richieste di assenza (chi chiede, chi decide)"
type: story
module: Employee
status: review
created: 2026-10-29
updated: 2026-10-29
tags: [bmad, authorization, policy, filament, absence-request, security]
qmd: "employee absence request policy authorization manage approve reject viewAny filament get_authorization_response status user_id form"
related:
  - ./0007-mobile-ux-pass.story.md
  - ../business-logic-security.md
  - ../../../Xot/app/Models/Policies/XotBasePolicy.php
---

# Employee, autorizzazione delle richieste di assenza

## Richiesta

Nata dalla passata UX mobile (`0007-mobile-ux-pass.story.md`): rendere facile chiedere un permesso da telefono ha riportato a galla che un dipendente poteva impostare da solo la propria richiesta come «Approvata». Scopo: chi chiede puo' solo chiedere (e ritirare finche' e' in attesa), chi decide e' una regola esplicita, non un effetto collaterale.

## Cosa si e' scoperto (verificato nel codice, non supposto)

| Fatto | Dove |
|---|---|
| `AbsenceRequestPolicy extends UserBasePolicy {}`: corpo vuoto. Dell'intera catena `XotBasePolicy` definisce solo `before()` (super-admin) e `viewAny()` (falso). | `Xot/app/Models/Policies/XotBasePolicy.php` |
| Se la policy esiste ma il metodo no, Filament **consente**: `get_authorization_response` risponde `allow` salvo che un `Gate::before` globale neghi con `false`. La modalita' strict (che lancerebbe un errore) non e' attiva. | `vendor/filament/filament/src/helpers.php` righe 60-92 |
| Il `before()` della policy **non viene chiamato** per un metodo assente (Laravel: `resolvePolicyCallback` ritorna `false` se il metodo non e' richiamabile). Quindi «policy vuota» non e' «tutto chiuso tranne il super-admin». | `Illuminate/Auth/Access/Gate.php` righe 781-785 |
| `CreateRecord` controlla solo `canCreate()`, `EditRecord` solo `canEdit()`: i campi del form non sono mai autorizzati. | `Filament/Resources/Pages/{CreateRecord,EditRecord}.php` |
| Risultato: elenco e menu chiusi ai non super-admin (`viewAny` falso), ma chi arrivava all'URL poteva creare, aprire e modificare, e il server si fidava di `status` e `user_id` del form. | probe sul Gate, 2026-10-29 |
| Lo scope «solo le proprie» dipendeva da `request()->is('admin/*')`: il pannello Employee e' su `employee/admin` e le richieste Livewire arrivano da `livewire/update`, quindi il filtro scattava a caso. | `AbsenceRequestResource::getEloquentQuery()` (versione precedente) |

Lezione: in Filament **il silenzio di una policy non e' un divieto**. Una policy nuova va scritta per intero, ogni abilita' (`view`, `create`, `update`, `delete`, `deleteAny`, `restore*`, `forceDelete*`, `replicate`, `reorder` e quelle delle azioni), anche solo `return false`.

## Cosa e' stato fatto

| File | Modifica |
|---|---|
| `Policies/AbsenceRequestPolicy.php` | Tutte le abilita' scritte. Dipendente: `viewAny`/`create` si'; `view` solo il proprio; `update`/`delete` solo il proprio **e** in attesa. `manage`, `approve`, `reject` e tutto il resto: falso. `super-admin` passa da `before()`. `manage()` e' l'unico punto dove aggiungere un ruolo responsabile. Identificatore confrontato come stringa (`user_id` e' `string(36)`), uno non scalare non possiede nulla. |
| `Filament/Resources/AbsenceRequestResource.php` | `canManageAll()` = `Gate::allows('manage', AbsenceRequest::class)`. `getEloquentQuery()` filtra `user_id` per chi non gestisce, in qualunque pannello e anche nelle richieste Livewire. |
| `Schemas/AbsenceRequestForm.php` | `user_id` (Dipendente) e `status` (Stato) visibili solo a chi gestisce. Al dipendente il form chiede tipo, date, note: un campo in meno su telefono. |
| `Pages/CreateAbsenceRequest.php` | Per chi non gestisce, `status = pending` e `user_id = Auth::id()` impostati dal server (il form non e' fonte fidata). |
| `Pages/EditAbsenceRequest.php` | `mutateFormDataBeforeSave` scarta `status` e `user_id` per chi non gestisce. |
| `Tables/AbsenceRequestsTable.php` | `->authorize('approve')` / `->authorize('reject')` sulle azioni di riga: `visible()` le nasconde, la policy le nega davvero. |
| `tests/Unit/Policies/AbsenceRequestPolicyTest.php` | Matrice completa (vedi sotto). Scritto, **non eseguito**. |

## Verifica

- **Sonda sul Gate vero, senza DB** (utenti Mockery, richieste in memoria): 40 verifiche su 20 abilita'/casi x 2 ruoli, **40 ok, 0 ko**. Dipendente: `viewAny`, `create` si'; `view` solo il proprio; `update`/`delete` solo il proprio in attesa (proprio approvato, proprio rifiutato, altrui: no); `manage`, `approve`, `reject`, `deleteAny`, `restore`, `restoreAny`, `forceDelete`, `forceDeleteAny`, `replicate`, `reorder`: no. Super-admin: tutto si'.
- `AbsenceRequestResource::canManageAll()`: dipendente `false`, super-admin `true`, ospite `false`.
- Query: dipendente `where user_id = ?` con binding `["u1"]` (stringa); super-admin nessun filtro oltre al soft delete.
- Helper del test eseguiti senza app (37 verifiche dirette sulla policy): 37 ok, 0 ko.
- `phpstan analyse Modules/Employee`: **0 errori**, test compresi, senza `@phpstan-ignore` ne' toccare `phpstan.neon`. Un primo passaggio ha segnalato `cast.string` su `getAuthIdentifier()` (`mixed`): risolto con `is_scalar()`, non con un cast piu' largo.
- **Non verificato:** Pest (`.env.testing` e' MySQL), le pagine nel browser (login e DB reale).

## Cambio di comportamento da sapere

Un super-admin nel pannello `employee/admin` ora vede **tutte** le richieste (prima, per un controllo sul percorso, solo le proprie). E' voluto: chi puo' decidere deve vedere cosa decidere.

## Decisioni aperte (all'utente)

1. **Chi e' il «responsabile»?** Oggi solo `super-admin`, quindi nessun altro puo' approvare. Per aprire a un ruolo basta una riga in `AbsenceRequestPolicy::manage()`, ma serve sapere quale ruolo esiste davvero.
2. **Le docs di sicurezza descrivono un sistema che nel codice non c'e'.** `business-logic-security.md` parla di `hr_admin`, `dept_manager`, `team_lead`, `employee`, `contractor` e di `super_admin` con underscore; il codice non cita nessuno di quei ruoli e usa `super-admin` (121 occorrenze). Da riallineare in una story a parte, dopo la decisione 1.
3. **`WorkHourPolicy` e' ancora vuota** (stesso difetto: `viewAny` negata, il resto non scritto) e `WorkHourResource` non ha scope per utente. Non toccata qui.
4. `AbsenceRequest` dichiara `@property int $user_id` ma la colonna e' `string(36)` (la migrazione ammette UUID): il phpdoc del modello e' sbagliato; il confronto in policy e' gia' per stringa.


---

## Fonte: `docs/stories/0009-blade-i18n-no-hardcoded-text.story.md`

---
title: "Niente testi fissi nelle Blade del modulo Employee (multilingua it/en/de/es)"
type: story
status: implemented
module: Employee
updated: 2026-10-30
tags: [i18n, blade, multilingua]
---

# Niente testi fissi nelle Blade del modulo Employee

## Scopo

Il sito risponde in italiano, inglese, tedesco e spagnolo: un testo scritto dentro una Blade esce uguale in ogni lingua. Il `fallback_locale` e' `it`, quindi una chiave mancante in `en`/`de`/`es` non da' errore e mostra l'italiano.

## Regola operativa

- Ogni testo visibile passa da `{{ __('employee::contesto.collezione.chiave.tipo') }}`: cinque elementi, dove `contesto` e' il nome del file lingua e `tipo` il genere di testo (`label`, `title`, `description`, `placeholder`, `tooltip`, `helper_text`, `message`, `aria_label`, `alt`; [regola 008](../../../../../docs/wiki/rules/008-translation-5-level-protocol.md)). Mai la frase come chiave: nessun file la traduce, e il traduttore ignora `['default' => ...]`.
- La stringa va in `Modules/Employee/lang/{it,en,de,es}/<contesto>.php`, con le stesse chiavi e gli stessi `:parametri` nelle quattro lingue. `it` e' l'originale; `en`, `de`, `es` sono traduzioni vere.
- Vale anche per `aria-label`, `placeholder`, `title`, `alt` e, in PHP, per `->label()`, `->placeholder()`, `->tooltip()`, `->helperText()` e per le etichette di stato restituite dai componenti Livewire.
- Frasi con variabili: segnaposto `:param` e `trans_choice` per i plurali (conteggi di timbrature, ore).
- Link a pagine CMS: niente `href="/it/..."`, niente `url('/...')`, niente nomi di rotta inventati per pagina. Si usa la rotta generica della shell Folio, `route('container0.view', ['container0' => 'area-personale', 'slug0' => 'notifiche'])`: il prefisso lingua lo aggiunge Folio. L'indice ha un nome diverso per tema (`container0` in Two e Meetup, `container0.index` in Sixteen e TwentyOne): una vista di modulo condivisa tra temi usa `view` oppure riceve l'URL dal chiamante. I nomi Folio veri (`home`, `login`, `logout`) restano validi.
- Non sono errori: marchi e nomi propri, sigle, numeri, valori che arrivano dal modello.

## Cosa e' stato fatto

- Rilevatore `bashscripts/tools/i18n/find-hardcoded-blade-text.py` sul modulo: da 67 occorrenze in 9 file a 3 in 2 file (stesso strumento, commit di partenza contro stato attuale).
- 7 Blade convertite: viste di timbratura, ore lavorate e tabellone delle ore.
- Nuova collezione `work_hours_board` in `it`, `en`, `de`, `es` (8 chiavi per lingua).
- La cartella `lang/es` non esisteva: creati file parziali (`time_entries`, `time_tracking`, `workhour`, `work_hours`) con le sole chiavi usate dalle Blade. Completate le chiavi preesistenti usate dalle Blade: 8 in `de`, 58 in `es`.
- Controllo statico sulle 68 Blade di User, Employee e TechPlanner: 311 chiavi usate, nessuna mancante in `it`, `en`, `de`, `es`.

## Residui dichiarati (3 occorrenze)

| Categoria | N |
|---|---:|
| Scaffold nWidart non instradato (indice e layout master) | 3 |

Testi in PHP non toccati: circa 13 chiamate `->label()`, `->placeholder()`, `->tooltip()` con testo fisso (conteggio euristico) e le etichette di stato della timbratura restituite in inglese dal componente Livewire e mostrate dalla Blade.

## Limiti

- Nessuna verifica a video: chiavi e compilazione sono controllate in modo statico.
- `lang/es` e' parziale: le chiavi non ancora tradotte ricadono sull'italiano.
- Una parte delle chiavi usate dalle Blade (circa 47 usi) e' nata con quattro elementi invece di cinque: funziona in tutte le lingue ma non e' stata rinominata.
- Verifica del 2026-10-30: PHPStan sui moduli senza errori, compilazione Blade dei file convertiti senza errori, nessuna chiave usata dalla campagna manca in `it`, `en`, `de`, `es`.

## Riferimenti

Metodo e regola completa: [story del tema Two](../../../../Themes/Two/docs/stories/0006-blade-i18n-no-hardcoded-text.story.md); protocollo a cinque elementi: [regola 008](../../../../../docs/wiki/rules/008-translation-5-level-protocol.md). Il dettaglio per file e' nel repo privato di audit.

## Seguito: forma delle chiavi

Le chiavi a 2-3 segmenti create da questa campagna sono state in parte portate a `ns::file.collezione.chiave.tipo`: **26 chiavi spostate** in questo proprietario (stesso testo, tutte le lingue, usi riscritti, nessun uso della vecchia chiave rimasto). Una chiave non e' stata spostata (`widgets.time_clock.session_inactive`): `de/widgets.php` contiene commenti; la chiave manca anche in de/es. La frase sui «tre o quattro elementi» qui sopra descrive lo stato precedente: le chiavi rimaste a 3-4 elementi non sono state verificate una per una; la misura assoluta, lo strumento e i residui sono in [la story di Lang](../../../Lang/docs/stories/translation-key-shape-rekey.story.md).

### Passata 2026-10-30 (sessione 97f16a39, i18n-small-modules: Employee)

Scanner `Modules/Employee`: prima 3 occorrenze in 2 file (3 text), dopo 3 in 2 file (invariato: sono i due stub). Lo scanner non vedeva il difetto vero: 143 usi di chiavi `employee::...` di cui 72 senza voce in almeno una lingua (it 6, en 9, de 14, es 72).

- Blade toccate (4): `filament/widgets/time-clock-widget`, `filament/widgets/time-tracking-widget`, `widgets/attendance-overview/attendance-list`, `widgets/time-clock/time-display`. Usavano 14 chiavi senza voce in nessuna o in poche lingue e ora puntano a file nuovi (`widgets.php` di `it`/`en`/`de` ha commenti e lo strumento lo rifiuta).
- Chiavi nuove in `it`, `en`, `de`, `es` (14 per lingua, cinque elementi): `time_clock_widget` (5: timbra entrata/uscita, sessione attiva/inattiva, nessuna timbratura), `time_tracking_widget` (5), `attendance_list` (2, con `:type`, `:count`, `:total`), `time_display` (2). I testi `it` di `time_clock_widget` e `time_tracking_widget.status_*` sono quelli gia' presenti in `it/widgets.php`; gli altri (`attendance_list`, `time_display`, clock in/out di `time_tracking_widget`) non avevano originale e sono scritti ex novo.
- Spagnolo: nuovo `es/widgets.php` con 47 chiavi (`pending_requests`, `time_off_balance`, `today_presence`, `todo`, `upcoming_schedule`, tradotte da it/en/de) e `es/work_hours.php` +11 chiavi (riepilogo settimanale). Totale: it +14, en +14, de +14, es +72.
- Controlli: `check-blade-keys` su `Modules/Employee` da 72 chiavi mancanti a 0 in tutte e quattro le lingue; compilazione Blade 22 file OK; `php -l` pulito sui file lingua toccati; `check-key-shape`: nessuna delle chiavi nuove e' tra le storte.
- Residui (3): stub `index` e `layouts/master` («Hello World», «Module:», «Employee Module -»): `EmployeeController` esiste ma le sue rotte sono commentate.
- Da sapere: le vecchie voci `widgets.time_clock.*` e `widgets.time_tracking.*` restano nei file `it`/`en`/`de` senza piu' usi nelle Blade. `attendance-list` riceve in `:type` lo slug (`absences`, `smart_working`, `transfers`) da `AttendanceOverviewWidget.php`, quindi la frase mostra lo slug: va passata un'etichetta tradotta dal PHP (non toccato). Le chiavi `employee::widgets.*` e `employee::work_hours.*` hanno meno di cinque elementi (preesistenti).
- Non verificato: nessuna pagina guardata; `es` resta parziale (le chiavi non tradotte ricadono sull'italiano).


---

## Fonte: `docs/stories/0010-audit-qualita.story.md`

---
title: "Audit qualita' modulo Employee"
type: story
status: in-review
module: Employee
created: 2026-11-19
updated: 2026-11-19
issues: ["laraxot/base_techplanner_fila5#64"]
tags: [audit, qualita, docs, phpstan, pest]
---

# Audit qualita' — modulo Employee

Story BMAD dell'audit di qualita' coordinato nella issue
[#64](https://github.com/laraxot/base_techplanner_fila5/issues/64).
Ambito: solo `Modules/Employee` (documentazione e `app/`).

## Baseline e risultato

| Verifica | Prima | Dopo |
|---|---|---|
| PHPStan max (`Modules/Employee`) | 0 errori | 0 errori |
| Pest (`Modules/Employee/tests`) | 45 falliti / 18 passati | 18 falliti / 45 passati |
| Occorrenze `mixed` in `app/` | 65 | 60 |

## Documentazione

- File `.md` con data/timestamp nel nome: 1 rinominati, 0 uniti al file canonico
  omonimo (contenuto unico conservato sotto "Contenuto unito da ..."), 1 rimossi perche' vuoti
  o gia' contenuti nel canonico. La data originale e' ora nel frontmatter `created:`.
- Duplicati esatti (contenuto identico) rimossi: 67; tenuta la copia meglio collocata
  (no `archive/`, `raw/`, suffissi `-1`/`_1`, maiuscole o underscore) e link interni aggiornati.
- `docs/index.md` (indice canonico): aggiunta la sezione "Mappa delle cartelle" con link relativi
  a tutte le aree; link rotti agli altri moduli corretti dove la destinazione era determinabile.

## Codice (`app/`)

- `Models/Employee.php`: accessor `getEmailAttribute`/`getPhoneAttribute` tipizzati `?string $value` invece di `mixed`
- `Models/Admin.php`: rimosse righe duplicate del PHPDoc e `@property-read mixed|null $pivot` (si eredita `Pivot|null` da `BaseUser`)
- `Filament/Widgets/TimeClockWidget.php`, `WorkHoursBoardWidget.php`: rimosso override `getFormSchema()` che ripeteva il default `[]` di `XotBaseSchemaWidget` con un tipo errato (`array<string, mixed>`)
- Test: aggiunto `uses(TestCase::class)` a 11 file che ne erano privi (fallivano con `Target class [db] does not exist`)

## Scoperte da gestire (non risolte in questo audit)

- BUG di schema: nessuna migrazione aggiunge a `users` le colonne di `Employee` (`employee_code`, `personal_data`, `contact_data`, `work_data`, `documents`, `photo_url`, `department_id`, `manager_id`, `position_id`, `salary_data`); inoltre `user_id` in `$fillable`/factory non ha senso per un modello STI su `users`. Causa delle 18 failure di `EmployeeTest` (lasciato senza `uses(TestCase)` finche' lo schema non esiste). Serve decisione: migrazione nel modulo Employee o tabella dedicata
- Nell'indice restano link rotti verso file mai esistiti o di altri progetti: da rivedere a mano.
- `docs/` contiene ancora `INDEX.md`, `README.md` e `index.md` affiancati (collisione su filesystem
  case-insensitive): da consolidare in un solo indice con decisione condivisa.

## Criteri di accettazione

- [x] PHPStan max a 0 errori senza ignore/baseline
- [x] Nessun `.md` con data nel nome
- [x] Nessun duplicato esatto in `docs/`
- [x] Test Pest non peggiorati
- [ ] Punti aperti sopra risolti
