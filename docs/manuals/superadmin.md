# Employee — personale unico — manuale superadmin

## Scopo

Gestire le persone della ditta in un unico modulo: dipendenti,
reparti, ruoli, timbrature, ore di lavoro, ferie e permessi. Il
superadmin garantisce permessi, configurazione e confini del modulo.

## Operazioni

1. Decidi le richieste di assenza (Approva/Rifiuta) — oggi sei
   l'unico che può, perché `AbsenceRequestPolicy::manage()` ritorna
   false per tutti tranne super-admin via `before()` — oppure
   aggiungi un ruolo responsabile in policy e verifica che veda solo
   la propria squadra.
2. Verifica `WorkHourPolicy` (oggi vuota, eredita `UserBasePolicy`) e
   i permessi ore: chi vede le ore di chi va garantito prima del
   go-live.
3. Difendi il confine: HR deve diventare Employee — documenti,
   formazione e visite mediche si fondono qui, non in un secondo
   modulo con una seconda anagrafica dipendenti. Finché la fusione
   non è fatta, dichiaralo: Employee non è ancora l'archivio
   completo del personale.
4. Controlla widget e saldi ferie a inizio anno; verifica che ogni
   dipendente sia collegato al suo account **User** e che non
   esistano doppioni persona.
5. Verifica/collega le superfici di gestione anagrafica
   dipendenti/reparti/posizioni: i modelli esistono, una Resource
   Filament dedicata non risulta tra le superfici verificate.

## Stato reale e da collegare

- Reale: dipendenti/reparti/posizioni (modelli), timbrature e ore
  con export, richieste di assenza con tipi/stati reali, widget
  personali e presenze.
- Da collegare: documenti/formazione/visite mediche da HR, ruolo
  responsabile assenze in policy, policy ore esplicita, Resource
  anagrafica da verificare.
- Confini: account/permessi in **User**, commesse in **WorkOrder**,
  file in **Media**, avvisi in **Notify**, paghe al consulente del
  lavoro (solo export ore).

## Limiti e responsabilità

Il superadmin può tutto: ogni azione va fatta con motivo e, dove
possibile, lasciando traccia in Activity. Non usare il superadmin per
il lavoro quotidiano — ma finché manca il ruolo responsabile, la
decisione sulle assenze è tua e non va lasciata in attesa.

## Errori frequenti

- Permessi ore troppo larghi «per comodità»: le ore dei colleghi
  sono dati personali.
- Modulo HR duplicato montato accanto a Employee invece di fondere.

## Screenshot

Nessuno screenshot reale presente in repo per questo modulo al
momento della stesura.

### Screenshot da catturare

- [ ] `employee-superadmin-absence-decide.webp` — elenco richieste in
  attesa con azioni Approva/Rifiuta visibili (superadmin, dati demo)
- [ ] Lista completa di cattura per ruolo nei manuali
  [utente](user.md) e [admin](admin.md).
