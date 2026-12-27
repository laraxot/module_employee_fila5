# contracts-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/contracts/INDEX.md`

---
title: "INDEX contratti — Employee"
type: index
module: Employee
status: active
created: 2026-11-27
updated: 2026-11-27
qmd: "employee contracts index machine readable"
---

# Employee behavioral contract index

Inventario machine-readable dei contratti di comportamento del modulo **Employee**.
Ogni file `type: contract` in questa cartella e' elencato qui; la tabella di lavoro
e le coperture dei group Pest sono in [index.md](contracts-01.md).

## Contratti

- [approve-absence-request-action](contracts-01.md)
- [create-absence-request-action](contracts-01.md)
- [reject-absence-request-action](contracts-01.md)

## Autore

Usa lo standard di authoring Xot `Modules/Xot/docs/contracts/contract-authoring-standard.md`
e il template [_template.md](contracts-01.md). Il comportamento legacy e' documentato cosi'
com'e' e non e' un modello per codice nuovo.


---

## Fonte: `docs/contracts/README.md`

---
title: "Contratti — modulo Employee"
type: index
tags: [contracts, actions, employee, assenze]
created: 2026-11-24
updated: 2026-11-27
---

# Contratti del modulo Employee

Cosa promettono le Action che scrivono richieste di assenza. Nessuna invariante ha ancora un group Pest: i test di
modello del modulo richiedono un database di test migrato (debito dichiarato con «—»).

Leggili prima di chiamare queste Action fuori dalla tabella Filament: i controlli di stato e di permesso stanno nel
chiamante, non qui. Formato: `Modules/Xot/docs/rules/action-behavioral-contract.md`.

`TimeTracking/ClockInAction` e `ClockOutAction` non hanno chiamanti nel codice: niente contratto finché non si decide se usarle o toglierle.

## Formato

Un file per Action, nome in kebab-case della classe, frontmatter `type: contract` e `action: "Modules\\Employee\\Actions\\..."`,
e queste sei sezioni nell'ordine:

```markdown
## Input
## Output
## Invarianti
## Effetti collaterali
## Errori
## Non fa
```

Il docblock dell'Action rimanda al file con `@contract docs/contracts/<file>.md`. Gli ID di invariante sono stabili
(`<SCOPE>-INV-<N>`) e un test Pest li usa come `->group('<ID>')`. Template: [_template.md](contracts-01.md).
Inventario machine-readable: [INDEX.md](contracts-01.md); tabella di lavoro: [index.md](contracts-01.md).

## Contratti di Action

- [CreateAbsenceRequestAction](contracts-01.md) — crea una richiesta di assenza in stato PENDING.
- [ApproveAbsenceRequestAction](contracts-01.md) — approva, con chi e quando; non controlla lo stato di partenza.
- [RejectAbsenceRequestAction](contracts-01.md) — rifiuta, con chi e quando; non controlla lo stato di partenza.

## Harness minimo: ownership, evidenza e recupero (2026-11-27)

I contratti di **module_employee_fila5** restano accanto alle Action, interfacce o superfici di questo package; root e Xot definiscono lo standard, non copiano le promesse. Un contratto comportamentale esplicita **Input, Output, Invarianti, Effetti collaterali, Errori, Non fa**; ogni ID di invariante punta a un group Pest effettivo oppure segnala `non dimostrata`. Se esiste la classe, il docblock deve rimandare al file con `@contract` e `@see`; per temi senza classi PHP non inventare Action/contratti.

