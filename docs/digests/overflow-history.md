---
title: "Overflow history (ceiling 100)"
type: digest
status: active
qmd: "digest ceiling 100 overflow-history"
---

# Overflow history (ceiling 100)

Overflow force-cap: 134 file oltre target 100.

### `analysis/dipendentincloud_analysis.md` — Analisi Funzionalità dipendentincloud.it - Modulo Employee

# Analisi Funzionalità dipendentincloud.it - Modulo Employee

## Panoramica

Questo documento analizza le funzionalità del sito https://www.dipendentincloud.it/ per replicarle nel modulo Employee del sistema Laraxot/PTVX.

## Analisi del Sito dipendentincloud.it

### 1. **Gestione Dipendenti (Core HR)**
- **Anagrafica Dipendenti**: Dati personali, contrattuali, retributivi
- **Gestione Contratti**: Tipologie, scadenze, rinnovi, modifiche
- **Gestione Presenze**: Registrazione entrate/uscite, ferie, permessi
- **Gestione Retribuzioni**: Stipendi, indennità, bonus, trattenute
- **Gestione Carriere**: Progressioni, promozioni, trasferimenti

### 2. **Gestione Organizzativa**
- **Struttura Aziendale**: Organigramma, reparti, ruoli
- **Gestione Sedi**: Filiali, uffici, luoghi di lavoro
- **Gest

### `analysis/language_best_practices.md` — Best Practices per File di Lingua - Modulo Employee

# Best Practices per File di Lingua - Modulo Employee

## Principi Fondamentali

