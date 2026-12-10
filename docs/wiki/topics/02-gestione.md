---
title: "Topic 02-gestione"
type: digest
status: active
qmd: "digest ceiling 100 02-gestione"
---

# Topic 02-gestione

Sintesi automatica di 3 documenti (chiave `02-gestione`).

## 02 - Gestione Dipartimenti

_Fonte: `development/02-gestione-dipartimenti.md`_

# 02 - Gestione Dipartimenti

## Panoramica
I dipartimenti sono le unità organizzative dell'azienda. Ogni dipendente appartiene a un dipartimento e i dipartimenti possono avere una gerarchia (dipartimento padre/figlio). Questa funzionalità gestisce la struttura organizzativa dell'azienda.

## Cosa Fa
- Crea e gestisce i dipartimenti aziendali
- Permette una gerarchia di dipartimenti (es. IT → Sviluppo → Frontend)
- Assegna dipendenti ai dipartimenti
- Traccia il responsabile di ogni dipartimento
- Mostra statistiche per dipartimento
- Permette di disabilitare dipartimenti

## Passi per Implementare

### Passo 1: Creare il Modello Department

#### 1.1 Creare il file `app/Models/Department.php`
```php
<?php

declare(strict_types=1);

namespace Modules\Employee\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

## 02-gestione-presenze-assenze

_Fonte: `development/02-gestione-presenze-assenze.md`_



## 02. Gestione Presenze

_Fonte: `development/02-gestione-presenze.md`_

# 02. Gestione Presenze

## Cosa Fare
Creare un sistema per registrare quando i dipendenti entrano ed escono dal lavoro, calcolare le ore lavorate e gestire gli straordinari.

## Perché Serve
- Tenere traccia delle ore lavorate
- Calcolare automaticamente gli straordinari
- Generare report presenze per HR
- Gestire la timbratura virtuale e fisica
- Monitorare la produttività

## Passi da Seguire

### Passo 1: Creare il Modello Attendance

#### 1.1 Creare il file del modello
```
Percorso: Modules/Employee/app/Models/Attendance.php
```

#### 1.2 Scrivere il codice del modello
```php
<?php

namespace Modules\Employee\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;
