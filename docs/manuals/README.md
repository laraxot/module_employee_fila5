# Manuali Employee — personale unico

Scopo del modulo: gestire le persone della ditta in un unico modulo —
dipendenti, reparti, ruoli, timbrature, ore di lavoro, ferie e
permessi. È l'unico mattoncino del personale: non esiste un modulo HR
separato con una seconda anagrafica dipendenti, HR deve diventare
Employee.

## Stato reale (verificato nel codice)

- Modelli `Employee`, `Department`, `Position`: dipendenti, reparti e
  posizioni/ruoli.
- Ore e timbrature: `TimeEntry`, `TimeRecord`, `WorkHour`, con
  costruzione ore per intervallo, tabella settimanale, timeline,
  export dati ore e Action in `app/Actions/TimeTracking`.
- Assenze: `AbsenceRequest` con creazione, approvazione e rifiuto
  (`CreateAbsenceRequestAction`, `ApproveAbsenceRequestAction`,
  `RejectAbsenceRequestAction`). Tipi: Ferie, Permesso, Malattia,
  Infortunio. Stati: In attesa, Approvata, Rifiutata, con chi ha
  deciso e quando (da `lang/it/absence_request.php`).
- `GetCurrentEmployeeDataAction`: dati del dipendente corrente.
- Superfici Filament: Richieste di assenza
  (`AbsenceRequestResource`, gruppo «Presenze e Assenze»), ore
  (`WorkHourResource`); pagine Dashboard, `WorkHoursPage`; widget
  TimeClock, presenze, saldo ferie, richieste in attesa.
- Policy reali: `AbsenceRequestPolicy` — il dipendente apre, vede e
  ritira solo le proprie richieste finché sono in attesa; `manage()`
  oggi ritorna false per tutti tranne super-admin via `before()`.
  `WorkHourPolicy` è vuota (eredita `UserBasePolicy`).

## Pianificato / da collegare — non promettere

- **Documenti dipendente, formazione e visite mediche** (oggi in HR)
  sono da fondere qui: nel codice attuale non ci sono ancora quei
  modelli. Finché la fusione non è fatta, non dichiarare Employee
  come archivio completo del personale.
- **Ruolo responsabile assenze**: oggi decide solo il super-admin;
  un ruolo «responsabile» va aggiunto in policy prima di promettere
  l'approvazione da parte del capo squadra.
- Gestione anagrafica dipendenti/reparti/posizioni da pannello:
  modelli reali, ma nessuna Resource Filament dedicata risulta tra
  le superfici verificate — da verificare/collegare prima di
  descriverla come disponibile.
- Permessi ore effettivi (`WorkHourPolicy` vuota): verificare chi
  vede le ore di chi prima del go-live.

## Confini canonici

- Non è l'account di accesso: login e permessi stanno in **User**;
  Employee è la persona in ditta, collegata all'utente.
- Non gestisce la commessa: assegnazioni e avanzamento stanno in
  **WorkOrder**; Employee fornisce persone e ore.
- Non fa paghe e contributi: export ore per il consulente del
  lavoro, niente cedolini.
- Documenti del dipendente come file stanno in **Media** (con la
  firma); qui, quando fusi, significato e scadenze.
- Avvisi (richiesta approvata/rifiutata) partono dai canali
  **Notify**, non da Employee.

## Tipi di utente che interagiscono davvero

| Tipo | Interagisce? | Perché |
|---|---|---|
| Dipendente (utente normale) | Sì, sui propri dati | Timbra, vede le proprie ore e il saldo ferie, chiede ferie/permessi. Vede solo i propri dati. |
| Cliente finale | No | Non ha accesso al personale della ditta. |
| Admin | Sì, pannello Filament | Controlla presenze e ore con i permessi assegnati. Oggi **non** decide le assenze: `manage()` è riservata al super-admin. |
| Superadmin | Sì | Decide le assenze (finché manca il ruolo responsabile), permessi, configurazione e confini. |

## Manuali

- [Utente normale (dipendente)](user.md)
- [Admin](admin.md)
- [Superadmin](superadmin.md)

Gli screenshot sono solo reali: quelli esistenti sono referenziati,
gli altri sono elencati come da catturare in ogni manuale. Nessun
mockup.

## Ospite non loggato e cap docs

- [Ospite non loggato (guest)](guest.md)

Regola: `docs/` max 100 file `.md` ricorsivi e 10 sottocartelle ricorsive; guard `scripts/check-docs-cap.php` da eseguire prima di ogni push che tocca `docs/`.

## Prototipo manuals (28/12/2026)

File minimi obbligatori in `docs/manuals/`: `README.md` (indice),
`guest.md`, `user.md`, `admin.md`, `superadmin.md`,
`assets/README.md` (indice catture: reali esistenti citati + capture
list mancanti esatta). `commercialista.md` solo dove il ruolo è reale
(base e modulo Fabrino: `accountant_readonly`). Pagine argomento extra
solo se già reali in repo, linkate da questo indice, mai duplicati
`manuale-utente.md`/`user-manual.md`. Cap: `docs/` max 100 `.md`
ricorsivi e 10 sottocartelle ricorsive, guard
`scripts/check-docs-cap.sh`. Screenshot solo reali (app accesa, seed
sintetico dichiarato), nessun mockup presentato come reale.