- [Standard Xot](https://github.com/laraxot/module_xot_fila5/blob/dev/docs/contracts/contract-authoring-standard.md) · [ownership root](https://github.com/laraxot/base_ptvx_fila5/blob/dev/docs/adr/0001-harness-minimo-e-ownership.md) · [runbook ECC/Second Brain](https://github.com/laraxot/base_ptvx_fila5/blob/dev/docs/harness/README.md).
- **BMAD**: prima di cambiare una promessa, fissa nella story owner scope, esclusioni, evidenza e approvazioni richieste.
- **ECC**: i marker di merge rendono invalido l'indice; citare una suite non significa averla eseguita. Distingui `pass`, `fail`, `non eseguito` e registra il debito in [rollout #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).


---

## Fonte: `docs/contracts/_template.md`

---
type: contract
status: proposed
action: <FQCN>
qmd: "template operazione contratto comportamentale employee"
---

# <operazione> — contratto comportamentale

Classe o superficie: `<FQCN>`  
Riferimento nel codice: `@contract docs/contracts/<file>.md`

## Input

- <input e validazione>

## Output

- <risultato osservabile>

## Invarianti

| ID | Regola | Verifica |
|---|---|---|
| `<MODULE>-INV-1` | <regola che deve restare vera> | <test o controllo ripetibile> |

Gli ID sono stabili: un test Pest li usa come `group` (`--group=<MODULE>-INV-1`).

## Effetti collaterali

- <scritture, eventi, chiamate esterne o nessuno>

## Errori

- `<eccezione/status>` — <condizione>

## Non fa

- <confine esplicito del contratto>



---

## Fonte: `docs/contracts/approve-absence-request-action.md`

---
title: "Contratto — ApproveAbsenceRequestAction"
type: contract
action: "Modules\Employee\Actions\ApproveAbsenceRequestAction"
tags: [contract, action, assenze]
created: 2026-11-24
updated: 2026-11-24
---

# ApproveAbsenceRequestAction

Sorgente: `app/Actions/ApproveAbsenceRequestAction.php`. Chiamata dall'azione `approve` di
`app/Filament/Resources/AbsenceRequestResource/Tables/AbsenceRequestsTable.php`.

## Input

- `AbsenceRequest $request`, `$decidedByUserId` (`int|string`), `$decidedAt` facoltativo (default `now()`).

## Output

- La stessa `AbsenceRequest`, salvata.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| EMPLOYEE-ABSENCE-APPROVE-INV-1 | Scrive insieme `status = AbsenceRequestStatusEnum::APPROVED->value`, `decided_by_user_id` e `decided_at`. | — |
| EMPLOYEE-ABSENCE-APPROVE-INV-2 | `decided_at` è `$decidedAt` se dato, altrimenti l'istante della chiamata. | — |

## Effetti collaterali

- Update della riga in `absence_requests` con `forceFill()->save()` (ignora `$fillable`).

## Errori

- Errori del database si propagano.

## Non fa

- **Non controlla lo stato di partenza**: approva anche una richiesta già decisa. Il vincolo "solo PENDING" sta solo nella
  `visible()` dell'azione della tabella; chi la chiama da altrove deve controllarlo.
- Non controlla l'autorizzazione: la tabella usa `->authorize('approve')` (policy).
- Non notifica il dipendente.
- Debito del chiamante: la tabella passa `(int) Auth::id()`, che tronca un id UUID (vedi
  [ADR](decisions-01.md)).


---

## Fonte: `docs/contracts/create-absence-request-action.md`

---
title: "Contratto — CreateAbsenceRequestAction"
type: contract
action: "Modules\Employee\Actions\CreateAbsenceRequestAction"
tags: [contract, action, assenze]
created: 2026-11-24
updated: 2026-11-24
---

# CreateAbsenceRequestAction

Sorgente: `app/Actions/CreateAbsenceRequestAction.php`.

## Input

- `$userId` (`int|string`, UUID), `$type`, `$startsAt`, `$endsAt`, `$notes` facoltative.

## Output

- `AbsenceRequest` appena creata.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| EMPLOYEE-ABSENCE-CREATE-INV-1 | Ogni richiesta nasce con `status = AbsenceRequestStatusEnum::PENDING->value`. | — |
| EMPLOYEE-ABSENCE-CREATE-INV-2 | `user_id` si salva così com'è (stringa da 36), mai convertito in intero. | — |

## Effetti collaterali

- Insert in `absence_requests` (connessione `employee`).

## Errori

- Errori del database si propagano.

## Non fa

- Non valida che `$endsAt` sia dopo `$startsAt`, né che `$type` sia un caso di `AbsenceRequestTypeEnum`, né le
  sovrapposizioni con altre assenze: valida chi la chiama (form Filament).
- Non notifica il responsabile.


---

## Fonte: `docs/contracts/index.md`

---
title: "Indice operativo dei contratti — Employee"
type: index
module: Employee
status: active
updated: 2026-11-27
---

# Indice operativo dei contratti — Employee

Registro dei contratti `type: contract` presenti in questa cartella (ADR 0012 di Xot). Ogni file ha le sei sezioni
canoniche (`Input`, `Output`, `Invarianti`, `Effetti collaterali`, `Errori`, `Non fa`) e il marker `action:`; la classe
implementatrice rimanda al file con `@contract docs/contracts/<file>.md`. Copertura = invarianti il cui group Pest
esiste davvero in `tests/` del modulo. Comandi da `laravel/`; un gruppo = una promessa:
`vendor/bin/pest Modules/Employee/tests --group=<ID>`.

## Richieste di assenza

| Operazione | Contratto | Classe | Invarianti | Copertura | Comando di esempio |
|---|---|---|---|---|---|
| CreateAbsenceRequestAction | [create-absence-request-action](contracts-01.md) | `Modules\Employee\Actions\CreateAbsenceRequestAction` | `EMPLOYEE-ABSENCE-CREATE-INV-1..2` | 0/2 | — |
| ApproveAbsenceRequestAction | [approve-absence-request-action](contracts-01.md) | `Modules\Employee\Actions\ApproveAbsenceRequestAction` | `EMPLOYEE-ABSENCE-APPROVE-INV-1..2` | 0/2 | — |
| RejectAbsenceRequestAction | [reject-absence-request-action](contracts-01.md) | `Modules\Employee\Actions\RejectAbsenceRequestAction` | `EMPLOYEE-ABSENCE-REJECT-INV-1..2` | 0/2 | — |

## Note

- L'inventario machine-readable e' [INDEX.md](contracts-01.md); il formato e' descritto in [README.md](contracts-01.md) e il template in [_template.md](contracts-01.md).
- Nessuna invariante ha un group Pest oggi: i test di modello del modulo richiedono un database di test migrato (debito dichiarato con «—»).
- Le decisioni dietro i contratti stanno in [../adr/](decisions-01.md).


---

## Fonte: `docs/contracts/reject-absence-request-action.md`

---
title: "Contratto — RejectAbsenceRequestAction"
type: contract
action: "Modules\Employee\Actions\RejectAbsenceRequestAction"
tags: [contract, action, assenze]
created: 2026-11-24
updated: 2026-11-24
---

# RejectAbsenceRequestAction

Sorgente: `app/Actions/RejectAbsenceRequestAction.php`. Chiamata dall'azione `reject` di
`app/Filament/Resources/AbsenceRequestResource/Tables/AbsenceRequestsTable.php`.

## Input

- `AbsenceRequest $request`, `$decidedByUserId` (`int|string`), `$decidedAt` facoltativo (default `now()`).

## Output

- La stessa `AbsenceRequest`, salvata.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| EMPLOYEE-ABSENCE-REJECT-INV-1 | Scrive insieme `status = AbsenceRequestStatusEnum::REJECTED->value`, `decided_by_user_id` e `decided_at`. | — |
| EMPLOYEE-ABSENCE-REJECT-INV-2 | `decided_at` è `$decidedAt` se dato, altrimenti l'istante della chiamata. | — |

## Effetti collaterali

- Update della riga in `absence_requests` con `forceFill()->save()` (ignora `$fillable`).

## Errori

- Errori del database si propagano.

## Non fa

- **Non controlla lo stato di partenza**: rifiuta anche una richiesta già decisa. Il vincolo "solo PENDING" sta solo nella
  `visible()` dell'azione della tabella; chi la chiama da altrove deve controllarlo.
- Non controlla l'autorizzazione: la tabella usa `->authorize('reject')` (policy).
- Non notifica il dipendente.
- Debito del chiamante: la tabella passa `(int) Auth::id()`, che tronca un id UUID (vedi
  [ADR](decisions-01.md)).
