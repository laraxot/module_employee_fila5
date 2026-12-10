---
title: "Topic business-logic"
type: digest
status: active
qmd: "digest ceiling 100 business-logic"
---

# Topic business-logic

Sintesi automatica di 4 documenti (chiave `business-logic`).

## Business Logic - Employee Management System

_Fonte: `business-logic-employee-management.md`_

# Business Logic - Employee Management System

## Panoramica

Il sistema di Employee Management gestisce il ciclo di vita completo dei dipendenti, dalle assunzioni ai trasferimenti, promozioni e cessazioni. Implementa una gerarchia organizzativa flessibile con controlli di integrità.

## Employee Lifecycle Management

### 1.1 Employee Status State Machine

```php
enum EmployeeStatusEnum: string 
{
    case ACTIVE = 'active';           // Dipendente attivo
    case INACTIVE = 'inactive';       // Temporaneamente inattivo
    case SUSPENDED = 'suspended';     // Sospeso (disciplinare)
    case ON_LEAVE = 'on_leave';       // In congedo
    case TERMINATED = 'terminated';   // Licenziato/Dimesso
}
```

### 1.2 Status Transition Rules

```php
class EmployeeStatusManager
{
    private const ALLOWED_TRANSITIONS = [
        EmployeeStatusEnum::ACTIVE->value => [
            EmployeeStatusEnum::INACTIVE->value,
            EmployeeStatusEnum::SUSPENDED->value,

## Business Logic Overview - Employee Module

_Fonte: `business-logic-overview.md`_

# Business Logic Overview - Employee Module

## Panoramica

Il modulo Employee implementa un sistema completo di gestione dipendenti e tracciamento del tempo di lavoro, replicando e migliorando le funzionalità di dipendentincloud.it. La business logic è progettata seguendo i principi SOLID e le best practice Laraxot.

## Architettura Business Logic

### Core Business Entities

```
Employee (Dipendente)
├── Personal Information (Dati Anagrafici)
├── Work Information (Dati Lavorativi)  
├── Time Tracking (Tracciamento Tempo)
├── Leave Management (Gestione Permessi)
└── Document Management (Gestione Documenti)

WorkHour (Timbratura)
├── Clock In/Out (Entrata/Uscita)
├── Break Management (Gestione Pause)
├── Status Tracking (Tracciamento Stati)
└── Validation Rules (Regole di Validazione)

Department (Reparto)
├── Hierarchical Structure (Struttura Gerarchica)
├── Employee Assignment (Assegnazione Dipendenti)
└── Reporting Chain (Catena di Reporting)
```

## Business Logic - Security & Authorization

_Fonte: `business-logic-security.md`_

# Business Logic - Security & Authorization

## Panoramica

Il sistema di sicurezza del modulo Employee implementa un controllo degli accessi multi-livello basato su ruoli, gerarchia organizzativa e policy granulari. Garantisce che ogni utente possa accedere solo ai dati appropriati al suo ruolo e posizione.

## Authorization Architecture

### 1.1 Role-Based Access Control (RBAC)

```php
// Ruoli principali nel sistema
enum UserRoleEnum: string
{
    case SUPER_ADMIN = 'super_admin';     // Accesso completo al sistema
    case HR_ADMIN = 'hr_admin';           // Gestione completa dipendenti
    case DEPARTMENT_MANAGER = 'dept_manager'; // Gestione dipartimento
    case TEAM_LEAD = 'team_lead';         // Gestione team
    case EMPLOYEE = 'employee';           // Dipendente standard
    case CONTRACTOR = 'contractor';       // Collaboratore esterno
}

// Gerarchia permessi
class RoleHierarchy
{
    private const HIERARCHY = [
        'super_admin' => ['hr_admin', 'dept_manager', 'team_lead', 'employee', 'contractor'],
        'hr_admin' => ['dept_manager', 'team_lead', 'employee', 'contractor'],
        'dept_manager' => ['team_lead', 'employee'],
        'team_lead' => ['employee'],

## Business Logic - Time Tracking System

_Fonte: `business-logic-time-tracking.md`_

# Business Logic - Time Tracking System

## Panoramica

Il sistema di Time Tracking implementa una state machine complessa per gestire le timbrature dei dipendenti, garantendo integrità dei dati e business rules corrette.

## State Machine Architecture

### 2.1 WorkHour State Machine

```php
enum WorkHourTypeEnum: string 
{
    case CLOCK_IN = 'clock_in';         // Entrata
    case CLOCK_OUT = 'clock_out';       // Uscita  
    case BREAK_START = 'break_start';   // Inizio pausa
    case BREAK_END = 'break_end';       // Fine pausa
}

enum WorkHourStatusEnum: string 
{
    case PENDING = 'pending';           // In attesa di approvazione
    case APPROVED = 'approved';         // Approvata
    case REJECTED = 'rejected';         // Rifiutata
    case CANCELLED = 'cancelled';       // Cancellata
}
```

### 2.2 Valid Time Entry Sequences
