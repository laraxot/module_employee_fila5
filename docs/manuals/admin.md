# Employee — personale unico — manuale admin

## Scopo

Gestire le persone della ditta in un unico modulo: dipendenti,
reparti, ruoli, timbrature, ore di lavoro, ferie e permessi. HR deve
diventare Employee: niente seconda anagrafica dipendenti.

## Accesso

Pannello admin Filament, con i permessi assegnati al tuo ruolo.
Superfici: Richieste di assenza (`AbsenceRequestResource`, gruppo
«Presenze e Assenze»), ore (`WorkHourResource`); pagine Dashboard,
`WorkHoursPage`; widget TimeClock, presenze, saldo ferie, richieste
in attesa.

## Operazioni

1. Controlla widget presenze e richieste in attesa in Dashboard.
2. Verifica le ore di lavoro in `WorkHoursPage` e correggi le
   anomalie (timbrature mancanti o errate) solo con motivo
   documentato e segnalazione del dipendente.
3. Esporta i dati ore per il consulente del lavoro quando serve:
   Employee non fa paghe né cedolini.
4. Per le richieste di assenza: oggi **non puoi decidere** —
   `AbsenceRequestPolicy::manage()` è riservata al super-admin.
   Sollecita il superadmin o chiedi l'aggiunta di un ruolo
   responsabile in policy; non aggirare la policy modificando lo
   stato a mano.

## Stato reale e limiti

- `AbsenceRequestPolicy`: il dipendente apre, vede e ritira solo le
  proprie richieste finché sono in attesa; decide solo il
  super-admin via `before()`.
- `WorkHourPolicy` è vuota (eredita `UserBasePolicy`): i permessi
  effettivi sulle ore vanno verificati prima del go-live — chi vede
  le ore di chi non è ancora garantito dalla policy del modulo.
- Anagrafica dipendenti/reparti/posizioni: modelli reali
  (`Employee`, `Department`, `Position`), ma nessuna Resource
  Filament dedicata tra le superfici verificate — da
  verificare/collegare, non descriverla come disponibile.
- Documenti dipendente, formazione e visite mediche: da fondere da
  HR, non ancora nel codice. File in **Media**, account e permessi
  in **User**, assegnazioni commessa in **WorkOrder**, avvisi in
  **Notify**.

## Errori frequenti

- Creare un secondo dipendente per la stessa persona invece di
  collegare l'account **User** esistente.
- Correggere ore senza motivo: l'export per il consulente diventa
  incontestabile solo se le correzioni sono tracciate (vedi
  **Activity**).
- Promettere approvazione ferie «dal capo squadra» finché la policy
  non prevede il ruolo responsabile.

## Screenshot

Nessuno screenshot reale presente in repo per questo modulo al
momento della stesura.

### Screenshot da catturare

Da catturare quando l'app gira con dati demo, nessun mockup:

- [ ] `employee-admin-dashboard.webp` — Dashboard admin con widget
  presenze e richieste in attesa (admin, dati demo)
- [ ] `employee-admin-work-hours.webp` — `WorkHoursPage` con ore
  squadra demo (admin)
- [ ] `employee-admin-absence-pending.webp` — elenco richieste di
  assenza in attesa (admin; le azioni Approva/Rifiuta compaiono solo
  al superadmin finché la policy non cambia)
