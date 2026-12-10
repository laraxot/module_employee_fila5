---
title: "Topic phpstan-level"
type: digest
status: active
qmd: "digest ceiling 100 phpstan-level"
---

# Topic phpstan-level

Sintesi automatica di 4 documenti (chiave `phpstan-level`).

## PHPStan Level 10 Analysis - Employee Module

_Fonte: `implementation/phpstan-level-10-analysis-and-recommendation.md`_

# PHPStan Level 10 Analysis - Employee Module

## Executive Summary

**Conclusion**: PHPStan Level 10 risulta **troppo restrittivo** per un progetto Laravel reale.  
**Recommendation**: Utilizzare **PHPStan Level 9** come standard per il modulo Employee.

## Analisi Completata

### ✅ Risultati Positivi (Level 10 Compliant)

#### Models (100% Success)
- **WorkHour.php**: ✅ 0 errors - Complete compliance
- **Employee.php**: ✅ 0 errors - Complete compliance  
- **User.php**: ✅ 0 errors - Complete compliance
- **Admin.php**: ✅ 0 errors - Complete compliance
- **Attendance.php**: ✅ 0 errors - Fixed scope method
- **TimeRecord.php**: ✅ 0 errors - Fixed relationships and scope

**Strategia applicata sui models**:
1. Rimozione docblock IDE auto-generated con riferimenti esterni
2. Utilizzo `@return BelongsTo<Model, $this>` per relationships
3. Scope methods con `void` return type
4. Array types specifici: `array<string, mixed>`
5. Docblock puliti e minimalisti

### ❌ Problemi Irrisolvibili (Level 10)

#### Laravel Framework Limitations
1. **Eloquent Static Methods**: PHPStan level 10 non riconosce `Model::find()`, `Model::where()`, etc.

## PHPStan Level 10 - Complete Implementation Plan

_Fonte: `implementation/phpstan-level-10-complete-implementation.md`_

# PHPStan Level 10 - Complete Implementation Plan

## Obiettivo: Zero Errori PHPStan Level 10

**Task**: Correggere TUTTI gli errori PHPStan level 10 nell'intero modulo Employee senza modificare `.phpstan.neon` e senza ignorare errori.

## Strategia di Implementazione

### Phase 1: Error Analysis & Categorization
- Ottenere lista completa errori PHPStan level 10
- Categorizzare per tipo e file
- Creare piano di implementazione sistematico

### Phase 2: Systematic File Fixes
1. **Resources** - Filament resource classes
2. **Widgets** - Filament widget classes  
3. **Policies** - Authorization policies
4. **Other Files** - Controllers, providers, etc.

### Phase 3: PHPStan Level 10 Patterns

#### Pattern 1: Eloquent Static Methods
```php
// ❌ PHPStan Level 10 Error
$users = User::where('active', true)->get();

// ✅ PHPStan Level 10 Fix
$users = User::query()->where('active', true)->get();
```

## PHPStan Level 10 - Comprehensive Strategy & Implementation

_Fonte: `implementation/phpstan-level-10-comprehensive-strategy.md`_

# PHPStan Level 10 - Comprehensive Strategy & Implementation

## Strategy Overview

**Goal**: Complete PHPStan Level 10 compliance for entire Employee module
**Approach**: Fix all errors, no ignores except migration-specific
**Method**: Systematic file-by-file analysis and correction

## Level 10 Requirements Analysis

### 1. Type Safety Requirements
- All properties must have explicit types
- All method parameters and return types must be fully specified
- Generic types must be explicitly declared
- No `mixed` types allowed without proper handling
- All iterable types must specify value types

### 2. Relationship Type Requirements  
- Laravel relationship methods need proper generic typing
- Covariance issues must be resolved through proper declarations
- Collection types must be fully specified with key/value types

### 3. PHPDoc Requirements
- All `@property` tags must include full type specifications
- All `@method` tags must be properly typed
- All `@param` and `@return` tags must be consistent with actual types

### 4. Dynamic Property Access
- All property access must be on defined properties
- Dynamic properties require proper `@property` declarations

## PHPStan Level 10 Implementation - Employee Module

_Fonte: `implementation/phpstan-level-10-fixes.md`_

# PHPStan Level 10 Implementation - Employee Module

## Current State Analysis

**PHPStan Configuration**: Updated to level 10 with minimal ignores
**Target**: Level 10 with all errors fixed (not ignored)
**Location**: `.phpstan.neon`
**Status**: COMPREHENSIVE FIX REQUIRED - ALL ERRORS MUST BE RESOLVED

## Issues to Resolve for Level 10

### 1. Relationship Method Return Types

**Problem**: Overly specific `@return` docblocks cause covariance issues at higher levels.

**Files Affected**:
- `WorkHour.php:109-120` (employee relationship)
- `WorkHour.php:119-124` (approvedBy relationship)  
- `Employee.php:82-87` (workHours relationship)

**Solution**: Remove detailed `@return` docblocks, keep only type hints.

**Before**:
```php
/**
 * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\Modules\Employee\Models\Employee, \Modules\Employee\Models\WorkHour>
 */
public function employee(): BelongsTo
```
