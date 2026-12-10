---
title: "Topic 03-gestione"
type: digest
status: active
qmd: "digest ceiling 100 03-gestione"
---

# Topic 03-gestione

Sintesi automatica di 3 documenti (chiave `03-gestione`).

## 03 - Gestione Ferie e Permessi

_Fonte: `development/03-gestione-ferie-permessi.md`_

# 03 - Gestione Ferie e Permessi

## Panoramica
Sistema completo per la gestione delle richieste di ferie, permessi e assenze, con workflow di approvazione automatizzato e calcolo automatico dei giorni residui.

## Obiettivi
- Automatizzare completamente il processo di richiesta ferie/permessi
- Eliminare la gestione cartacea
- Fornire visibilità real-time sui giorni disponibili
- Implementare workflow di approvazione gerarchico
- Calcolare automaticamente banche ore e permessi ROL
- Integrare con sistema presenze per validazione automatica

## Funzionalità da Implementare

### 1. Richiesta Ferie Self-Service

#### 1.1 Form di Richiesta Interattivo
**Obiettivo**: Permettere ai dipendenti di richiedere ferie in autonomia

**Implementazione Step-by-Step**:

1. **Creare il Model LeaveRequest**
```php
// app/Models/LeaveRequest.php
class LeaveRequest extends Model
{
    protected $fillable = [
        'employee_id',
        'leave_type_id',

## 03. Gestione Ferie

_Fonte: `development/03-gestione-ferie.md`_

# 03. Gestione Ferie

## Cosa Fare
Creare un sistema per gestire le richieste di ferie e permessi dei dipendenti, con workflow di approvazione e calcolo automatico dei giorni disponibili.

## Perché Serve
- Gestire le richieste ferie in modo organizzato
- Calcolare automaticamente i giorni disponibili
- Workflow di approvazione per manager
- Evitare sovrapposizioni e conflitti
- Generare report ferie per HR

## Passi da Seguire

### Passo 1: Creare il Modello Leave

#### 1.1 Creare il file del modello
```
Percorso: Modules/Employee/app/Models/Leave.php
```

#### 1.2 Scrivere il codice del modello
```php
<?php

namespace Modules\Employee\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

## 03 - Gestione Posizioni

_Fonte: `development/03-gestione-posizioni.md`_

# 03 - Gestione Posizioni

## Panoramica
Le posizioni definiscono i ruoli lavorativi all'interno dell'azienda. Ogni dipendente ha una posizione che determina le sue responsabilità, requisiti e range salariale. Questa funzionalità gestisce la struttura dei ruoli aziendali.

## Cosa Fa
- Crea e gestisce le posizioni lavorative
- Definisce requisiti e responsabilità per ogni ruolo
- Stabilisce range salariali per posizione
- Assegna posizioni ai dipendenti
- Traccia competenze richieste
- Permette di disabilitare posizioni obsolete

## Passi per Implementare

### Passo 1: Creare il Modello Position

#### 1.1 Creare il file `app/Models/Position.php`
```php
<?php

declare(strict_types=1);

namespace Modules\Employee\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