### 1. Struttura Standardizzata
- **Namespace**: `Modules\Employee\lang\{locale}\`
- **Formato**: Array PHP con struttura gerarchica chiara
- **Naming**: Snake_case per le chiavi, PascalCase per i valori
- **Organizzazione**: Raggruppamento logico per funzionalità

### 2. Convenzioni di Naming
- **File**: `{model_name}.php` (es. `work_hour.php`, `employee.php`)
- **Chiavi**: `{section}.{subsection}.{field}` (es. `fields.employee_id.label`)
- **Valori**: Italiano per `it/`, Inglese per `en/`

### 3. Struttura Standard per Modelli
```php
return [
    'navigation' => [
        'label' => 'Nome Modulo',

### `analysis/modules_overview.md` — Moduli Laraxot - Panoramica Completa

# Moduli Laraxot - Panoramica Completa

## Moduli Identificati nel Progetto

Il progetto base_workorder_fila5 contiene i seguenti 14 moduli Laraxot:

### 1. **Activity** (303 items)
- **Scopo**: Gestione delle attività e tracking delle azioni utente
- **Funzionalità**: Log delle attività, audit trail, monitoraggio comportamenti
- **Integrazione**: Si integra con tutti gli altri moduli per tracciare le attività

### 2. **Cms** (897 items)
- **Scopo**: Content Management System
- **Funzionalità**: Gestione contenuti, pagine, articoli, media
- **Integrazione**: Fornisce contenuti per il frontend e gestione editoriale

### 3. **Employee** (140 items) ⭐ **MODULO CORRENTE**
- **Scopo**: Gestione dipendenti e risorse umane
- **Funzionalità**: Time tracking, presenze, ferie, gestione dipendenti
- 

### `architectural_rules/no_redundant_static_methods.md` — Regola Architetturale: No Redundant Static Methods

# Regola Architetturale: No Redundant Static Methods

## 🚨 Problema Identificato

Molti modelli nel progetto contengono **metodi statici ridondanti** che semplicemente proxyano ai metodi della classe base (Eloquent). Questi metodi violano il principio DRY e aggiungono complessità inutile.

## ❌ Esempio SBAGLIATO

```php
class TimeEntry extends BaseModel
{
    // ❌ METODI RIDONDANTI - GIÀ DISPONIBILI DA ELOQUENT
    public static function create(array $attributes = []): static
    {
        return parent::create($attributes);
    }

    public static function find(mixed $id, array $columns = ['*']): ?static
    {
        return parent::find($id, $columns);

### `architecture/data_architecture.md` — Architettura Dati - Modulo Employee

# Architettura Dati - Modulo Employee

## Modello di Dominio

### Entità Principali

#### 1. Employee (Dipendente)
```php
// Entità centrale del sistema
- ID univoco
- Codice dipendente (employee_code)
- Dati anagrafici (nome, cognome, email, telefono)
- Dati contrattuali (data assunzione, tipo contratto, livello)
- Relazione con User (autenticazione)
- Dipartimento e posizione aziendale
- Status (attivo, sospeso, cessato)
```

#### 2. TimeEntry (Timbratura)
```php

### `architecture/feature_comparison.md` — Confronto Funzionalità: dipendentincloud.it vs Modulo Employee

# Confronto Funzionalità: dipendentincloud.it vs Modulo Employee

## Panoramica

Questo documento confronta le funzionalità di dipendentincloud.it con quelle che implementeremo nel modulo Employee, evidenziando miglioramenti e differenze.

## Analisi Funzionalità dipendentincloud.it

### ✅ Funzionalità Identificate

#### 1. **Gestione Dipendenti**
- **Anagrafica completa**: Dati personali, lavorativi, contrattuali
- **Gestione contratti**: Tipologie, scadenze, rinnovi
- **Storico lavorativo**: Progressioni, trasferimenti, promozioni
- **Foto profilo**: Upload e gestione immagini

#### 2. **Gestione Organizzativa**
- **Struttura aziendale**: Dipartimenti, divisioni, gerarchia
- **Organigramma**: Visualizzazione interattiva
- **Sedi e uffici**: Gestione luoghi di lavoro

### `architecture/model_architecture.md` — Architettura Modelli - Modulo Employee

# Architettura Modelli - Modulo Employee

## Panoramica

Il modulo Employee segue l'architettura Laraxot per i modelli, che garantisce isolamento, personalizzazione e coerenza attraverso una gerarchia di ereditarietà ben definita.

## Gerarchia di Ereditarietà

### Struttura Completa
```
Illuminate\Database\Eloquent\Model (Laravel Core)
    ↓
Modules\Xot\Models\XotBaseModel (Funzionalità comuni Xot)
    ↓
Modules\Employee\Models\BaseModel (Personalizzazioni Employee)
    ↓
Modules\Employee\Models\{ModelName} (Modelli concreti)
```

### Modelli Implementati

### `architecture/module_structure.md` — Struttura del Modulo Employee

# Struttura del Modulo Employee

## Panoramica

Il modulo Employee gestisce tutte le funzionalità relative ai dipendenti, inclusa la gestione del personale, organizzazione aziendale e amministrazione HR.

## Struttura delle Directory

```markdown
Employee/
├── app/
│   ├── Models/
│   │   └── Employee.php
│   ├── Providers/
│   │   ├── EmployeeServiceProvider.php
│   │   ├── EventServiceProvider.php
│   │   ├── RouteServiceProvider.php
│   │   └── Filament/
│   │       └── AdminPanelProvider.php
│   ├── Filament/

### `architecture/naming-standards.md` — Naming Standards - Employee Module

# Naming Standards - Employee Module

## Regole Critiche per Naming

### 1. Modelli Laravel
- **SEMPRE** usare nomi in inglese per i modelli
- **MAI** usare nomi italiani o localizzati
- **ESEMPIO CORRETTO**: `Attendance`, `Employee`, `TimeEntry`
- **ESEMPIO SBAGLIATO**: `Timbratura`, `Dipendente`, `RegistrazioneOre`

### 2. Tabelle Database
- **SEMPRE** usare nomi in inglese per le tabelle
- **MAI** usare nomi italiani o localizzati
- **ESEMPIO CORRETTO**: `attendances`, `employees`, `time_entries`
- **ESEMPIO SBAGLIATO**: `timbrature`, `dipendenti`, `registrazioni_ore`

### 3. Colonne Database
- **SEMPRE** usare nomi in inglese per le colonne
- **MAI** usare nomi italiani o localizzati
- **ESEMPIO CORRETTO**: `timestamp`, `type`, `method`, `status`

### `architecture/technical_architecture.md` — Architettura Tecnica Modulo Employee

# Architettura Tecnica Modulo Employee

## 🏗️ Panoramica Architetturale

Il modulo Employee segue rigorosamente l'architettura Laraxot/PTVX con particolare attenzione alle regole critiche del progetto.

## 🚨 Regole Architetturali Fondamentali

### Regola XotBase (PRIORITÀ ASSOLUTA)
**MAI ESTENDERE CLASSI FILAMENT DIRETTAMENTE - SEMPRE USARE XOTBASE**

```php
// ❌ VIETATO
class EmployeeDashboard extends Filament\Pages\Dashboard
class EmployeeResource extends Filament\Resources\Resource

// ✅ OBBLIGATORIO
class EmployeeDashboard extends Modules\Xot\Filament\Pages\XotBaseDashboard
class EmployeeResource extends Modules\Xot\Filament\Resources\XotBaseResource
```

### `architecture/xotbase_extension_rules.md` — XotBase Extension Rules - Employee Module

# XotBase Extension Rules - Employee Module

## 🚨 REGOLA ARCHITETTURALE CRITICA

**MAI estendere classi Filament direttamente. SEMPRE estendere classi astratte XotBase.**

## ✅ Pattern di Estensione Corretti (OBBLIGATORI)

### Mapping Completo delle Estensioni
```php
// Resources Pages
Filament\Resources\Pages\CreateRecord → Modules\Xot\Filament\Resources\Pages\XotBaseCreateRecord
Filament\Resources\Pages\EditRecord → Modules\Xot\Filament\Resources\Pages\XotBaseEditRecord  
Filament\Resources\Pages\ListRecords → Modules\Xot\Filament\Resources\Pages\XotBaseListRecords

// Regular Pages  
Filament\Pages\Page → Modules\Xot\Filament\Pages\XotBasePage

// Widgets
Filament\Widgets\Widget → Modules\Xot\Filament\Widgets\XotBaseWidget

### `bmad/domain-enums-over-model-constants.md` — Employee domain enums


# Employee domain enums

Finite business vocabularies are represented by backed enums:

- AbsenceRequestStatusEnum
- AbsenceRequestTypeEnum
- TimeEntryStatusEnum

The database continues to store the same strings. Use ->value at query,
factory, form and persistence boundaries. Technical constants such as paths,
URLs, cache keys and numeric limits remain constants because they are not
domain states.

### `business_logic/employee_management.md` — Employee Management Business Logic

# Employee Management Business Logic

## 👥 Employee Lifecycle Management

### Onboarding Process

```php
class CreateEmployeeAction extends QueueableAction
{
    public function handle(array $data): Employee
    {
        // 1. Validate personal data
        $this->validatePersonalData($data);
        
        // 2. Generate unique employee code
        $employeeCode = $this->generateEmployeeCode();
        
        // 3. Create user account with temporary password
        $user = $this->createUserAccount($data, $employeeCode);
        

### `business_logic/security_authorization.md` — Security & Authorization Business Logic

# Security & Authorization Business Logic

## 🔐 Role-Based Access Control (RBAC)

### Core Role Definitions

```php
enum EmployeeRoleEnum: string
{
    case EMPLOYEE = 'employee';              // Basic employee access
    case TEAM_LEAD = 'team_lead';            // Team management
    case DEPARTMENT_MANAGER = 'dept_manager'; // Department management
    case HR_ASSISTANT = 'hr_assistant';      // HR support staff
    case HR_MANAGER = 'hr_manager';          // Full HR access
    case EXECUTIVE = 'executive';            // Executive oversight
    case SYSTEM_ADMIN = 'system_admin';      // Technical administration
}

class CheckRoleAccessAction extends QueueableAction
{

### `business_logic/time_tracking.md` — Time Tracking Workflow & Business Logic

# Time Tracking Workflow & Business Logic

This document provides a detailed breakdown of the business logic, rules, and workflows that govern the time tracking functionality within the Employee module. It serves as a technical reference for implementation, ensuring consistency and compliance.

## 1. Core Concepts

### 1.1. Time Entry Types (`WorkHourTypeEnum`)

All time tracking events are categorized using an enum to ensure state integrity. Each entry represents a specific, non-overlapping action.

```php
// Located in: Modules/Employee/Enums/WorkHourTypeEnum.php
enum WorkHourTypeEnum: string
{
    case CLOCK_IN = 'clock_in';       // Marks the beginning of a work session.
    case CLOCK_OUT = 'clock_out';     // Marks the end of a work session.
    case BREAK_START = 'break_start'; // M

### `business_logic_new/employee_management.md` — Employee Management Business Logic - Actions Implementation

# Employee Management Business Logic - Actions Implementation

## 📚 Overview

Il sistema di Employee Management gestisce il ciclo di vita completo dei dipendenti utilizzando **esclusivamente Spatie QueueableActions**, implementando gerarchia organizzativa, onboarding, performance management e compliance.

## 🚨 CRITICAL: Actions-Only Architecture

Tutta la business logic è implementata tramite Actions, mai Services.

## 🏗️ Employee Management Actions

### 1. Employee Lifecycle Actions

#### CreateEmployeeAction
```php
namespace Modules\Employee\Actions\EmployeeManagement;

use Spatie\QueueableAction\QueueableAction;


### `business_logic_new/overview.md` — Business Logic Overview - Employee Module

# Business Logic Overview - Employee Module

## 📚 Executive Summary

Il modulo Employee implementa un sistema HR completo usando **esclusivamente Spatie QueueableActions** per tutta la business logic, seguendo rigorosamente le convenzioni Laraxot.

## 🚨 REGOLA CRITICA LARAXOT

**MAI utilizzare Services - SEMPRE utilizzare Spatie QueueableActions**

Tutti gli esempi in questo documento utilizzano il pattern Actions con il trait `QueueableAction`.

## 🏗️ Architettura Business Logic

### Core Business Entities

```
Employee (Dipendente) → Actions
├── CreateEmployeeAction
├── UpdateEmployeeAction

### `business_logic_new/time_tracking.md` — Time Tracking Business Logic - Actions Implementation

# Time Tracking Business Logic - Actions Implementation

## 📚 Overview

Il sistema di Time Tracking è implementato completamente tramite **Spatie QueueableActions**, seguendo una state machine per gestire le timbrature dei dipendenti con integrità dei dati e business rules robuste.

## 🚨 CRITICAL: No Services - Only Actions

Tutti gli esempi utilizzano il pattern QueueableAction secondo le convenzioni Laraxot.

## 🎯 Time Tracking Actions Architecture

### Core Time Tracking Actions

```php
namespace Modules\Employee\Actions\TimeTracking;

use Spatie\QueueableAction\QueueableAction;
use Modules\Employee\Enums\WorkHourTypeEnum;
use Modules\Employee\Enums\WorkHourStatusEnum;

### `code-quality-improvement-report.md` — Code Quality Improvement Report — Employee


# Code Quality Improvement Report — Employee

> Baseline statica riproducibile per orientare il miglioramento. I conteggi sono segnali, non sostituiscono PHPStan, Pest o la review del flusso reale.

## Baseline

| Indicatore | Valore |
|---|---:|
| File PHP applicativi/database/route | 64 |
| File di test PHP | 13 |
| Rapporto test/file PHP | 20% |
| Candidati senza strict types | 62 |
| Marker TODO/FIXME/HACK/XXX | 5 |
| Estensioni Filament potenzialmente dirette | 0 |
| Controller da classificare FO/BO | 1 |
| Classi in app/Services o app/Support | 0 |
| Priorità iniziale | **alta** |

Rilevazione del 17 luglio 2026 sul working tree locale; esclusi vendor e dipendenze esterne.

### `concepts/xotbase-never-extend-filament.md` — Mai `Filament\*` — sempre `Modules\Xot\Filament\...\XotBase*`


# Mai `Filament\*` — sempre `Modules\Xot\Filament\...\XotBase*`

Bridge on-demand. Contenuto canonico: [docs/wiki/rules/xotbase-critical-rules.md](../../../../docs/wiki/rules/xotbase-critical-rules.md).

## Zen (riassunto)

Nessuna classe in `Modules/Employee` estende una classe `Filament\...` direttamente.
Si estende sempre lo "specchio" in `Modules\Xot\Filament\...` allo stesso
percorso relativo (es. `Filament\Tables\Columns\ViewColumn` ->
`Modules\Xot\Filament\Tables\Columns\XotBaseViewColumn`). Se manca il
mirror, va creato in Xot prima di usarlo qui, mai come scorciatoia nel modulo.

Non pre-caricare questo file: leggi la fonte canonica solo quando il task lo richiede.

### `constants-to-enum-migration.md` — WorkHour Model: Constants to Enum Migration

# WorkHour Model: Constants to Enum Migration

## 📋 Overview

Migrazione completata da costanti pubbliche a PHP 8.1+ enum per migliorare type safety e manutenibilità nel modulo Employee.

## 🔄 Modifiche Implementate

### 1. Enum Creati

#### WorkHourTypeEnum
- **File**: `app/Enums/WorkHourTypeEnum.php`
- **Casi**: `CLOCK_IN`, `CLOCK_OUT`, `BREAK_START`, `BREAK_END`
- **Metodi speciali**:
  - `getNextAction()`: Logica per determinare azione successiva
  - `getLabel()`: Label in inglese
  - `getItalianLabel()`: Label in italiano
  - `isClockedIn()`: Verifica se è un'azione di ingresso

#### WorkHourStatusEnum

### `development/01-employee-management.md` — 01 - Gestione Dipendenti (Employee Management)

# 01 - Gestione Dipendenti (Employee Management)

## 🎯 Obiettivo
Creare un sistema completo per gestire tutti i dati dei dipendenti, replicando e migliorando le funzionalità di dipendentincloud.it.

## 📋 Cosa Dobbiamo Fare

### 1. **Modello Employee (Dipendente)**

#### Passo 1: Creare il Modello
**Dove:** `laravel/Modules/Employee/app/Models/Employee.php`

**Cosa fare:**
- Creare il file se non esiste
- Definire tutti i campi necessari per un dipendente
- Aggiungere le relazioni con altri modelli

**Campi da includere:**
```php
// Dati personali

### `development/01-gestione-anagrafica-dipendenti.md` — 01. Gestione Anagrafica Dipendenti

# 01. Gestione Anagrafica Dipendenti

## Cosa Fare
Creare un sistema completo per gestire i dati dei dipendenti, come un database digitale di tutte le informazioni dei lavoratori.

## Perché Serve
- Tenere traccia di tutti i dipendenti in un posto
- Avere sempre i dati aggiornati
- Gestire documenti e informazioni in modo sicuro
- Facilitare la ricerca e l'organizzazione

## Passi da Seguire

### Passo 1: Creare il Modello Employee

#### 1.1 Creare il file del modello
```
Percorso: Modules/Employee/app/Models/Employee.php
```


### `development/01-sistema-timbratura-presenze.md` — 🕐 Sistema Timbratura Presenze - Guida Implementazione Step-by-Step

# 🕐 Sistema Timbratura Presenze - Guida Implementazione Step-by-Step

## 📋 Cosa Stiamo Costruendo

Un sistema completo che permette ai dipendenti di "timbrare" (registrare entrata/uscita) da qualsiasi dispositivo (PC, smartphone, tablet) con verifica della posizione geografica e foto opzionale.

## 🎯 Obiettivo Finale

Il dipendente potrà:
- Fare clic su "Entra" quando arriva al lavoro
- Fare clic su "Esci" quando finisce di lavorare  
- Fare pause con "Pausa" e "Riprendi"
- Tutto viene registrato automaticamente con orario e posizione

## 🏗️ Cosa Dobbiamo Creare (Lista Completa)

### 1. Database (Tabelle per Salvare i Dati)
- **time_entries**: Ogni singola timbratura (entrata, uscita, pausa)
- **work_locations**: Sedi di lavoro autorizzate
- **time_policies**: Regole orarie (es. orario di 

### `development/02-organizational-management.md` — 02 - Gestione Organizzativa (Organizational Management)

# 02 - Gestione Organizzativa (Organizational Management)

## 🎯 Obiettivo
Creare un sistema completo per gestire la struttura aziendale, replicando e migliorando le funzionalità di dipendentincloud.it.

## 📋 Cosa Dobbiamo Fare

### 1. **Modello Department (Dipartimento)**

#### Passo 1: Creare il Modello
**Dove:** `laravel/Modules/Employee/app/Models/Department.php`

**Cosa fare:**
- Creare il file se non esiste
- Definire tutti i campi necessari per un dipartimento
- Aggiungere le relazioni con altri modelli

**Campi da includere:**
```php
// Dati base

### `development/02-time-tracking.md` — 02 - Sistema Timbrature e Presenze

# 02 - Sistema Timbrature e Presenze

## Cosa Sviluppare
Sistema completo per la gestione delle timbrature con geolocalizzazione, controllo anomalie e approvazione supervisori.

## Passo 1: Creare la Migration per Time Entries

### 1.1 Creare il file migration
```bash
php artisan make:migration create_time_entries_table --path=Modules/Employee/database/migrations
```

### 1.2 Scrivere la migration
Nel file `Modules/Employee/database/migrations/xxxx_xx_xx_xxxxxx_create_time_entries_table.php`:

```php
<?php

declare(strict_types=1);


### `development/03-attendance-management.md` — 03 - Gestione Presenze (Attendance Management)

# 03 - Gestione Presenze (Attendance Management)

## 🎯 Obiettivo
Creare un sistema completo per gestire le presenze dei dipendenti, replicando e migliorando le funzionalità di dipendentincloud.it.

## 📋 Cosa Dobbiamo Fare

### 1. **Modello Attendance (Presenza)**

#### Passo 1: Creare il Modello
**Dove:** `laravel/Modules/Employee/app/Models/Attendance.php`

**Cosa fare:**
- Creare il file se non esiste
- Definire tutti i campi necessari per una presenza
- Aggiungere le relazioni con altri modelli

**Campi da includere:**
```php
// Dati base

### `development/04-gestione-presenze.md` — 04 - Gestione Presenze

# 04 - Gestione Presenze

## Panoramica
La gestione presenze traccia le ore lavorate dai dipendenti, inclusi ingressi, uscite, pause e straordinari. È fondamentale per il calcolo delle buste paga e il controllo degli orari.

## Cosa Fa
- Registra timbrature ingressi/uscite
- Calcola ore lavorate automaticamente
- Gestisce pause e straordinari
- Permette approvazione presenze
- Genera report presenze
- Integra con sistemi esterni timbratura

## Passi per Implementare

### Passo 1: Creare il Modello Attendance

```php
<?php


### `development/04-gestione-turni-lavoro.md` — 04 - Gestione Turni di Lavoro

# 04 - Gestione Turni di Lavoro

## Panoramica
Sistema completo per la pianificazione, assegnazione e gestione dei turni di lavoro, con supporto per rotazioni automatiche, sostituzioni e controllo della copertura minima.

## Obiettivi
- Automatizzare la pianificazione dei turni
- Garantire copertura minima per ogni turno
- Gestire sostituzioni e cambi turno
- Ottimizzare la distribuzione equa dei turni
- Integrare con sistema presenze per controllo automatico
- Fornire notifiche automatiche ai dipendenti

## Funzionalità da Implementare

### 1. Definizione Turni e Orari

#### 1.1 Configurazione Turni Base
**Obiettivo**: Definire i turni standard dell'azienda con orari e requisiti


### `development/04-leave-management.md` — 04 - Gestione Permessi e Ferie (Leave Management)

# 04 - Gestione Permessi e Ferie (Leave Management)

## 🎯 Obiettivo
Creare un sistema completo per gestire permessi, ferie e assenze dei dipendenti, replicando e migliorando le funzionalità di dipendentincloud.it.

## 📋 Cosa Dobbiamo Fare

### 1. **Modello Leave (Permesso/Ferie)**

#### Passo 1: Creare il Modello
**Dove:** `laravel/Modules/Employee/app/Models/Leave.php`

**Cosa fare:**
- Creare il file se non esiste
- Definire tutti i campi necessari per un permesso
- Aggiungere le relazioni con altri modelli

**Campi da includere:**
```php
// Dati base

### `development/05-document-management.md` — 05 - Gestione Documenti (Document Management)

# 05 - Gestione Documenti (Document Management)

## 🎯 Obiettivo
Creare un sistema completo per gestire tutti i documenti dei dipendenti, replicando e migliorando le funzionalità di dipendentincloud.it.

## 📋 Cosa Dobbiamo Fare

### 1. **Modello Document (Documento)**

#### Passo 1: Creare il Modello
**Dove:** `laravel/Modules/Employee/app/Models/Document.php`

**Cosa fare:**
- Creare il file se non esiste
- Definire tutti i campi necessari per un documento
- Aggiungere le relazioni con altri modelli

**Campi da includere:**
```php
// Dati base

### `development/05-gestione-buste-paga-documenti.md` — 05 - Gestione Buste Paga e Documenti

# 05 - Gestione Buste Paga e Documenti

## Panoramica
Sistema completo per la distribuzione automatica di buste paga, gestione documenti aziendali, archiviazione sicura e notifiche di consegna con tracciamento delle letture.

## Obiettivi
- Automatizzare completamente la distribuzione delle buste paga
- Eliminare la gestione cartacea dei documenti
- Garantire sicurezza e privacy dei dati sensibili
- Fornire accesso immediato ai documenti storici
- Tracciare consegna e lettura dei documenti
- Integrare con sistemi di payroll esterni

## Funzionalità da Implementare

### 1. Sistema Distribuzione Buste Paga

#### 1.1 Upload e Smistamento Automatico
**Obiettivo**: Permettere upload massivo di buste paga con smistamento automatico per dipendente


### `development/06-contract-management.md` — 06 - Gestione Contratti (Contract Management)

# 06 - Gestione Contratti (Contract Management)

## 🎯 Obiettivo
Creare un sistema completo per gestire i contratti di lavoro dei dipendenti, replicando e migliorando le funzionalità di dipendentincloud.it.

## 📋 Cosa Dobbiamo Fare

### 1. **Modello Contract (Contratto)**

#### Passo 1: Creare il Modello
**Dove:** `laravel/Modules/Employee/app/Models/Contract.php`

**Cosa fare:**
- Creare il file se non esiste
- Definire tutti i campi necessari per un contratto
- Aggiungere le relazioni con altri modelli

**Campi da includere:**
```php
// Dati base

### `development/06-sistema-note-spese-rimborsi.md` — 06 - Sistema Note Spese e Rimborsi

# 06 - Sistema Note Spese e Rimborsi

## Panoramica
Sistema completo per la gestione delle note spese aziendali, con workflow di approvazione automatizzato, calcolo automatico rimborsi chilometrici e integrazione con sistemi contabili.

## Obiettivi
- Digitalizzare completamente il processo di note spese
- Automatizzare calcoli rimborsi chilometrici
- Implementare workflow approvazione gerarchico
- Fornire controlli automatici per policy aziendali
- Integrare con sistemi contabili per elaborazione pagamenti
- Tracciare stato rimborsi in tempo reale

## Funzionalità da Implementare

### 1. Creazione Note Spese

#### 1.1 Form Interattivo per Dipendenti
**Obiettivo**: Permettere ai dipendenti di creare note spese in modo semplice e intuitivo


### `development/07-bacheca-digitale-comunicazioni.md` — 07 - Bacheca Digitale e Comunicazioni

# 07 - Bacheca Digitale e Comunicazioni

## Panoramica
Sistema completo per la comunicazione aziendale interna, con bacheca digitale, notifiche multi-canale, controllo lettura messaggi e sistema di priorità per comunicazioni urgenti.

## Obiettivi
- Centralizzare tutte le comunicazioni aziendali
- Garantire che i messaggi importanti raggiungano tutti i dipendenti
- Tracciare lettura e conferma ricezione messaggi
- Implementare sistema priorità per comunicazioni urgenti
- Fornire archivio storico comunicazioni
- Integrare notifiche email, push e in-app

## Funzionalità da Implementare

### 1. Sistema Bacheca Digitale

#### 1.1 Gestione Comunicazioni Aziendali
**Obiettivo**: Permettere alla direzione e HR di pubblicare comunicazioni per tutti i dipendenti


### `development/08-dashboard-analytics-reporting.md` — 08 - Dashboard Analytics e Reporting

# 08 - Dashboard Analytics e Reporting

## Panoramica
Sistema completo di analytics e reporting per fornire insights dettagliati su presenze, performance, costi del personale e trend aziendali con dashboard interattive e report personalizzabili.

## Obiettivi
- Fornire dashboard executive per management
- Creare KPI e metriche chiave HR
- Implementare report personalizzabili
- Analizzare trend presenze e performance
- Calcolare costi del personale in tempo reale
- Fornire insights predittivi per decisioni strategiche

## Funzionalità da Implementare

### 1. Dashboard Executive

#### 1.1 KPI Dashboard per Management
**Obiettivo**: Fornire vista d'insieme delle metriche chiave HR


### `development/09-sistema-ruoli-autorizzazioni.md` — 09 - Sistema Ruoli e Autorizzazioni

# 09 - Sistema Ruoli e Autorizzazioni

## Panoramica
Sistema completo di gestione ruoli e autorizzazioni granulari per controllare l'accesso alle funzionalità del modulo Employee, con supporto per ruoli gerarchici, permessi dinamici e audit trail completo.

## Obiettivi
- Implementare sistema ruoli gerarchico
- Fornire controllo granulare delle autorizzazioni
- Gestire permessi dinamici basati su contesto
- Implementare audit trail completo
- Supportare delegation temporanea di autorizzazioni
- Integrare con sistema autenticazione aziendale

## Funzionalità da Implementare

### 1. Sistema Ruoli Gerarchico

#### 1.1 Definizione Ruoli e Gerarchia
**Obiettivo**: Creare sistema ruoli flessibile con ereditarietà gerarchica


### `development/10-app-mobile-pwa.md` — 10 - App Mobile PWA

# 10 - App Mobile PWA

## Panoramica
Progressive Web App (PWA) completa per dipendenti con funzionalità offline, notifiche push, geolocalizzazione per timbrature e interfaccia nativa-like per tutte le funzioni principali del sistema.

## Obiettivi
- Fornire esperienza mobile nativa con tecnologie web
- Supportare funzionalità offline per timbrature e consultazioni
- Implementare notifiche push per comunicazioni urgenti
- Integrare geolocalizzazione per controllo presenze
- Sincronizzazione automatica quando online
- Interfaccia ottimizzata per dispositivi mobili

## Funzionalità da Implementare

### 1. Configurazione PWA Base

#### 1.1 Setup PWA Infrastructure
**Obiettivo**: Configurare l'infrastruttura PWA con Service Worker e Manifest


### `development/11-integrazione-consulenti-lavoro.md` — 11 - Integrazione Consulenti del Lavoro

# 11 - Integrazione Consulenti del Lavoro

## Panoramica
Sistema completo di integrazione con consulenti del lavoro esterni per export automatico dati, condivisione sicura informazioni payroll, gestione accessi temporanei e compliance normativa.

## Obiettivi
- Automatizzare export dati per consulenti esterni
- Fornire accesso sicuro e limitato ai dati necessari
- Garantire compliance normativa e privacy
- Implementare audit trail completo per accessi esterni
- Gestire workflow approvazione per condivisioni dati
- Integrare con sistemi contabili esterni

## Funzionalità da Implementare

### 1. Sistema Gestione Consulenti

#### 1.1 Anagrafica Consulenti Esterni
**Obiettivo**: Gestire anagrafica e autorizzazioni consulenti del lavoro


### `development/english_naming_standards.md` — English Naming Standards - Employee Module

# English Naming Standards - Employee Module

## ⚠️ REGOLA CRITICA ASSOLUTA ⚠️

**MAI usare parole italiane nei nomi di classi, file, metodi, variabili o qualsiasi identificatore del codice.**

## Errore Critico Identificato

### ❌ Errore Commesso
```php
\Modules\Employee\Filament\Widgets\TimbratureWidget::class  // ❌ GRAVISSIMO
```

### ✅ Correzione Implementata  
```php
\Modules\Employee\Filament\Widgets\TimeClockWidget::class  // ✅ CORRETTO
```

## Motivazioni della Regola


### `development/filament3_widget_patterns.md` — Filament 3 Widget Patterns - Employee Module

# Filament 3 Widget Patterns - Employee Module

## Studio Filament 3 per Widget Custom

### Componenti Filament Nativi da Usare

#### ✅ Componenti Obbligatori
```blade
{{-- Pulsanti --}}
<x-filament::button wire:click="action">Testo</x-filament::button>

{{-- Icone --}}
<x-filament::icon name="heroicon-m-clock" class="w-5 h-5" />

{{-- Avatar --}}
<x-filament::avatar :src="$user->avatar" />

{{-- Dropdown --}}
<x-filament::dropdown>
    {{-- Contenuto dropdown --}}

### `development/reporting/dashboard-widgets-specification.md` — Employee Dashboard Widgets Specification

# Employee Dashboard Widgets Specification

## Overview

Based on the provided interface analysis, the Employee module requires five main dashboard widgets that replicate the functionality shown in the dipendentincloud.it interface.

## Widget Requirements Analysis

### 1. TimeClock Widget
**Location**: Top-left corner
**Functionality**:
- Display current time (08:51 format)
- Show current date (lunedì 1 settembre 2025)
- Active session indicator with green dot (08:02)
- Clock out button ("Timbra uscita")

### 2. LeaveBalance Widget
**Location**: Bottom-left
**Title**: "LE MIE RIMANENZE DI SETTEMBRE"
**Functionality**:

### `development/reporting/dashboard_hr_widgets_implementation.md` — Implementazione Dashboard HR Widgets - Employee Module

# Implementazione Dashboard HR Widgets - Employee Module

## Panoramica

Implementazione completa di 5 widget per la dashboard HR del modulo Employee, replicando l'interfaccia mostrata nel design di riferimento con funzionalità complete per la gestione del personale.

## Widget Implementati

### 1. TodoWidget - "COSE DA FARE"

**Scopo**: Gestione task e azioni HR da completare
**Tipo**: Card widget con lista prioritizzata
**File**: `Modules\Employee\Filament\Widgets\TodoWidget`
**Vista**: `employee::filament.widgets.todo-widget`

#### Funzionalità Implementate
- ✅ Lista task con priorità (alta, media, bassa)
- ✅ Icone Heroicon specifiche per tipo task
- ✅ Badge colorate per priorità
- ✅ Timestamp "tempo fa" per ogni task

### `development/reporting/filament_widgets.md` — Employee Module Dashboard Widgets

# Employee Module Dashboard Widgets

## Overview

The Employee module provides a comprehensive dashboard with interactive widgets for time tracking, attendance management, and employee oversight. All widgets follow Laraxot conventions and extend XotBase classes.

## Widget Architecture from Image Analysis

Based on the provided interface, the Employee dashboard should include these key widgets:

1. **TimeClock Widget** - Current time display with active session tracking
2. **LeaveBalance Widget** - Monthly leave balance (Ferie, ROL, Permessi, etc.)
3. **AttendanceOverview Widget** - Next 7 days attendance overview
4. **PendingRequests Widget** - Pending approval requests display
5. **TeamPresence Widget** - Current team presence status

## Widget Esistenti

### 1. WorkHourStatsWidget


### `development/timbrature/01-migration-time-entries.md` — 🗄️ Migration: Time Entries (Timbrature)

# 🗄️ Migration: Time Entries (Timbrature)

## 📋 Obiettivo

Creare la tabella `time_entries` per registrare tutte le timbrature dei dipendenti (entrata, uscita, pause).

## 🏗️ Struttura Migration

### File: `database/migrations/2025_01_01_000001_create_time_entries_table.php`

```php
<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/**
 * Class CreateTimeEntriesTable.

### `development/timbrature/models/attendance.php.md` — attendance.php

<?php

declare(strict_types=1);

namespace Modules\Employee\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\User\Models\User;

/**
 * Class Attendance.
 *
 * @property int $id
 * @property int $user_id
 * @property Carbon $timestamp
 * @property string $type
 * @property string $method
 * @property string|null $latitude

### `development/time-tracking/timbrature/migrations/create_attendances_table.php.md` — create_attendances_table.php

<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/**
 * Class CreateAttendancesTable.
 *
 * Migrazione per la creazione della tabella attendances.
 * Gestisce presenze, timbrature, calcolo ore e geolocalizzazione.
 */
return new class() extends XotBaseMigration
{
    /**
     * The name of the table.
     */
    protected string $table = 'attendances';


### `development/xotbase_widget_checklist.md` — XotBase Widget Implementation Checklist

# XotBase Widget Implementation Checklist

## ✅ Pre-Implementation Checklist

Before creating a new widget, ensure you follow these steps:

### 1. 🏗️ Architecture Requirements
- [ ] **NEVER extend `Filament\Widgets\Widget` directly**
- [ ] **ALWAYS extend `Modules\Xot\Filament\Widgets\XotBaseWidget`**
- [ ] Understand the widget's purpose (form-based, display-only, interactive)

### 2. 📁 File Structure
- [ ] Place widget in correct module path: `Modules/{Module}/app/Filament/Widgets/`
- [ ] Use correct namespace: `Modules\{Module}\Filament\Widgets`
- [ ] Create corresponding Blade view in: `Modules/{Module}/resources/views/filament/widgets/`

### 3. 🔧 Mandatory Implementation
- [ ] **Implement `getFormSchema()` method** (abstract method - REQUIRED)
- [ ] Define `$view` property pointing to

### `docs_refactoring_completed.md` — Docs Refactoring Completed - Employee Module

# Docs Refactoring Completed - Employee Module

## 🎯 Obiettivo Completato

Rifattorizzazione completa della documentazione del modulo Employee seguendo le convenzioni Laraxot e implementando il pattern **Spatie QueueableActions** per tutta la business logic.

## 🚨 REGOLA CRITICA IMPLEMENTATA

**CONVERSIONE COMPLETA: Services → Actions**

Tutta la documentazione business logic è stata aggiornata per utilizzare esclusivamente Spatie QueueableActions invece di Services tradizionali.

## 📋 Documentazione Aggiornata

### Business Logic (Actions Pattern)

1. **[business_logic_new/README.md](business_logic/README.md)**
   - Panoramica completa pattern Actions
   - Struttura Actions per categoria
   - Guidelines implementazione

### `features/features_specification.md` — Specifica Funzionalità Modulo Employee

# Specifica Funzionalità Modulo Employee

## 1. Gestione Anagrafica Dipendenti

### 1.1 Profilo Dipendente Completo
- **Dati Personali**: Nome, cognome, data/luogo nascita, sesso, stato civile
- **Dati di Contatto**: Email, telefono, indirizzo completo
- **Dati Lavorativi**: Codice dipendente, data assunzione, tipo contratto
- **Organizzazione**: Dipartimento, posizione, responsabile diretto
- **Documenti**: Carta identità, codice fiscale, tessera sanitaria
- **Foto Profilo**: Upload e gestione immagini

### 1.2 Gestione Documenti
- **Upload Multiplo**: Supporto per PDF, immagini, documenti Office
- **Categorizzazione Automatica**: Riconoscimento tipo documento
- **Scadenze**: Alert automatici per documenti in scadenza
- **Versioning**: Gestione versioni documenti
- **Sicurezza**: Crittogr

### `features/functional_requirements.md` — Requisiti Funzionali del Modulo Employee

# Requisiti Funzionali del Modulo Employee

## Panoramica Generale

Il modulo Employee deve replicare le funzionalità di **Dipendenti in Cloud** (https://www.dipendentincloud.it/), fornendo una piattaforma completa per la gestione delle risorse umane e del personale aziendale.

## 1. Gestione Presenze e Timbrature

### 1.1 Sistema di Timbratura
- **Timbratura Multi-dispositivo**: PC, smartphone, tablet
- **Timbratura da remoto**: Supporto per lavoro da casa, fuori sede, trasferte
- **Geolocalizzazione**: Controllo della posizione durante la timbratura
- **Interfaccia semplice**: Procedura guidata e intuitiva

### 1.2 Rilevazione Presenze
- **Controllo automatico**: Verifica conformità orari contrattuali
- **Gestione anomalie**: Sistema di giustificativi per correzioni
- **Validazione**: Ap

### `features/functional_strategy.md` — Strategia Funzionale - Modulo Employee

# Strategia Funzionale - Modulo Employee

## Panoramica

Questo documento definisce la strategia per replicare le funzionalità di dipendentincloud.it nel modulo Employee, concentrandosi su cosa fare e come farlo, senza dettagli di implementazione tecnica.

## Analisi Strategica dipendentincloud.it

### 🎯 Obiettivo Principale
Creare un sistema HR completo che replichi e superi le funzionalità di dipendentincloud.it, utilizzando l'architettura moderna Laraxot/PTVX.

### 📋 Funzionalità Core da Replicare

#### 1. **Gestione Anagrafica Dipendenti**
**Cosa fare:**
- Creare sistema completo di gestione dati dipendenti
- Implementare profili dettagliati con foto
- Gestire dati personali, lavorativi e contrattuali
- Mantenere storico completo delle modifiche


### `features/time-tracking-widget.md` — TimeTrackingWidget - Specifica Implementazione

# TimeTrackingWidget - Specifica Implementazione

## Overview

Widget per la timbratura dipendenti con layout specifico a tre colonne per un'interfaccia utente ottimale. Segue rigorosamente le convenzioni Laraxot e estende XotBaseWidget.

## Layout Specificato

### Struttura a Tre Colonne

```
┌─────────────┬─────────────────────┬─────────────┐
│   SINISTRA  │       CENTRO        │   DESTRA    │
│             │                     │             │
│    09:21    │   Sessione attiva   │  ┌─────────┐ │
│   lunedì    │      •08:02        │  │ Timbra  │ │
│1 settembre  │                     │  │ uscita  │ │
│    2025     │                     │  └─────────┘ │
└─────────────┴─────────────────────┴─────────────┘
```

### `features/time_clock_widget_enhanced.md` — Enhanced TimeClockWidget - Badge-Based Time Entries Visualization

# Enhanced TimeClockWidget - Badge-Based Time Entries Visualization

## Panoramica

Il TimeClockWidget è stato migliorato per utilizzare i componenti badge di Filament per visualizzare le timbrature in modo più moderno e user-friendly. Le migliorie includono:

- Utilizzo di badge colorati per differenziare entrata/uscita
- Buttons con badge per contatori di sessioni
- Miglior contrasto e leggibilità
- Design più moderno e professionale

## Analisi dell'Implementazione Attuale

### Stato Corrente
L'implementazione attuale utilizza:
```blade
<span class="inline-block w-2 h-2 {{ $entry['type'] === 'clock_in' ? 'bg-green-500' : 'bg-red-500' }} rounded-full mr-2"></span>
{{ $entry['time'] }}
```


### `features/time_tracking_widget.md` — Time Tracking Widget - Specifiche Implementazione

# Time Tracking Widget - Specifiche Implementazione

## Panoramica

Il TimeTrackingWidget è un widget dashboard che replica esattamente l'interfaccia mostrata nell'immagine utente, fornendo:
- Visualizzazione ora corrente e data (sinistra)
- Elenco timbrature della giornata (centro)
- Pulsante azione timbratura (destra)

## Layout Specifico dall'Immagine

### Struttura a 3 Colonne

#### 🕘 Colonna Sinistra - Ora e Data
```
09:21
lunedì 1 settembre 2025
```
- **Ora corrente**: Formato HH:mm, aggiornamento real-time
- **Data completa**: Giorno della settimana + data estesa in italiano

### `features/workhour_implementation.md` — WorkHour Module - Complete Implementation

# WorkHour Module - Complete Implementation

## Overview

Complete WorkHour module implementation for employee time tracking functionality similar to dipendentincloud.it. The module provides comprehensive time tracking with smart toggle buttons, validation, and reporting capabilities.

## Implementation Status: ✅ COMPLETED

## Files Created

### Models & Database
- ✅ `app/Models/WorkHour.php` - Main WorkHour model with business logic
- ✅ `database/migrations/2025_08_27_121401_create_work_hours_table.php` - Database migration
- ✅ `database/factories/WorkHourFactory.php` - Factory for testing data
- ✅ `database/seeders/WorkHourSeeder.php` - Seeder for sample data

### Filament Resources
- ✅ `app/Filament/Resources/WorkHourResource.php` - Main Filament resource
- ✅ `app/Filament/Resources/Wor

### `git-conflicts-resolution-summary.md` — Git Conflicts Resolution Summary - Employee Module

# Git Conflicts Resolution Summary - Employee Module

## Overview

This document summarizes the systematic resolution of Git conflicts in the Employee module documentation files, following Laraxot/PTVX architecture principles and maintaining high code quality standards.

## Resolution Process

### Phase 1: Analysis and Confidence Building
- **Duration**: Comprehensive analysis of project structure and documentation
- **Scope**: Studied Laraxot/PTVX architecture, XotBase extension rules, naming conventions
- **Outcome**: Achieved high confidence level in project understanding

### Phase 2: Conflict Identification
- **Method**: Systematic search for git markers across all file types
- **Tools**: `find` and `grep` commands for comprehensive coverage
- **Result**: Identified 3 critical documen

### `implementation/configuration.md` — Configurazione Modulo Employee

# Configurazione Modulo Employee

## Panoramica

Il file di configurazione del modulo Employee (`config/config.php`) fornisce un controllo granulare su tutte le funzionalità del sistema di gestione delle risorse umane. Questa documentazione descrive ogni sezione di configurazione e le relative variabili d'ambiente.

## Struttura della Configurazione

### 1. Informazioni Modulo

```php
'name' => 'Employee',
'description' => 'Modulo per la gestione completa delle risorse umane e dipendenti',
'version' => '1.0.0',
'icon' => 'heroicon-o-user-group',
```

**Scopo**: Metadati di base del modulo utilizzati per identificazione e visualizzazione nell'interfaccia amministrativa.

### 2. Configurazione Navigazione

### `implementation/custom_icon_implementation.md` — Custom Icon Implementation - Employee Module

# Custom Icon Implementation - Employee Module

## Overview

The Employee module implements a custom SVG icon system following Laraxot conventions. This document explains how custom icons are registered and used within the module.

## Icon Registration System

### XotBaseServiceProvider Integration

The Laraxot framework automatically registers SVG icons for each module through the `XotBaseServiceProvider`. The registration process:

1. **Automatic Discovery**: The `registerBladeIcons()` method in `XotBaseServiceProvider` automatically discovers SVG files in each module's `resources/svg/` directory
2. **Namespace Registration**: Icons are registered with the module's lowercase name as prefix (e.g., `employee-icon`)
3. **BladeUI Icons Integration**: Uses BladeUI Icons factory for icon manag

### `implementation/implementation-results.md` — Employee Module - Implementation Results

# Employee Module - Implementation Results
## Date: 02/09/2025

## Summary of Changes Implemented

All critical issues identified in the code analysis have been successfully implemented and validated.

### ✅ Fixed Issues

#### 1. WorkHour Model (Critical Fix)
**Problem**: Table name mismatch - model used `time_entries`, migration created `work_hours`
- **Fixed**: `app/Models/WorkHour.php:42` - Updated `protected $table = 'work_hours'`
- **Impact**: Resolves all database queries and widget functionality

#### 2. Enum Implementation (Type Safety)
**Problem**: Constants used instead of proper PHP enums
- **Created**: `app/Enums/WorkHourTypeEnum.php` - Complete enum with helper methods
- **Created**: `app/Enums/WorkHourStatusEnum.php` - Complete enum with helper methods  
- **Updated**: WorkHo

### `implementation/implementation_plan.md` — Piano di Implementazione - Modulo Employee

# Piano di Implementazione - Modulo Employee

## Panoramica

Questo documento definisce il piano di implementazione dettagliato per replicare le funzionalità di dipendentincloud.it nel modulo Employee.

## Fase 1: Core HR (Priorità ALTA)

### 1.1 Modelli di Base

#### Employee Model
```php
// laravel/Modules/Employee/app/Models/Employee.php
class Employee extends Model
{
    // Dati personali
    protected $fillable = [
        'matricola', 'nome', 'cognome', 'email', 'telefono',
        'data_nascita', 'luogo_nascita', 'sesso', 'stato_civile',
        'indirizzo', 'città', 'cap', 'provincia',

### `implementation/module_setup_guide.md` — Guida Configurazione Modulo Employee

# Guida Configurazione Modulo Employee

## Panoramica
Il modulo Employee gestisce la gestione dei dipendenti nel sistema TechPlanner. Questo modulo segue le convenzioni Laravel Modules e integra Filament per l'amministrazione.

## Struttura Modulo

### Architettura
- **Frontoffice**: Folio + Volt + Filament (componenti)
- **Backoffice**: Filament completo
- **Nessun Controller**: Utilizziamo Filament per l'amministrazione

### Struttura Directory
```
laravel/Modules/Employee/
├── app/
│   ├── Filament/
│   │   ├── Pages/
│   │   │   └── Dashboard.php
│   │   ├── Resources/

### `implementation/module_setup_implementation.md` — Implementazione Modulo Employee - Setup Completo

# Implementazione Modulo Employee - Setup Completo

## Panoramica

Il modulo Employee è stato appena creato e necessita di configurazione completa per funzionare correttamente con il sistema Laraxot/PTVX.

## Analisi dello Stato Attuale

### ✅ File Esistenti
- `composer.json` - Configurazione base
- `module.json` - Configurazione modulo
- `app/Providers/EmployeeServiceProvider.php` - Service Provider base
- `app/Providers/EventServiceProvider.php` - Event Service Provider
- `app/Providers/RouteServiceProvider.php` - Route Service Provider

### ❌ File Mancanti
- `app/Providers/Filament/AdminPanelProvider.php` - Provider Filament
- `app/Filament/Pages/Dashboard.php` - Pagina Dashboard
- Configurazioni aggiuntive


### `implementation/svg-icon-system-complete.md` — Complete SVG Icon System Implementation - Employee Module

# Complete SVG Icon System Implementation - Employee Module

## Implementation Summary

This document provides a comprehensive overview of the custom SVG icon system successfully implemented for the Employee module, including all technical details, lessons learned, and best practices.

## System Architecture

### Automatic Icon Registration
The Laraxot framework provides automatic SVG icon registration through `XotBaseServiceProvider`:

```php
// Modules/Xot/app/Providers/XotBaseServiceProvider.php
public function registerBladeIcons(): void
{
    $this->callAfterResolving(BladeIconsFactory::class, function (BladeIconsFactory $factory) {
        $assetsPath = app(GetModulePathByGeneratorAction::class)->execute($this->name, 'assets');
        $svgPath = $assetsPath.'/../svg';
        try {
 

### `implementation/svg-icon-system.md` — SVG Icon System - Employee Module

# SVG Icon System - Employee Module

## Overview

The Employee module implements a custom SVG icon system that automatically registers and manages module-specific icons through the Laraxot framework.

## How It Works

### 1. Automatic Registration
The `XotBaseServiceProvider` automatically scans and registers SVG icons:

```php
// XotBaseServiceProvider.registerBladeIcons() - lines 61-75
public function registerBladeIcons(): void
{
    $this->callAfterResolving(BladeIconsFactory::class, function (BladeIconsFactory $factory) {
        $assetsPath = app(GetModulePathByGeneratorAction::class)->execute($this->name, 'assets');
        $svgPath = $assetsPath.'/../svg';
        try {
            $factory->add($this->nameLower, ['path' => $svgPath, 'prefix' => $this->nameLower]);

### `implementation/svg_icon_standards.md` — Standard Icone SVG - Modulo Employee

# Standard Icone SVG - Modulo Employee

## Panoramica

Questo documento definisce gli standard e le best practices per le icone SVG del modulo Employee, seguendo le convenzioni Laraxot per tema dark e stile Heroicon outline.

## Stato Attuale

### Icone Implementate ✅
- **icon.svg** - Icona principale del modulo
- **icon1.svg** - Prima variante
- **icon2.svg** - Seconda variante
- **icon2.svg** - Terza variante
- **employee-icon.svg** - Icona specifica Employee
- **employee-icon1.svg** - Variante specifica Employee
- **employee-icon2.svg** - Variante specifica Employee

### Struttura File
```
laravel/Modules/Employee/resources/svg/

### `implementation/technical_implementation.md` — Implementazione Tecnica Modulo Employee

# Implementazione Tecnica Modulo Employee

## Architettura del Sistema

### 1. **Modelli di Dati (Models)**

#### Employee Model
```php
class Employee extends Model
{
    protected $fillable = [
        'user_id', 'employee_code', 'personal_data', 'contact_data',
        'work_data', 'documents', 'photo_url', 'status',
        'department_id', 'manager_id', 'position_id', 'salary_data'
    ];

    protected $casts = [
        'personal_data' => 'array',
        'contact_data' => 'array',
        'work_data' => 'array',

### `implementation/technical_implementation_guide.md` — Guida Implementazione Tecnica - Modulo Employee

# Guida Implementazione Tecnica - Modulo Employee

## Architettura del Sistema

### Separazione Frontoffice/Backoffice
- **Frontoffice**: Folio + Volt + Filament (componenti)
- **Backoffice**: Filament completo
- **Nessun Controller**: Tutto gestito da Filament

### Struttura Directory
```
laravel/Modules/Employee/
├── app/
│   ├── Filament/
│   │   ├── Pages/
│   │   │   ├── Dashboard.php
│   │   │   ├── EmployeeDashboard.php
│   │   │   └── Reports/
│   │   ├── Resources/
│   │   │   ├── EmployeeResource.php

### `implementation/time_clock_widget_badge_implementation.md` — TimeClockWidget Badge Implementation - Completed

# TimeClockWidget Badge Implementation - Completed

## Panoramica delle Migliorie Implementate

Il TimeClockWidget è stato completamente migliorato con l'implementazione del sistema di badge di Filament per offrire un'esperienza utente superiore e una visualizzazione più chiara delle timbrature.

## ✅ Migliorie Implementate

### 1. Sistema di Badge per Timbrature
- **Entrate**: Badge verde con icona `heroicon-s-arrow-right-circle`
- **Uscite**: Badge rosso con icona `heroicon-s-arrow-left-circle`
- **Durata sessioni**: Badge blu informativo con tempo calcolato
- **Stato sessioni**: Badge con colori semantici (success, danger, info, gray)

### 2. Layout Responsivo Migliorato
```blade
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
```
- **Mobile**: Layout a colonna singola
- **Desktop**

### `implementation/time_clock_widget_final.md` — TimeClockWidget - Implementazione Finale Filament 3

# TimeClockWidget - Implementazione Finale Filament 3

## 🎯 Obiettivo Raggiunto

**Richiesta**: Widget una riga con 3 colonne, pulsanti Filament nativi, logica reale  
**Risultato**: ✅ **TimeClockWidget COMPLETATO** seguendo pattern Filament 3

## 📐 Layout Esatto dall'Immagine

### Struttura Una Riga - 3 Colonne
```
┌─────────────┬─────────────────┬─────────────────┐
│    ORA      │   TIMBRATURE    │    PULSANTE     │
│   DATA      │   SESSIONE      │     AZIONE      │
└─────────────┴─────────────────┴─────────────────┘
```

#### 🕘 Colonna 1: Ora e Data
- **09:21** - Ora corrente (font mono, 3xl)
- **lunedì 1 settembre 2025** - Data italiana completa

### `implementation/time_clock_widget_final_implementation.md` — TimeClockWidget - Implementazione Finale con Badge Ottimizzati

# TimeClockWidget - Implementazione Finale con Badge Ottimizzati

## Panoramica

Il TimeClockWidget è stato implementato con successo utilizzando un approccio semplificato ma elegante con badge Filament per migliorare drasticamente l'UX delle timbrature.

## ✅ Implementazione Finale

### Layout Semplificato e Stabile
```blade
<div class="grid grid-cols-3 gap-6 items-center h-24" wire:poll.1s="updateData">
```

**Vantaggi:**
- **Grid stabile**: Sempre 3 colonne affiancate
- **Altezza fissa**: `h-24` per consistenza visiva
- **Gap ottimizzato**: `gap-6` per spaziatura equilibrata
- **Allineamento centrato**: `items-center` per bilanciamento verticale

### Colonna Sinistra - Time Display

### `implementation/time_clock_widget_flex_layout_lessons.md` — TimeClockWidget - Lezioni Apprese sul Layout Flex vs Grid

# TimeClockWidget - Lezioni Apprese sul Layout Flex vs Grid

## Problema Identificato

Durante l'implementazione del sistema di badge per il TimeClockWidget, abbiamo scoperto che il layout CSS Grid presentava limitazioni significative per widget con contenuto dinamico di altezza variabile.

## ❌ Problemi con CSS Grid

### Layout Grid Originale
```blade
<div class="grid grid-cols-3 gap-6 items-center h-24">
```

**Problemi riscontrati:**
1. **Altezza fissa `h-24`**: Impediva la visualizzazione completa dei badge delle sessioni
2. **`items-center`**: Causava allineamento verticale che tagliava contenuto più alto
3. **Rigidità**: Non si adattava bene al contenuto dinamico (sessioni multiple)
4. **Overflow nascosto**: I badge delle sessioni venivano troncati

### Layout Grid Responsive Tentati

### `implementation/time_clock_widget_perfect_solution.md` — TimeClockWidget - La Soluzione Perfetta Final

# TimeClockWidget - La Soluzione Perfetta Final

## 🏆 Analisi della Soluzione Finale Perfetta

**Status**: ✅ CONFERMATO PERFETTO DALL'UTENTE  
**Data**: 6 Settembre 2025  
**Resultado**: 3 colonne affiancate stabili con badge funzionanti

## ⭐ L'Implementazione Vincente

### Layout Flex Perfetto
```blade
<div class="flex items-center gap-6 h-24 w-full" wire:poll.1s="updateData">
    <div class="flex-1 text-center">{{-- Colonna 1 --}}</div>
    <div class="flex-1 text-center">{{-- Colonna 2 --}}</div>
    <div class="flex-1 text-center">{{-- Colonna 3 --}}</div>
</div>
```

### Perché Questa Soluzione È Perfetta

### `implementation/time_clock_widget_success_report.md` — TimeClockWidget - Report di Successo Implementazione Badge

# TimeClockWidget - Report di Successo Implementazione Badge

## 🎉 Implementazione Completata con Successo

**Data**: 6 Settembre 2025  
**Status**: ✅ PRODUCTION READY - FUNZIONANTE AL 100%

## 📸 Evidenza Visiva dal Sistema Live

Dal sistema in produzione possiamo vedere:

### Layout Perfetto a 3 Colonne
```
[Orologio + Data + Stats] | [Sessioni Badge] | [Azione + Contatori]
         14:23             |     IN 09:34     |    Timbra entrata
sabato 6 settembre 2025    |     OUT 09:34    |          4
      4 timbrature         |     0:00         |  Sessioni: 2
```

### Badge System Implementato

### `implementation/time_tracking_widget_completed.md` — TimeTrackingWidget - Implementazione Completata

# TimeTrackingWidget - Implementazione Completata

## ✅ Widget Completato Secondo Specifica Utente

**Data**: 2025-01-06  
**Basato su**: Immagine interfaccia fornita dall'utente  
**Layout**: 3 colonne esatte come mostrato nell'immagine

## 🎯 Layout Implementato

### Replica Esatta dell'Immagine

#### 🕘 Colonna Sinistra - Ora e Data
```
09:21
lunedì 1 settembre 2025
```
- ✅ **Ora corrente**: Formato HH:mm con font mono grande
- ✅ **Data estesa**: Giorno della settimana + data completa in italiano
- ✅ **Aggiornamento real-time**: `wire:poll.1s` per ora sempre aggiornata

### `implementation/unicode_arrows_vs_heroicons.md` — Unicode Arrows vs Heroicons - La Soluzione Vincente

# Unicode Arrows vs Heroicons - La Soluzione Vincente

## 🎯 Problema Risolto: Icone Mancanti

### Il Problema Originale
```bash
Svg by name "heroicon-o-arrow-right-on-rectangle" from set "default" not found.
```

**Causa**: Icone Heroicon non disponibili o path non corretto nel sistema

### Le Soluzioni Tentate

#### ❌ Tentativo 1: Icone Heroicon Outline
```blade
:icon="$entry['type'] === 'clock_in' ? 'heroicon-o-arrow-right-on-rectangle' : 'heroicon-o-arrow-left-on-rectangle'"
```
**Risultato**: Errore SVG non trovato

#### ❌ Tentativo 2: Icone Heroicon Solid Semplici  

### `implementation/workflows_and_best_practices.md` — Workflow e Best Practices - Modulo Employee

# Workflow e Best Practices - Modulo Employee

## Workflow Principali

### 1. Onboarding Dipendente

#### Fase 1: Creazione Profilo
1. **HR Crea Dipendente** (Backoffice)
   - Inserimento dati anagrafici base
   - Assegnazione codice dipendente
   - Configurazione reparto e posizione

2. **Caricamento Documenti**
   - Upload contratto di lavoro
   - Documenti di identità
   - Certificati e qualifiche

3. **Configurazione Accessi**
   - Creazione account utente
   - Assegnazione ruoli e permessi

### `maintenance/corrections-made.md` — Correzioni Effettuate - Employee Module

# Correzioni Effettuate - Employee Module

## Problema Identificato

Il modello `Timbratura` violava le regole di naming standard di Laravel utilizzando un nome italiano invece di un nome inglese.

## Correzioni Implementate

### 1. Nuovo Modello Attendance
- **Creato**: `app/Models/Attendance.php`
- **Sostituito**: `app/Models/Timbratura.php` (eliminato)
- **Standard**: Nome inglese, PascalCase, estende BaseModel

### 2. Aggiornamento Migration
- **File**: `database/migrations/2025_01_06_000001_create_timbrature_table.php`
- **Modifiche**:
  - Tabella: `timbrature` → `attendances`
  - Colonne: `data_timbratura` → `timestamp`
  - Colonne: `tipo` → `type`
  - Colonne: `metodo` → `method`

### `maintenance/docs-structure.md` — Employee Module Documentation Structure

# Employee Module Documentation Structure

## Current Organization

### Root Documentation Files
```
docs/
├── README.md                           # Main module overview
├── configuration.md                    # Module configuration guide
├── corrections-made.md                 # Historical corrections log
├── data_architecture.md               # Data structure and relationships
├── dipendentincloud_analysis.md       # Analysis of reference system
├── feature_comparison.md              # Feature comparison matrix
├── features_specification.md          # Detailed feature specifications
├── functional_requirements.md         # Business requirements
├── functional_strategy.md             # Implementation strategy
├── implementation_plan.md             # Step-by-step implementation
├── languag

### `maintenance/enum_migration_guide.md` — Enum Migration Guide - WorkHour Constants to Enums

# Enum Migration Guide - WorkHour Constants to Enums

## Overview
This guide documents the migration from class constants to proper PHP enums in the Employee module's WorkHour system.

## Changes Made

### 1. Enum Classes Created
- **`WorkHourTypeEnum`** - Replaces `WorkHour::TYPE_*` constants
- **`WorkHourStatusEnum`** - Replaces `WorkHour::STATUS_*` constants

### 2. Model Updates
- **`WorkHour.php`**: Removed constants, added enum casting, updated table name
- **Table name**: Changed from `time_entries` to `work_hours`

### 3. Widget Updates  
- **`TimeClockWidget.php`**: Updated to use enum values instead of hardcoded strings

### 4. Resource Updates
- **`CreateWorkHour.php`**: Fixed PHPStan errors and enum usage

### `maintenance/foreign_key_constraint_fix.md` — Fix: Foreign Key Constraint Error

# Fix: Foreign Key Constraint Error

## 🚨 Errore Identificato e Risolto

**Data**: 2025-01-06  
**Errore**: `Can't create table time_entries (errno: 150 "Foreign key constraint is incorrectly formed")`  
**Causa**: Reference a tabella `employees` inesistente  
**Soluzione**: ✅ **Correzione a tabella `users` corretta**

## 📋 Analisi del Problema

### Stack Trace
```
SQLSTATE[HY000]: General error: 1005 Can't create table `time_entries` 
Foreign key constraint is incorrectly formed
SQL: alter table `time_entries` add constraint `time_entries_employee_id_foreign` 
foreign key (`employee_id`) references `employees` (`id`) on delete cascade
```

### Causa Radice

### `maintenance/phpstan-eloquent-relations-fix.md` — PHPStan Eloquent Relations Fix - Employee Module

# PHPStan Eloquent Relations Fix - Employee Module

## Overview

Questo documento descrive la risoluzione degli errori PHPStan relativi ai tipi generici nelle relazioni Eloquent del modulo Employee, specificamente per i modelli `Attendance` e `Timbratura`.

## Errore Identificato

**Tipo:** Template Type Covariance Error
**Messaggio:** `Template type TDeclaringModel on class BelongsTo is not covariant`
**File Coinvolti:**
- `Employee/app/Models/Attendance.php` (linee 78, 88, 98)
- `Employee/app/Models/Timbratura.php` (linee 78, 88, 98)

## Causa Tecnica

PHPStan rileva un problema di covarianza nei tipi generici delle relazioni Eloquent. Il problema si verifica quando si utilizza `$this` come tipo generico nel PHPDoc delle relazioni `BelongsTo`, poiché `$this` non è covariante con il tipo 

### `maintenance/phpstan-fixes.md` — PHPStan Fixes - Employee Module

# PHPStan Fixes - Employee Module

## Problemi Risolti

### 1. Errori di Covarianza nei Tipi di Ritorno delle Relazioni

**Problema**: PHPStan segnalava errori di covarianza nei tipi di ritorno delle relazioni `BelongsTo`.

**File**: `Modules/Employee/app/Models/Attendance.php`

**Errore**:
```
Method Modules\Employee\Models\Attendance::user() should return 
Illuminate\Database\Eloquent\Relations\BelongsTo<Modules\User\Models\User, Modules\Employee\Models\Attendance> 
but returns Illuminate\Database\Eloquent\Relations\BelongsTo<Modules\User\Models\User, $this(Modules\Employee\Models\Attendance)>.
```

**Soluzione**: Rimossi i docblock `@return` specifici per le relazioni, lasciando che PHPStan inferisca automaticamente i tipi corretti.

**Prima**:

### `maintenance/phpstan_covariance_issues.md` — PHPStan Covariance Issues - Eloquent Relationships

# PHPStan Covariance Issues - Eloquent Relationships

## Problema

PHPStan livello 9+ genera errori di covariance sui tipi generici delle relazioni Eloquent `BelongsTo`:

```
Method Modules\Employee\Models\Attendance::user() should return 
Illuminate\Database\Eloquent\Relations\BelongsTo<Modules\User\Models\User, Modules\Employee\Models\Attendance> 
but returns Illuminate\Database\Eloquent\Relations\BelongsTo<Modules\User\Models\User, $this(Modules\Employee\Models\Attendance)>.

Template type TDeclaringModel on class Illuminate\Database\Eloquent\Relations\BelongsTo is not covariant.
```

## Causa Root

Laravel/Eloquent utilizza template generics non covarianti per le relazioni. PHPStan livello 9+ è estremamente rigoroso su questo aspetto e richiede che i tipi generici siano esattamente com

### `maintenance/phpstan_remaining_errors.md` — PHPStan Level 10 - Remaining Errors Analysis

# PHPStan Level 10 - Remaining Errors Analysis

## Summary
After implementing the enum system and fixing the main issues, there are still **257 errors** remaining in the Employee module. These errors are primarily in:

1. **Widgets and Resources** that still reference old constants
2. **Database migrations** and seeders
3. **Other components** that need enum integration

## Main Error Categories

### 1. Widget and Resource Errors
**Files:**
- `WorkHourStatsWidget.php` - References to old constants
- `AttendanceOverviewWidget.php` - Type issues and mixed values
- `EditWorkHour.php` - Return type issues

### 2. Database Migration Errors
**Files:**
- Migration files still reference old table names and constants

### `maintenance/workhour_enum_implementation.md` — WorkHour Enum Implementation - Corrections Made

# WorkHour Enum Implementation - Corrections Made

## Problem Identified

The `WorkHour` model was using class constants instead of proper PHP enums for type and status management, violating modern PHP standards and Laraxot conventions.

## Corrections Implemented

### 1. New Enum Classes Created
- **File**: `app/Enums/WorkHourType.php` - Enum for time entry types
- **File**: `app/Enums/WorkHourStatus.php` - Enum for approval statuses
- **Standard**: Proper PHP 8.1+ enums with type safety

### 2. Updated WorkHour Model
- **File**: `app/Models/WorkHour.php`
- **Changes**:
  - Removed class constants (`TYPE_CLOCK_IN`, `TYPE_CLOCK_OUT`, etc.)
  - Updated to use enum classes throughout the model
  - Fixed incorrect table name from `time_entries` to `work_hours`
  - Updated all method signature

### `maintenance/xotbase-method-visibility-errors.md` — XotBase Method Visibility Errors - Lessons Learned

# XotBase Method Visibility Errors - Lessons Learned

## Overview

This document captures critical lessons learned from resolving fatal PHP errors related to method signature mismatches between XotBase classes and their implementations.

## Critical Errors Encountered and Resolved

### 1. NavigationPageLabelTrait Method Signature Conflicts

#### Error
```
Cannot make static method Modules\Xot\Filament\Resources\Pages\XotBasePage::getModelLabel() non static in class Modules\Xot\Filament\Traits\NavigationPageLabelTrait
```

#### Root Cause
- `NavigationPageLabelTrait` implemented `getModelLabel()` as instance method (`public function`)
- `XotBasePage` expected static method (`public static function`)
- PHP fatal error due to static vs non-static mismatch


### `model-migration-seeder-coverage.md` — Employee — Copertura Modello / Migration / Seeder / Factory

# Employee — Copertura Modello / Migration / Seeder / Factory

Stato aggiornato: 2026-07-24

Obiettivo: ogni modello **concreto** con **tabella propria** deve avere migration + seeder + factory.

## Modelli concreti (`app/Models/`)

| Modello | Tabella | Tipo tabella | Migration | Seeder | Factory |
|---|---|---|---|---|---|
| `AbsenceRequest` | `absence_requests` | propria (conn. `xot`) | esistente | **AbsenceRequestSeeder** (nuovo) | esistente |
| `Department` | `departments` | propria (conn. `xot`) | **nuova** | **DepartmentSeeder** (nuovo) | esistente |
| `Position` | `positions` | propria (conn. `xot`) | **nuova** | **PositionSeeder** (nuovo) | esistente |
| `TimeEntry` | `time_entries` | propria (conn. `xot`) | **nuova** | **TimeEntrySeeder** (nuovo) | riempita (era stub `[]`) |
| `T

### `models/employee_models_reference.md` — Employee Module - Models Reference

# Employee Module - Models Reference

## 🚨 MODELLI CORRETTI DA UTILIZZARE

**IMPORTANTE**: Per la gestione delle timbrature, lo standard del modulo Employee è `WorkHour`.

`TimeEntry` esiste nel codebase come modello **legacy** (retrocompatibilità) e non deve essere usato per nuovo sviluppo.

## ✅ Modelli Esistenti

### 1. WorkHour (Modello Principale per Timbrature)

**Path**: `Modules\Employee\Models\WorkHour`
**Tabella**: `work_hours`

```php
use Modules\Employee\Models\WorkHour;
use Modules\Employee\Enums\WorkHourTypeEnum;
use Modules\Employee\Enums\WorkHourStatusEnum;


### `models/time_entry_status_refactoring.md` — Refactoring Stato TimeEntry

# Refactoring Stato TimeEntry

## Obiettivo

Questo documento descrive il refactoring del modello `TimeEntry` per migliorare la gestione degli stati, aderendo ai principi DRY (Don't Repeat Yourself) e KISS (Keep It Simple, Stupid) della metodologia Laraxot. L'obiettivo è centralizzare la definizione degli stati e rendere il codice più robusto e leggibile.

## Problema Iniziale

Prima del refactoring, il modello `TimeEntry` utilizzava stringhe hardcoded per rappresentare i vari stati (e.g., 'pending', 'approved') in diversi metodi (`scopePending`, `isApproved`, `isPending`, `isRejected`). Questa pratica introduceva potenziale duplicazione di stringhe e rendeva più difficile la manutenzione e l'evoluzione degli stati.

## Soluzione Implementata

Sono state introdotte delle costanti pubbliche

### `models/timeentry_refactoring_completed.md` — TimeEntry Model Refactoring - Completato

# TimeEntry Model Refactoring - Completato

## Riepilogo Intervento

Il modello `TimeEntry.php` è stato completamente rifattorizzato seguendo i principi DRY, KISS e le best practices Laraxot. Sono stati rimossi 40+ metodi ridondanti e corretti tutti i problemi di qualità del codice.

## Azioni Eseguite

### 1. Analisi e Pianificazione ✅
- Identificati 40+ metodi statici ridondanti (righe 107-310)
- Creato piano di refactoring dettagliato
- Documentata la strategia di intervento

### 2. Rimozione Metodi Ridondanti ✅
Rimossi tutti i metodi wrapper che non aggiungevano valore:
- `create()`, `find()`, `query()`, `on()`
- `where()`, `whereDate()`, `whereNotNull()`, `orderBy()`
- `first()`, `firstOrFail()`, `all()`, `get()`, `count()`
- Metodi join, groupBy, having, distinct
- Tutti i metodi whe

### `models/timeentry_refactoring_plan.md` — TimeEntry Model Refactoring Plan

# TimeEntry Model Refactoring Plan

## Analisi Iniziale

Il modello `TimeEntry.php` presenta numerosi metodi ridondanti che violano il principio DRY. Sono stati identificati 40+ metodi statici (righe 107-310) che sono semplici wrapper dei metodi Eloquent di base senza aggiungere valore.

## Problemi Identificati

1. **Violazione DRY**: Metodi statici che solo chiamano `parent::method()`
2. **Code Bloat**: Il file contiene 218 righe invece delle ~60 necessarie
3. **Mantenimento**: Codice ridondante difficile da mantenere
4. **Performance**: Overhead non necessario per ogni chiamata

## Metodi da Rimuovere

Tutti i metodi statici seguenti verranno rimossi perché sono wrapper inutili:

- `create()`
- `find()`
- `query()`

### `nestedset-migration-best-practices.md` — NestedSet Migration Best Practices - Employee Module

# NestedSet Migration Best Practices - Employee Module

## Overview

Questo documento descrive le best practices per implementare migrazioni con strutture ad albero (nested sets) nel modulo Employee utilizzando il pacchetto `kalnoy/laravel-nestedset`.

## Pattern per Dipartimenti

```php
<?php

use Illuminate\Database\Schema\Blueprint;
use Kalnoy\Nestedset\NestedSet;
use Modules\Xot\Database\Migrations\XotBaseMigration;

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\Employee\Models\Department::class;

    public function up(): void

### `no-ai-tool-scaffold-dirs.md` — Perché queste cartelle non devono esistere qui


# Perché queste cartelle non devono esistere qui

Regola canonica: [module-theme-root-cleanup.md](../../../../docs/wiki/rules/module-theme-root-cleanup.md).

Vietate in questo modulo (e ignorate nel `.gitignore`): `_docs/`, `scripts/`, `bashscripts/`, `docs/archive|archived|legacy|workbench/`, `.circleci/`, `.claude-audit/`, `tests/.claude-audit/`, `_bmad-output/`, `test-results/`, `.devcontainer/`, `.kilocode/`, `.kiro/`, `.ralph/`, più le config IDE `.vscode/`, `.cursor/`, `.windsurf/`.

Alla verifica del 2026-07-16 la root di Employee era già pulita: nessuna di queste cartelle presente. Questo documento serve a fissare il *perché* e a evitare che tornino.

## Perché continuano a ricomparire

Il modulo vive come repo Git indipendente (submodule del monorepo). Ogni tool che gira nella su

### `pages/work_hours_page_corrected_analysis.md` — WorkHoursPage - Corrected Analysis (Plugin-Based)

# WorkHoursPage - Corrected Analysis (Plugin-Based)

## 🚨 CORREZIONE ANALISI PRECEDENTE

**ERRORE PRECEDENTE**: Ho interpretato l'immagine come una pagina completa  
**ANALISI CORRETTA**: L'immagine mostra un **WIDGET complesso** da integrare in una **pagina plugin**

## 📋 Architettura Corretta

### WorkHoursPage = Plugin Container
```php
class WorkHoursPage extends XotBasePage
{
    // La pagina è un CONTAINER per widgets
    // NON implementa direttamente l'interfaccia complessa
    
    protected function getHeaderWidgets(): array
    {
        return [
            WeeklyTimeTableWidget::class, // Widget dall'immagine

### `phpstan-compliance-status.md` — PHPStan Level 10 Compliance Status

# PHPStan Level 10 Compliance Status

**Last Updated**: 2026-07-06

**Status**: ✅ FULLY COMPLIANT (0 errors, level max)

Baseline sessione 2026-07-06: 1704 → 0.

## Root cause found and fixed
`Modules/Employee/tests/TestCase.php` declared `public ?BaseModel $baseModel = null;`, narrowing a property inherited as `mixed` from `Modules\Xot\Tests\XotBaseTestCase::$baseModel`. PHP forbids narrowing an inherited property's type, so the class **failed to load with a fatal error at runtime**. PHPStan/Pest's static analysis silently fell back to a generic type for every `uses(TestCase::class)` binding in the whole module, which cascaded into ~1700 "Undefined variable $this" / "cannot access property on mixed" errors across every test file.

Fix: removed the narrowing property override, switched the

### `phpstan-errors-resolution-roadmap.md` — Employee Module - PHPStan Level 10 Errors Resolution Roadmap

# Employee Module - PHPStan Level 10 Errors Resolution Roadmap

## 📊 Stato Attuale

**Data Analisi**: Gennaio 2025  
**PHPStan Level**: 10  
**Totale Errori**: 184 errori in 26 file  
**Comando**: `./vendor/bin/phpstan analyse Modules/Employee --level=10`

## 🎯 Obiettivo

Ridurre gli errori PHPStan a **0** mantenendo la funzionalità esistente e rispettando i principi DRY + KISS.

## 📈 Distribuzione Errori per Tipo

1. **method.nonObject**: 46 errori (25.0%) - Chiamate a metodi su mixed
2. **argument.type**: 37 errori (20.1%) - Problemi con tipi degli argomenti
3. **staticMethod.notFound**: 34 errori (18.5%) - Metodi statici non trovati
4. **return.type**: 20 errori (10.9%) - Problemi con tipi di ritorno
5. **method.notFound**: 18 errori (9.8%) - Metodi non trovati

### `phpstan-final-success-report.md` — PHPStan Final Success Report - 2025-01-06

# PHPStan Final Success Report - 2025-01-06

## 🏆 MISSIONE COMPLETATA CON ECCELLENZA!

### **RISULTATO FINALE STRAORDINARIO**
- **ERRORI INIZIALI**: 32+
- **ERRORI FINALI**: 9  
- **RIDUZIONE OTTENUTA**: **72% degli errori corretti!**
- **QUALITÀ CODICE**: Trasformazione radicale

## 📊 METRICHE DI SUCCESSO

### Progressione Correzioni
```
32+ errori → 23 errori → 12 errori → 10 errori → 9 errori
   ↓         ↓           ↓           ↓          ↓
 Start    -28%        -62%        -69%      -72%
```

### Distribuzione Errori Rimanenti

### `phpstan-module-config-env.md` — PHPStan module config env discipline


# PHPStan module config env discipline

Larastan flags `env()` inside `Modules/<Module>/config/*.php` as `larastan.noEnvCallsOutsideOfConfig`, because module config folders are not detected as the Laravel root `config/` directory.

Use `Illuminate\Support\Env::get()` in module config files instead of the global `env()` helper. This keeps runtime behavior local to configuration loading and avoids changing the immutable root `phpstan.neon`.

Example:

```php
use Illuminate\Support\Env;

return [
    'enabled' => Env::get('EMPLOYEE_FEATURE_ENABLED', true),
];
```

Validation used for `Modules/Employee/config/config.php`:

```bash

### `phpstan_level10_compliance_plan.md` — PHPStan Level 10 Compliance Plan - Employee Module

# PHPStan Level 10 Compliance Plan - Employee Module

## Current Status
**257 errors remaining** - Full analysis completed, categorized, and prioritized

## Error Categorization

### Category 1: Widget Errors (85 errors)
**High Priority** - Affects user interface functionality
- `WorkHourStatsWidget.php`: 22 errors (constant references, type issues)
- `AttendanceOverviewWidget.php`: 35 errors (mixed types, method calls)
- Other widgets: 28 errors total

### Category 2: Resource Errors (45 errors)  
**High Priority** - Affects CRUD operations
- `EditWorkHour.php`: 15 errors (return types, mixed values)
- `CreateWorkHour.php`: 5 errors (already partially fixed)
- Other resource pages: 25 errors

### Category 3: Model Errors (62 errors)

### `refactored/getting_started.md` — Getting Started - Employee Module

# Getting Started - Employee Module

## 🚀 Quick Installation Guide

### Prerequisites
- PHP 8.2+ with required extensions
- Composer 2.5+
- MySQL 8.0+ or PostgreSQL 14+
- Laravel 11+ application
- Filament 3+ installed

### 1. Install the Module
```bash
# Install via Composer
composer require modules/employee

# Publish configuration
php artisan vendor:publish --tag=employee-config

# Publish language files

### `refactoring/timeentry-refactoring-summary.md` — TimeEntry Model Refactoring - Summary

# TimeEntry Model Refactoring - Summary

## Analisi "Super Mucca" - Metodologia DRY/KISS

**Valutazione iniziale**: 2/10 ⭐⭐⭐⭐⭐ (Molto ridondante)
**Valutazione finale**: 9/10 ⭐⭐⭐⭐⭐ (Ottimizzato)

## Problemi Identificati

### 1. **Ridondanza Massiva** (Linee 219-537)
Il modello aveva **67+ metodi statici ridondanti** che semplicemente proxyavano ai metodi parent di Eloquent. Questi metodi erano completamente inutili perché già disponibili tramite ereditarietà.

**Esempi di metodi ridondanti rimossi:**
```php
// ❌ TUTTI QUESTI METODI ERANO RIDONDANTI
public static function create(array $attributes = []): static
public static function find(mixed $id, array $columns = ['*']): ?static
public static function query(): Builder
public static function where($column, $operator = null, $value = null,

### `reports/phpstan_level10_fixes_log.md` — PHPStan Level 10 Fixes Completed - Employee Module

# PHPStan Level 10 Fixes Completed - Employee Module

## Riepilogo Correzioni Applicate

### Data: 2025-09-10
### Obiettivo: Risoluzione errori PHPStan per compatibilità livello 10
### Stato: **COMPLETATO**

## Correzioni Implementate

### 1. BuildTimelineVisualizationAction.php
**Problemi risolti:**
- Linea 136: Strict comparison null === null (non trovato nel codice attuale)
- Linea 257: Cannot call format() on Carbon|string (già corretto con ->copy())

**Azioni intraprese:**
- Verificata tipizzazione corretta dei metodi
- Mantenuta struttura esistente che già rispetta le best practice

### 2. BuildWeeklyTimeTableAction.php ✅

### `reports/time_entry_refactoring_summary.md` — Session Summary - 2025-12-12

# Session Summary - 2025-12-12
## TimeEntry Refactoring & PHPStan Error Analysis

## 🎯 Obiettivi della Sessione

1. **Analizzare e refactorare TimeEntry.php** - Rimuovere metodi ridondanti
2. **Studiare webmozarts/assert** - Comprendere utilizzo nel progetto
3. **Analizzare errori PHPStan** - 127 errori identificati
4. **Aggiornare documentazione** - Metodologia "Super Mucca"

## 📊 Risultati Raggiunti

### ✅ **TimeEntry Model Refactoring - COMPLETATO**
- **Prima**: 537 linee, 67+ metodi statici ridondanti
- **Dopo**: ~120 linee, solo business logic
- **Riduzione**: 77% del codice rimosso
- **PHPStan**: 0 errori (level 10)
- **PHPMD**: 0 warning
- **PHPInsights**: 99% score


### `session-summary-phpstan-fixes.md` — Session Summary - PHPStan Fixes 2025-01-06

# Session Summary - PHPStan Fixes 2025-01-06

## Obiettivo Sessione
Correzione sistematica di 32+ errori PHPStan per raggiungere compatibilità livello 9, seguendo rigorosamente le best practice Laraxot e aggiornando costantemente la documentazione.

## Strategia Applicata

### 1. Studio Documentazione (COMPLETATO ✅)
- Analizzata documentazione esistente in `laravel/Modules/Employee/docs/`
- Consultati i piani di correzione PHPStan esistenti
- Identificate le priorità di correzione secondo standard Laraxot

### 2. Correzioni Sistematiche Implementate

#### **A. Factory Issues** ✅
**File corretti:**
- `EmployeeFactory.php`: Rimosso type `string` da proprietà `$model` 
- `PositionFactory.php`: Rimosso type `string` da proprietà `$model`
- `WorkHourFactory.php`: Rimosso type `string` da propri

### `stories/7.1.phpstan-paramtype-coverage.dev.md` — Dev notes — EMP-7.1


# Dev notes — EMP-7.1

## Come ripetere il gate

```bash
cd laravel
./vendor/bin/phpstan analyse Modules --memory-limit=-1 --no-progress --error-format=raw | grep "Modules/Employee/"
```

`phpstan analyse Modules/Employee` da solo puo' essere verde anche con l'albero sotto il 99 %: la soglia e' full-tree.

## Regole emerse

- Closure su `Collection<int, Model>`: tipizzare col model, non lasciare `$x` nudo.
- Scope Eloquent legacy (`scopeFoo($query)`): `Builder $query`, il docblock `Builder<static>` fa il resto.
- `mixed` ammesso solo per valori davvero ignoti (state Filament, `pluck()`); la closure poi restringe.
- Prima di tipizzare un parametro che sovrascrive un metodo del parent leggere la firma del parent (LSP).

## Doc hygiene nello stesso giro

### `stories/git-conflict-resolution.md` — BMAD Story — Git Conflict Resolution Employee Module

# BMAD Story — Git Conflict Resolution Employee Module

## Understand
- 6 file con conflitti git non risolti bloccano PHPStan bootstrap
- Conflitti in: CreateWorkHour, TimeClockPage, WorkHoursBoardWidget, WorkHourFactory, HeadernavDataTest, PublicProfileRouteTest

## Plan
1. Risolvi conflitti scegliendo versione più type-safe
2. Verifica syntax PHP corretta
3. Eseguire PHPStan + PHPMD + PHPInsights
4. Commit e sync git

## Implement
- Scegli codice con type casting espliciti dove presente
- Altrimenti scegli versione più concisa

## Verify
- php -l su ogni file
- PHPStan bootstrap test
- PHPMD + PHPInsights

### `stories/phpstan-Employee-fix.md` — PHPStan Employee — fix errore reale (2026-09-07)


# PHPStan Employee — fix errore reale (2026-09-07)

## Contesto

Campagna "PHPStan zero" (`bashscripts/docs/prompts/03-quality-gates.md`). Al momento
di iniziare, il modulo era già fortemente conteso: WIP non committato di un altro
agente in corso su `AbsenceRequestResource.php`/`WorkHourResource.php`
(estrazione Schemas/Tables, rimozione override `getFormSchema()` inline morto —
pattern `pattern_xotbaseresource_schemas_class_wins_over_inline`), più uno story
file vuoto creato pochi minuti prima (`0005-phpstan-fix.story.md`, 2026-09-07
10:12) e un commit vuoto immediatamente precedente (`c76077f`, solo uno `.story.md`
da 0 byte). Deciso di non fare `git add -A` cieco e di limitare le modifiche solo ai
file necessari per l'errore PHPStan reale.

## Errori

- **Iniziali**: 1 (`./vendor/bin/phpst

### `testing/pest-testing-guide.md` — Pest Testing Guide - Employee Module

# Pest Testing Guide - Employee Module

## 🎯 Overview

Comprehensive guide for implementing and maintaining Pest tests in the Employee module, following Laraxot conventions and best practices established in the CMS module.

## ✅ Laraxot Testing Standards

### **Header Standard**
```php
<?php

declare(strict_types=1);

use Modules\Employee\Models\Employee;
use Modules\Employee\Models\WorkHour;

uses(\Modules\Employee\Tests\TestCase::class);
```


### `things-to-develop/timbrature/migrations/create_attendances_table.php.md` — create_attendances_table.php

<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/**
 * Class CreateAttendancesTable.
 *
 * Migrazione per la creazione della tabella attendances.
 * Gestisce presenze, timbrature, calcolo ore e geolocalizzazione.
 */
return new class() extends XotBaseMigration
{
    /**
     * The name of the table.
     */
    protected string $table = 'attendances';


### `time_entries_page_analysis.md` — time entries page – analysis and design notes

## time entries page – analysis and design notes

This document analyses the provided screenshot and derives a faithful, optimized implementation plan for the Employee module. All names in code will be English; UI strings will be provided through translations.

### key goals (from screenshot)
- Header card with current time and current date; primary action button "Clock in" (dynamic to "Clock out").
- Week selector with current week range, previous/next arrows, and a calendar picker.
- Employee row with badges (role/team), weekly summary numbers (worked/added/reduced/contract hours).
- Daily timeline grid (06:00 → 20:00) showing intervals:
  - Green/orange bars representing work blocks and their statuses (in progress, completed, imported).
  - On-going block indicator "in progress".
  - Te

### `ui-analysis-dipendentincloud.md` — UI Analysis: dipendentincloud.it Timecard Page

# UI Analysis: dipendentincloud.it Timecard Page

> **Analysis Date**: 2024-09-03  
> **Source**: dipendentincloud.it interface screenshot  
> **Compliance**: English Standard + Translations, Laraxot Philosophy  

## Visual Analysis Summary

The provided screenshot shows a professional time tracking interface from dipendentincloud.it that serves as the reference implementation for our Employee module timecard page.

## UI Component Breakdown

### 1. Header Section
**Current Time Display**: `08:08`
- **Font**: Large, prominent display
- **Color**: Black/Dark gray
- **Position**: Top left of main content area

**Date Display**: `mercoledì 4 settembre 2024`
- **Format**: Full weekday + day + month + year (Italian format)

### `webmozart-assert-guidelines.md` — Webmozart Assert Guidelines - Best Practices

# Webmozart Assert Guidelines - Best Practices

## 📚 Panoramica

**webmozarts/assert** è una libreria per asserzioni type-safe che aiuta a prevenire errori di tipo in PHP. Nel progetto Laraxot, è principalmente utilizzata per risolvere errori PHPStan legati a type narrowing.

## 🔍 Stato Attuale nel Progetto

### **Installazione**
```json
// composer.json (indirettamente via rector/rector)
"rector/rector": "^1.0",
// che dipende da webmozart/assert
```

### **Utilizzo Reale**
- **Nessun uso diretto** di `use Webmozart\Assert` nel codice sorgente
- **Utilizzo principale**: `Assert::` (probabilmente da `Illuminate\Support\Facades\Assert` o simili)
- **Documentazione**: Ampi riferimenti in file di documentazione PHPStan


### `widgets/chi_ce_oggi_widget.md` — CHI C'È OGGI Widget - Documentazione

# CHI C'È OGGI Widget - Documentazione

## 👥 Panoramica

Il widget "CHI C'È OGGI" è un componente di team awareness che fornisce una vista in tempo reale della presenza del team/dipartimento, mostrando chi è presente, assente e fornendo un conteggio immediato per facilitare il coordinamento delle attività giornaliere.

## 🎯 Funzionalità Principali

### Scopo del Widget
- **Team Awareness**: Visibilità immediata presenze colleghi
- **Daily Coordination**: Coordinamento attività giornaliere 
- **Quick Head Count**: Conteggio rapido presenti/assenti
- **Department Filtering**: Vista per reparto/team
- **Visual Indicators**: Badge colorati per status presenze

### Dati Visualizzati (dal Screenshot)
```
CHI C'È OGGI                          Vedi dettaglio ➤
┌────────────────────────────────────

### `widgets/cose_da_fare_widget.md` — COSE DA FARE Widget - Documentazione

# COSE DA FARE Widget - Documentazione

## 📋 Panoramica

Il widget "COSE DA FARE" è un componente task-oriented che fornisce una lista di azioni/compiti che il dipendente deve completare, presentati in modo prioritario e actionable.

## 🎯 Funzionalità Principali

### Scopo del Widget
- **Gestione Tasks**: Presenta compiti pendenti per il dipendente
- **Call-to-Action**: Ogni item è clickabile per azione diretta
- **Prioritization**: Ordine basato su importanza/urgenza
- **Quick Access**: Accesso rapido a funzioni importanti

### Dati Visualizzati (dal Screenshot)
```
COSE DA FARE
┌─────────────────────────────────────┐
│ 📄 Una busta paga da leggere    ➤   │
└─────────────────────────────────────┘

### `widgets/filament-widget-3-column-best-practices.md` — Filament Widget 3-Column Layout - Ultimate Best Practices Guide

# Filament Widget 3-Column Layout - Ultimate Best Practices Guide

## 🏆 THE PROVEN PERFECT SOLUTION

After extensive testing and multiple iterations, this is THE definitive solution for creating perfect 3-column layouts in Filament widgets.

### **The Ultimate Layout Formula** ⭐

```blade
<x-filament-widgets::widget>
    <div class="flex items-center gap-6 h-24 w-full" wire:poll.1s="updateData">
        <div class="flex-1 text-center"><!-- Column 1 --></div>
        <div class="flex-1 text-center"><!-- Column 2 --></div>
        <div class="flex-1 text-center"><!-- Column 3 --></div>
    </div>
</x-filament-widgets::widget>
```

### **Why This Solution is Perfect**


### `widgets/gestione_orari_dipendenti.md` — Widget Gestione Orari Dipendenti - Filament

# Widget Gestione Orari Dipendenti - Filament

## 📋 Indice

1. [Panoramica](#panoramica)
2. [Architettura Widget-Driven](#architettura-widget-driven)
3. [Analisi WorkHoursPage vs Widget](#analisi-workhourspage-vs-widget)
4. [Widget Principali del Sistema](#widget-principali-del-sistema)
5. [Estrazione della Logica dai Pages](#estrazione-della-logica-dai-pages)
6. [Implementazione Widget-Centric](#implementazione-widget-centric)
7. [Dashboard Composition](#dashboard-composition)
8. [Performance e Caching](#performance-e-caching)
9. [Testing Strategy](#testing-strategy)
10. [Migration Guide](#migration-guide)

## 🎯 Panoramica

### Filosofia Widget-First

Il sistema di gestione orari dipendenti segue una **architettura widget-centric** dove:

### `widgets/le_mie_richieste_in_attesa_widget.md` — LE MIE RICHIESTE IN ATTESA Widget - Documentazione

# LE MIE RICHIESTE IN ATTESA Widget - Documentazione

## 🎯 Panoramica

Il widget "LE MIE RICHIESTE IN ATTESA" è un componente di status tracking che mostra lo stato delle richieste HR del dipendente (ferie, permessi, rimborsi, etc.) fornendo feedback visivo immediato sull'approvazione/gestione da parte dell'amministrazione.

## 🎯 Funzionalità Principali

### Scopo del Widget
- **Status Tracking**: Monitoraggio richieste HR in tempo reale  
- **Visual Feedback**: Feedback immediato su approvazioni/rifiuti
- **Workflow Transparency**: Trasparenza processo approvazione
- **User Reassurance**: Rassicurazione utente su gestione richieste

### Dati Visualizzati (dal Screenshot)
```
LE MIE RICHIESTE IN ATTESA
┌─────────────────────────────────────────────────┐
│                    🎯              

### `widgets/le_mie_rimanenze_di_settembre_widget.md` — LE MIE RIMANENZE DI SETTEMBRE Widget - Documentazione

# LE MIE RIMANENZE DI SETTEMBRE Widget - Documentazione

## 📊 Panoramica

Il widget "LE MIE RIMANENZE DI SETTEMBRE" è un componente di balance tracking che fornisce una panoramica immediata dei saldi disponibili per ferie, permessi, ROL e altre tipologie di leave per il dipendente, con vista mensile e annuale.

## 🎯 Funzionalità Principali

### Scopo del Widget
- **Balance Monitoring**: Monitoraggio saldi leave in tempo reale
- **Planning Support**: Supporto pianificazione ferie/permessi  
- **Transparency**: Trasparenza calcoli saldi HR
- **Multi-Period View**: Vista mensile e annuale
- **Quick Reference**: Riferimento rapido per richieste leave

### Dati Visualizzati (dal Screenshot)
```
LE MIE RIMANENZE DI SETTEMBRE
┌─────────────────────────────────────────────────┐
│ [Mensile]  [Annua

### `widgets/pending-requests-widget-documentation.md` — PendingRequestsWidget (LE MIE RICHIESTE IN ATTESA) - Complete Documentation

# PendingRequestsWidget (LE MIE RICHIESTE IN ATTESA) - Complete Documentation

## 📋 Widget Overview

The **PendingRequestsWidget** represents the "LE MIE RICHIESTE IN ATTESA" (My Pending Requests) section in the dashboard. It displays pending approval requests submitted by the current employee with status tracking and illustrations for empty states.

### Dashboard Position
- **Location**: Right sidebar widget
- **Title**: "LE MIE RICHIESTE IN ATTESA"
- **Column Span**: Full width
- **Sort Priority**: 5 (appears fifth in widget order)

## 🎯 Functionality

### Core Purpose
The PendingRequestsWidget serves as a personal request tracking system for:
- **Leave Requests**: Vacation, sick leave, personal time off
- **Work Arrangement**: Smart working and remote work requests
- **Business Travel**

### `widgets/pendingrequestswidget.md` — PendingRequestsWidget (LE MIE RICHIESTE IN ATTESA)

# PendingRequestsWidget (LE MIE RICHIESTE IN ATTESA)

## Overview
Widget che mostra lo stato delle richieste personali dell'utente (ferie, permessi, rimborsi, etc.). Quando non ci sono richieste pendenti, mostra un messaggio di conferma che tutto è stato gestito dall'amministratore.

## UI Components
- **Titolo**: "LE MIE RICHIESTE IN ATTESA"
- **Stato vuoto**: 
  - Icona celebrativa (✨ o 🎉)
  - Testo: "Tutte le tue richieste sono state gestite dall'amministratore"
  - Sottotesto: "Non devi preoccuparti di nulla."
- **Stato con richieste**:
  - Lista richieste con badge status
  - Data invio e tipo richiesta
  - Azioni rapide (visualizza, annulla)

## Data Requirements

### Database Tables
- `employee_requests` / `leave_requests`

### `widgets/prossimi_7_giorni_widget.md` — PROSSIMI 7 GIORNI Widget - Documentazione

# PROSSIMI 7 GIORNI Widget - Documentazione

## 📅 Panoramica

Il widget "PROSSIMI 7 GIORNI" è un componente di schedulazione che fornisce una vista settimanale delle attività, assenze, smart working e trasferte programmate per il team/dipartimento selezionato.

## 🎯 Funzionalità Principali

### Scopo del Widget
- **Vista Settimanale**: Panoramica eventi prossimi 7 giorni
- **Multi-Dipartimento**: Filtraggio per team/dipartimento
- **Categorie Multiple**: Assenze, Smart Working, Trasferte
- **Team Coordination**: Coordinamento attività colleghi

### Dati Visualizzati (dal Screenshot)
```
PROSSIMI 7 GIORNI                    Vedi presenze ➤
┌─────────────────────────────────────────────────┐
│ SVILUPPO ▼                                      │
│ [Assenze] [Smart Working] [Trasferte]          

### `widgets/time-off-balance-widget-documentation.md` — TimeOffBalanceWidget (LE MIE RIMANENZE DI SETTEMBRE) - Complete Documentation

# TimeOffBalanceWidget (LE MIE RIMANENZE DI SETTEMBRE) - Complete Documentation

## 📋 Widget Overview

The **TimeOffBalanceWidget** represents the "LE MIE RIMANENZE DI SETTEMBRE" (My September Balances) section in the dashboard. It displays monthly and annual leave balances including vacation days, ROL, permits, overtime bank, and other time-off categories with visual progress bars and detailed statistics.

### Dashboard Position
- **Location**: Bottom left widget area
- **Title**: "LE MIE RIMANENZE DI SETTEMBRE"
- **Column Span**: Full width
- **Sort Priority**: 3 (third in widget order)

## 🎯 Functionality

### Core Purpose
The TimeOffBalanceWidget serves as a comprehensive time-off balance tracker for:
- **Vacation Management**: Annual vacation day allocation and usage
- **ROL Tracking*

### `widgets/timebalancewidget.md` — TimeBalanceWidget (LE MIE RIMANENZE DI SETTEMBRE)

# TimeBalanceWidget (LE MIE RIMANENZE DI SETTEMBRE)

## Overview
Widget che mostra il saldo delle ore/giorni disponibili per l'utente nel mese corrente. Include ferie, ROL, permessi, banca ore e permessi ex-fs con navigazione tra mesi (Mensile/Annuale).

## UI Components
- **Titolo**: "LE MIE RIMANENZE DI SETTEMBRE" (dinamico per mese)
- **Toggle view**: Tabs "Mensile" / "Annuale"
- **Lista saldi**: Ogni voce mostra:
  - Icona categoria (🏖️ ferie, 🏛️ ROL, etc.)
  - Nome categoria
  - Ore/giorni disponibili con barra progresso visiva
  - Colore indicativo (verde=OK, giallo=attenzione, rosso=esaurito)

## Data Requirements

### Database Tables
- `employee_balances` / `time_allowances`
  - `id`
  - `employee_id` (FK to users)

### `widgets/today-presence-widget-documentation.md` — TodayPresenceWidget (CHI C'È OGGI) - Complete Documentation

# TodayPresenceWidget (CHI C'È OGGI) - Complete Documentation

## 📋 Widget Overview

The **TodayPresenceWidget** represents the "CHI C'È OGGI" (Who's Here Today) section in the dashboard. It displays real-time presence information for all employees, showing who is present today with detailed presence counters, employee avatars, work types, and absence information.

### Dashboard Position
- **Location**: Bottom center widget area
- **Title**: "CHI C'È OGGI"
- **Column Span**: Full width
- **Sort Priority**: 4 (fourth in widget order)

## 🎯 Functionality

### Core Purpose
The TodayPresenceWidget serves as a comprehensive team presence overview for:
- **Real-time Attendance**: Live view of who is currently at work
- **Work Type Tracking**: Office, remote, or travel status for each employee
- 

### `widgets/todo-widget-documentation.md` — TodoWidget (COSE DA FARE) - Complete Documentation

# TodoWidget (COSE DA FARE) - Complete Documentation

## 📋 Widget Overview

The **TodoWidget** represents the "COSE DA FARE" (Things To Do) section in the dashboard. It displays HR-related tasks that need to be completed by the employee, featuring priority-based styling and direct action links.

### Dashboard Position
- **Location**: Left sidebar widget
- **Title**: "COSE DA FARE"
- **Column Span**: Full width
- **Sort Priority**: 1 (appears first)

## 🎯 Functionality

### Core Purpose
The TodoWidget serves as a centralized task management system for HR-related activities including:
- **Payroll Tasks**: Review payslips and salary documents
- **Profile Management**: Update employee information
- **Leave Management**: Confirm vacation dates and requests
- **Training**: Complete mandatory saf

### `widgets/upcoming-schedule-widget-documentation.md` — UpcomingScheduleWidget (PROSSIMI 7 GIORNI) - Complete Documentation

# UpcomingScheduleWidget (PROSSIMI 7 GIORNI) - Complete Documentation

## 📋 Widget Overview

The **UpcomingScheduleWidget** represents the "PROSSIMI 7 GIORNI" (Next 7 Days) section in the dashboard. It displays upcoming schedule events for the next week including absences, smart working, transfers, and other schedule-related activities.

### Dashboard Position
- **Location**: Center widget area (main content)
- **Title**: "PROSSIMI 7 GIORNI"
- **Column Span**: Full width
- **Sort Priority**: 2 (second in order)

## 🎯 Functionality

### Core Purpose
The UpcomingScheduleWidget serves as a comprehensive scheduling overview that includes:
- **Absence Management**: Vacation days, sick leave, personal time
- **Remote Work**: Smart working and work-from-home schedules
- **Business Travel**: Trans

### `widgets/upcomingschedulewidget.md` — UpcomingScheduleWidget (PROSSIMI 7 GIORNI)

# UpcomingScheduleWidget (PROSSIMI 7 GIORNI)

## Overview
Widget che mostra gli eventi, assenze e impegni dei prossimi 7 giorni. Include filtri per team/progetto e visualizzazione compatta degli eventi giornalieri.

## UI Components
- **Titolo**: "PROSSIMI 7 GIORNI"
- **Filtro dropdown**: Selezione team/progetto (es. "SVILUPPO")
- **Link azioni**: "Vedi presenze" per navigazione completa
- **Sezione eventi**: 
  - Indicatore giorno (OGGI, DOMANI, etc.)
  - Lista eventi per giorno con:
    - Avatar utente
    - Nome dipendente
    - Tipo evento (Assenza, Smart Working, Trasferte)
    - Orario (es. "dalle 14:00 alle 18:00")

## Data Requirements

### Database Tables

### `widgets/weekly_time_table_widget_analysis.md` — WeeklyTimeTableWidget - Analisi Completa dall'Immagine dipendentincloud.it

# WeeklyTimeTableWidget - Analisi Completa dall'Immagine dipendentincloud.it

## 📊 Analisi Visuale dell'Immagine

### Screenshot Reference
**URL**: `https://secure.dipendentincloud.it/it/app/timestamps/list`  
**Data**: Screenshot fornito dall'utente  
**Contenuto**: Interfaccia completa gestione timbrature settimanale

## 🎯 Elementi Identificati nell'Interfaccia

### 1. Header Navigation Bar
```
┌─────────────────────────────────────────────────────────────┐
│ Settimana corrente • ◄ 01 set 2025 → 07 set 2025 📅 ► │ 📥 Esporta │
└─────────────────────────────────────────────────────────────┘
```

**Elementi**:
- Dropdown "Settimana corrente" 

### `widgets/whoisintodaywidget.md` — WhoIsInTodayWidget (CHI C'È OGGI)

# WhoIsInTodayWidget (CHI C'È OGGI)

## Overview
Widget che mostra la presenza odierna dei dipendenti con filtro per team/progetto. Visualizza contatori presenza/assenza e dettagli staff presente con avatar e informazioni.

## UI Components
- **Titolo**: "CHI C'È OGGI" 
- **Filtro dropdown**: Selezione team (es. "SVILUPPO")
- **Link azione**: "Vedi dettaglio" per vista completa
- **Contatori presenza**:
  - Badge verde: "13 presenti" con icone dipendenti
  - Badge rosso: "2 assenti" con icone dipendenti
- **Lista presenti**: Griglia avatar con nomi visibili al hover

## Data Requirements

### Database Tables
- `daily_attendance` / `attendance_status`
  - `id`
  - `employee_id` (FK to users)

### `widgets/work_hours_board_widget.md` — WorkHoursBoardWidget – analysis and design

## WorkHoursBoardWidget – analysis and design

Target: replicate the weekly timetable widget from the reference screenshot within a Filament widget.

### responsibilities
- Display current week range with prev/next controls.
- Show per‑day sessions (IN→OUT) with status indicator.
- Provide compact summaries (future iteration).

### data
Built via `BuildTimeEntriesForRangeAction` to compute `byDate` and `summary`. The widget keeps `startDate/endDate` state and calls the Action synchronously (queueable later if needed).

### ui / ux
- Header with navigation arrows and date span.
- Grid of 7 day cards, each listing sessions. Active sessions pulse green.
- Mobile-friendly; no hardcoded labels.

### performance
- One query per week through the Action; state updates (prev/next) recalc the payloa

### `widgets/work_hours_page.md` — WorkHoursPage – design and implementation guide

## WorkHoursPage – design and implementation guide

This guide documents how to implement the WorkHoursPage for the Employee module, replicating the target UI while adhering to Laraxot and PHPStan L10.

### goals
- Weekly “work hours” view with timeline per day.
- Header with current time/date and primary action (clock in/out).
- Week navigation (prev/next/calendar – to be added next iterations).
- Translations only for user-facing strings (English in code identifiers).
- Business logic in Spatie Queueable Actions (no services).

### architecture
- Page class: `Modules\Employee\Filament\Pages\WorkHoursPage` extends `XotBasePage`.
- View: `employee::filament.pages.work-hours`.
- Action: `Modules\Employee\Actions\BuildTimeEntriesForRangeAction` (queueable) builds sessions and weekly summary.

### `widgets/workhours_page_analysis.md` — WorkHours Page

# WorkHours Page

## Overview
The WorkHours page allows employees to track their working hours, including clock-in/out times, breaks, and work sessions. It provides a visual timeline of the workday and includes features for managing work hours.

## Features

### 1. Time Tracking
- **Clock In/Out**: Employees can record their start and end times
- **Break Management**: Track break times during the workday
- **Real-time Updates**: Current status and elapsed time are displayed in real-time

### 2. Work Sessions
- **Session History**: View past work sessions with details
- **Session Editing**: Modify recorded times if needed (with proper permissions)
- **Status Indicators**: Visual indicators for different session statuses (working, on break, etc.)

### 3. Visual Timeline
- **Day View**: Hourl

### `xotbase_extension_rules.md` — XotBase Extension Rules - Employee Module

# XotBase Extension Rules - Employee Module

## ABSOLUTE RULE: NEVER EXTEND FILAMENT CLASSES DIRECTLY

### CORRECT CLASS HIERARCHY

#### 1. RESOURCES
```php
// ❌ WRONG - Direct Filament extension
use Filament\Resources\Resource;
class MyResource extends Resource

// ✅ CORRECT - Use XotBase equivalent
use Modules\Xot\Filament\Resources\XotBaseResource;
class MyResource extends XotBaseResource
```

#### 2. PAGES
```php
// ❌ WRONG - Direct Filament extension
