---
title: "Topic phpstan-level10"
type: digest
status: active
qmd: "digest ceiling 100 phpstan-level10"
---

# Topic phpstan-level10

Sintesi automatica di 3 documenti (chiave `phpstan-level10`).

## Employee Module - PHPStan Level 10 Errors Analysis

_Fonte: `phpstan-level10-errors-analysis.md`_

# Employee Module - PHPStan Level 10 Errors Analysis

## 🚨 STATO ATTUALE: 110 ERRORI IDENTIFICATI

**Data Analisi**: 02/09/2025  
**PHPStan Level**: 10 (massimo)  
**Comando**: `./vendor/bin/phpstan analyze Modules/Employee --level=10 --memory-limit=2G`  
**Risultato**: 110 errori da risolvere  

## 📊 CATEGORIZZAZIONE ERRORI

### 1. **Factory Issues** (2 errori critici)
```
EmployeeFactory.php:20 - PHPDoc type string vs class-string<Employee>
PositionFactory.php:20 - PHPDoc type string vs class-string<Position>  
```

### 2. **WorkHourFactory Issues** (7 errori)
```
- Model property type mismatch (string vs class-string)
- setTime() parameter mixed instead of int
- Undefined constants TYPES, STATUSES
- Return type mismatch in workDaySequence()
```

### 3. **Migration Issues** (2 errori)
```
- ForeignKeyDefinition::comment() method not found
- create_work_hours_table.php:30 e :63
```

## PHPStan Level 10 - Employee Module Execution Plan

_Fonte: `phpstan-level10-execution-plan.md`_

# PHPStan Level 10 - Employee Module Execution Plan

## 🎯 **Obiettivo**
Raggiungere PHPStan Level 10 compliance sul modulo Employee senza modificare `phpstan.neon`, risolvendo tutti gli errori attraverso miglioramenti del codice.

## 📊 **Analisi Errori Esistenti**
**Baseline**: 257 errori identificati e categorizzati

### **Categoria 1: Widget Errors (85 errori) - PRIORITÀ ALTA**
- `WorkHourStatsWidget.php`: 22 errori (costanti obsolete → enum)
- `AttendanceOverviewWidget.php`: 35 errori (mixed types, query builder)
- Altri widget: 28 errori totali

### **Categoria 2: Resource Pages (45 errori) - PRIORITÀ ALTA**
- `EditWorkHour.php`: 15 errori (return types, mixed values)
- `CreateWorkHour.php`: 5 errori (enum usage)
- Altre resource pages: 25 errori

### **Categoria 3: Models (62 errori) - PRIORITÀ MEDIA**
- Riferimenti costanti obsolete
- Problemi di covarianza relazioni Eloquent
- Accesso proprietà su mixed types

### **Categoria 4: Database (35 errori) - PRIORITÀ MEDIA**
- Migration method issues (`comment()` non esiste)
- Seeder type problems
- Foreign key definition problems

### **Categoria 5: Altri Componenti (30 errori) - PRIORITÀ BASSA**
- Controller return types

## PHPStan Level 10 Fixes - Employee Module

_Fonte: `phpstan-level10-fixes.md`_

# PHPStan Level 10 Fixes - Employee Module

## Obiettivo
Correggere tutti i 212 errori PHPStan per raggiungere la compatibilità con livello 10, seguendo le best practice Laraxot e mantenendo la qualità del codice.

## Strategia di Correzione

### 1. Priorità di Correzione
1. **CRITICA**: Errori che impediscono il funzionamento del sistema
2. **ALTA**: Errori di tipizzazione nelle classi principali (Models, Resources, Widgets)
3. **MEDIA**: Errori nei Controllers e Livewire Components
4. **BASSA**: Errori nelle Factories, Migrations e Seeders

### 2. Approccio Sistematico
- Un file alla volta, con validazione immediata
- Mantenere coerenza con architettura Laraxot
- Documentare ogni correzione significativa
- Non modificare phpstan.neon, risolvere gli errori

## Errori Identificati per Categoria

### Resource Pages (4 errori)
**File**: `app/Filament/Resources/WorkHourResource/Pages/CreateWorkHour.php`
- Linea 19: `getRedirectUrl()` ritorna `mixed` invece di `string`
- Linea 37: `Carbon::parse()` riceve `mixed` invece di tipo valido
- Linea 38: `getLastEntryForEmployee()` riceve `mixed` invece di `int`
- Linea 39: `getNextAction()` riceve `mixed` invece di `int`

**File**: `app/Filament/Resources/WorkHourResource/Pages/EditWorkHour.php`
- Linea 27: `getRedirectUrl()` ritorna `mixed` invece di `string`
