# Employee — personale unico — manuale superadmin

## Scopo

Gestire le persone della ditta in un unico modulo: dipendenti, reparti, ruoli, timbrature, ore di lavoro, ferie e permessi. Il superadmin garantisce permessi,
configurazione e confini del modulo.

## Operazioni

1. Decidi le richieste di assenza o assegna un ruolo responsabile in AbsenceRequestPolicy::manage().
2. Verifica WorkHourPolicy e permessi ore: chi vede le ore di chi.
3. HR deve diventare Employee: documenti, formazione e visite mediche si fondono qui, non in un secondo modulo.
4. Controlla widget e saldi ferie a inizio anno.

## Limiti e responsabilità

Il superadmin può tutto: ogni azione va fatta con motivo e, dove
possibile, lasciando traccia in Activity. Non usare il superadmin
per il lavoro quotidiano.

## Errori frequenti

- Permessi troppo larghi «per comodità».
- Moduli doppioni montati invece di fondere le funzioni nel
  mattoncino canonico.

## Screenshot


### Screenshot da catturare

Da catturare quando l'app gira con dati di esempio, nessun mockup:
- [ ] Dashboard dipendente con TimeClockWidget (utente normale)
- [ ] Creazione richiesta ferie (utente normale, tipi Ferie/Permesso/Malattia/Infortunio)
- [ ] Elenco richieste in attesa con Approva/Rifiuta (superadmin)
- [ ] WorkHoursPage con ore squadra (admin)
