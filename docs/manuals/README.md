# Manuali Employee — personale unico

Scopo del modulo: gestire le persone della ditta in un unico modulo: dipendenti, reparti, ruoli, timbrature, ore di lavoro, ferie e permessi.

Superfici reali verificate nel codice: AbsenceRequestResource (Richieste di assenza), WorkHourResource (ore); pagine Dashboard, WorkHoursPage; widget TimeClock, presenze, saldo ferie, richieste in attesa.

## Tipi di utente che interagiscono davvero

| Tipo | Interagisce? | Perché |
|---|---|---|
| Utente normale | interagisce come dipendente | Il dipendente è l'utente normale di questo modulo: timbra, vede le proprie ore e chiede ferie/permessi. Vede solo i propri dati. |
| Admin | Sì, pannello Filament | Gestisce le risorse del modulo con permessi granulari |
| Superadmin | Sì | Permessi, configurazione, decisioni riservate e verifiche di confine |

## Manuali

- [Utente normale](user.md)
- [Admin](admin.md)
- [Superadmin](superadmin.md)

Gli screenshot sono solo reali: quelli esistenti sono referenziati,
gli altri sono elencati come da catturare in ogni manuale.
