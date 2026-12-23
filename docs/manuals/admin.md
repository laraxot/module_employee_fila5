# Employee — personale unico — manuale admin

## Scopo

Gestire le persone della ditta in un unico modulo: dipendenti, reparti, ruoli, timbrature, ore di lavoro, ferie e permessi.

## Accesso

Pannello admin Filament, con i permessi assegnati al tuo ruolo.
Superfici: AbsenceRequestResource (Richieste di assenza), WorkHourResource (ore); pagine Dashboard, WorkHoursPage; widget TimeClock, presenze, saldo ferie, richieste in attesa.

## Operazioni

1. Controlla widget presenze e richieste in attesa in Dashboard.
2. Verifica ore di lavoro in WorkHoursPage e correggi anomalie con motivo.
3. Gestisci dipendenti, reparti e ruoli.
4. Le richieste di assenza si decidono con Approva/Rifiuta: oggi la policy manage() è riservata al super-admin, un ruolo responsabile va aggiunto in policy.

## Limiti

AbsenceRequestPolicy: il dipendente apre, vede e ritira solo le proprie richieste finché sono in attesa; manage() oggi ritorna false per tutti tranne super-admin via before(). WorkHourPolicy è vuota (eredita UserBasePolicy): verificare i permessi effettivi prima del go-live.

## Errori frequenti

- Creare doppioni invece di cercare prima.
- Usare il modulo per dati che appartengono a un altro mattoncino:
  rispetta i confini indicati nel README dei manuali.

## Screenshot


### Screenshot da catturare

Da catturare quando l'app gira con dati di esempio, nessun mockup:
- [ ] Dashboard dipendente con TimeClockWidget (utente normale)
- [ ] Creazione richiesta ferie (utente normale, tipi Ferie/Permesso/Malattia/Infortunio)
- [ ] Elenco richieste in attesa con Approva/Rifiuta (superadmin)
- [ ] WorkHoursPage con ore squadra (admin)
