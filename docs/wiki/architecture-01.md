# architecture-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/architecture/README.md`

---
title: "Employee - README"
module: Employee
bmad: true
status: active
---
# Architecture Documentation

[![Module](https://img.shields.io/badge/Module-Architecture Documentation-8B0000.svg)]()
[![Laravel](https://img.shields.io/badge/Laravel-13-red?style=for-the-badge)](https://laravel.com/)](https://laravel.com/)
[![Filament](https://img.shields.io/badge/Filament-5-ffab00?style=for-the-badge)](https://filamentphp.com/)](https://filamentphp.com/)
[![PHP](https://img.shields.io/badge/PHP-8.4+-777BB4?style=for-the-badge)](https://php.net/)](https://php.net/)
[![PHP](https://img.shields.io/badge/PHP-8.4+-777BB4?style=for-the-badge)](https://php.net/)](https://phpstan.org/)
[![PSR-12](https://img.shields.io/badge/Code-PSR--12-blue?style=for-the-badge)](https://www.php-fig.org/psr/psr-12/)](https://www.php-fig.org/psr/psr-12/)
[![Architecture](https://img.shields.io/badge/Architecture-Modular-purple?style=for-the-badge)](https://martinfowler.com/articles/paradigm-shifts.html)]()
]()

> **Core module for the FixCity Platform.**

## Perché esiste

Core module for the FixCity Platform.

## Superpoteri

- Modular component with XotBase patterns
- Professional-grade implementation
- Integrated with FixCity Platform

## Documentazione

| Lingua | Link |
|--------|------|
| 🇮🇹 Presentazione | Questo file (`README.md`) |
| 🇬🇧 Business card | [docs/readme-en.md](./docs/readme-en.md) |
| 📚 Wiki tecnica | [./docs/wiki/](./docs/) |

---

**Modulo** `Employee` · **Laraxot** · **FixCity Platform** · PHPStan 10 · Filament 5


---

## Fonte: `docs/architecture-patterns.md`

---
title: "Employee - ARCHITECTURE-PATTERNS"
module: Employee
bmad: true
status: active
---
# Employee Module - Architecture Patterns Documentation

> **Documento generato**: 2024-09-03  
> **Versione**: 1.0  
> **Compliance**: Laraxot Philosophy, DRY+KISS+SOLID+Robust  

## Design Patterns Implementati

### 1. Single Table Inheritance (STI) con Parental

Il modulo Employee utilizza il pattern STI per estendere il modello User base:

```php
/**
 * Employee extends User tramite STI
 * - Condivide tabella 'users' 
 * - Utilizza discriminator column 'type'
 * - Trait Parental per gestione automatica
 */
class Employee extends User
{
    use HasParent;
    
    // Automaticamente filtra per type = 'employee'
    // Eredita tutte le funzionalità di User
    // Aggiunge comportamenti specifici dipendente
}
```

**Vantaggi**:
- Riutilizzo codice User esistente
- Queries ottimizzate (single table)
- Polimorfismo naturale
- Migrations condivise

### 2. Strategy Pattern per WorkHour Types

Ogni tipo di timbratura implementa comportamenti specifici:

```php
/**
 * Enum con Strategy Pattern integrato
 */
enum WorkHourTypeEnum: string
{
    case CLOCK_IN = 'clock_in';
    case CLOCK_OUT = 'clock_out';
    case BREAK_START = 'break_start';
    case BREAK_END = 'break_end';
    
    /**
     * Ogni enum case definisce la prossima azione valida
     */
    public function getNextAction(): WorkHourTypeEnum
    {
        return match($this) {
            self::CLOCK_IN => self::BREAK_START,
            self::BREAK_START => self::BREAK_END,
            self::BREAK_END => self::CLOCK_OUT,
            self::CLOCK_OUT => self::CLOCK_IN,
        };
    }
}
```

### 3. State Machine Pattern

Il sistema implementa una state machine per gestire gli stati delle sessioni:

```php
/**
 * Stati possibili della sessione dipendente:
 * 
 * not_clocked_in -> CLOCK_IN -> clocked_in
 * clocked_in -> BREAK_START -> on_break  
 * on_break -> BREAK_END -> clocked_in
 * clocked_in -> CLOCK_OUT -> clocked_out
 * clocked_out -> CLOCK_IN -> clocked_in
 */
public static function getCurrentStatus(int $employeeId, ?Carbon $date = null): string
{
    $lastEntry = static::getLastEntryForEmployee($employeeId, $date);
    
    if (!$lastEntry) {
        return 'not_clocked_in';
    }
    
    return match ($lastEntry->type) {
        WorkHourTypeEnum::CLOCK_IN => 'clocked_in',
        WorkHourTypeEnum::BREAK_START => 'on_break',
        WorkHourTypeEnum::BREAK_END => 'clocked_in', 
        WorkHourTypeEnum::CLOCK_OUT => 'clocked_out',
    };
}
```

### 4. Factory Pattern per Test Data

Factory complesse che generano sequenze realistiche:

```php
/**
 * WorkHourFactory implementa pattern per generazione
 * sequenze giornaliere complete e realistiche
 */
public function workDaySequence(Carbon $date, int $employeeId): array
{
    return [
        // 1. Clock In (8:00-9:30)
        $this->clockIn()->create(['timestamp' => $clockInTime]),
        
        // 2. Break Start (12:00-13:00) 
        $this->breakStart()->create(['timestamp' => $breakStartTime]),
        
        // 3. Break End (30-60 min dopo)
        $this->breakEnd()->create(['timestamp' => $breakEndTime]),
        
        // 4. Clock Out (17:00-19:00)
        $this->clockOut()->create(['timestamp' => $clockOutTime]),
    ];
}
```

### 5. Repository Pattern (Implicito via Eloquent)

I modelli fungono da repository con metodi business logic:

```php
/**
 * WorkHour model come repository con business methods
 */
class WorkHour extends BaseModel 
{
    // Query methods (repository-like)
    public static function getLastEntryForEmployee(int $employeeId, ?Carbon $date = null): ?WorkHour
    public static function getTodayEntries(int $employeeId, ?Carbon $date = null): Collection
    
    // Business logic methods
    public static function getNextAction(int $employeeId, ?Carbon $date = null): WorkHourTypeEnum
    public static function isValidNextEntry(int $employeeId, WorkHourTypeEnum $type): bool
    public static function calculateWorkedHours(int $employeeId, ?Carbon $date = null): float
    
    // State methods
    public static function getCurrentStatus(int $employeeId, ?Carbon $date = null): string
}
```

### 6. Observer Pattern (Laravel Events)

Eventi automatici per audit trail e notifiche:

```php
/**
 * Model Events per tracking automatico
 */
class WorkHour extends BaseModel
{
    protected static function booted()
    {
        // Auto-log ogni creazione timbratura
        static::created(function ($workHour) {
            // Audit trail automatico
            // Notifiche supervisore se necessario
            // Invalidazione cache statistiche
        });
        
        static::updated(function ($workHour) {
            // Tracking modifiche approvazioni
            // Notifiche dipendente su stato change
        });
    }
}
```

### 7. Template Method Pattern nei Widget

Widget base con template methods per customizzazione:

```php
/**
 * TimeClockWidget implementa template method
 */
abstract class TimeClockWidget extends XotBaseWidget
{
    // Template method
    public function render(): View
    {
        return view($this->getViewName(), [
            'currentTime' => $this->getCurrentTime(),
            'sessionStatus' => $this->getSessionStatus(), 
            'todayEntries' => $this->getTodayEntries(),
            'actionButton' => $this->getActionButton(),
        ]);
    }
    
    // Customizable methods
    protected function getSessionStatus(): string { /* implementazione */ }
    protected function getActionButton(): array { /* implementazione */ }
    protected function getTodayEntries(): Collection { /* implementazione */ }
}
```

## Principi SOLID Applicati

### 1. Single Responsibility Principle (SRP)

Ogni classe ha una responsabilità specifica:

- **WorkHour**: Gestione timbrature e calcoli orari
- **Employee**: Rappresentazione dipendente e relazioni
- **TimeClockWidget**: UI per timbrature real-time
- **WorkHourFactory**: Generazione dati test
- **WorkHourSeeder**: Popolazione database

### 2. Open/Closed Principle (OCP)

Classi aperte per estensione, chiuse per modifica:

```php
/**
 * WorkHour aperto per estensione via scopes e custom methods
 */
class WorkHour extends BaseModel
{
    // Core methods non modificabili
    
    // Extensible via scopes
    public function scopeForEmployee(Builder $query, int $employeeId): Builder
    public function scopeOfType(Builder $query, string $type): Builder
    
    // Extensible via custom accessors
    public function getFormattedTimeAttribute(): string
    public function getFormattedDateAttribute(): string
}
```

### 3. Liskov Substitution Principle (LSP)

Employee può sostituire User in ogni contesto:

```php
/**
 * Employee può essere usato ovunque User sia richiesto
 */
function processUser(User $user): void 
{
    // Funziona con Employee senza modifiche
}

function processEmployee(Employee $employee): void
{
    // Employee è-un User con funzionalità aggiuntive
    processUser($employee); // LSP rispettato
}
```

### 4. Interface Segregation Principle (ISP)

Interfacce specifiche per funzionalità specifiche:

```php
/**
 * Interfaces segregate per responsabilità
 */
interface TimeTrackable 
{
    public function clockIn(Carbon $timestamp): WorkHour;
    public function clockOut(Carbon $timestamp): WorkHour;
}

interface BreakManageable
{
    public function startBreak(Carbon $timestamp): WorkHour;
    public function endBreak(Carbon $timestamp): WorkHour;
}

interface HoursCalculable
{
    public function calculateWorkedHours(?Carbon $date = null): float;
    public function getTotalHoursForPeriod(Carbon $start, Carbon $end): float;
}
```

### 5. Dependency Inversion Principle (DIP)

Dipendenza da astrazioni, non da implementazioni concrete:

```php
/**
 * TimeClockWidget dipende da astrazioni
 */
class TimeClockWidget extends XotBaseWidget
{
    // Dipende da interface, non da implementazione concreta
    public function __construct(
        protected TimeTrackable $timeTracker,
        protected HoursCalculable $hoursCalculator
    ) {}
}
```

## DRY Principle Implementation

### 1. Eliminazione Duplicazione Codice

```php
/**
 * Prima: Duplicazione nei widget
 */
// TimeClockWidget
private function getCurrentEmployee() { /* duplicated logic */ }
private function createTimeEntry() { /* duplicated logic */ }

// TimbratureWidget  
private function getCurrentEmployee() { /* duplicated logic */ }
private function createTimeEntry() { /* duplicated logic */ }

/**
 * Dopo: Centralizzazione in trait/base class
 */
trait TimeTrackingLogic 
{
    protected function getCurrentEmployee(): Employee
    {
        return Employee::find(auth()->id());
    }
    
    protected function createTimeEntry(WorkHourTypeEnum $type): WorkHour
    {
        return WorkHour::create([
            'employee_id' => auth()->id(),
            'type' => $type,
            'timestamp' => now(),
        ]);
    }
}
```

### 2. Metodi Helper Centralizzati

```php
/**
 * WorkHour model centralizza business logic
 * evitando duplicazione in controller/widget
 */
class WorkHour extends BaseModel
{
    // Single point of truth per calcoli
    public static function calculateWorkedHours(int $employeeId, ?Carbon $date = null): float
    
    // Single point of truth per validazioni
    public static function isValidNextEntry(int $employeeId, WorkHourTypeEnum $type): bool
    
    // Single point of truth per status
    public static function getCurrentStatus(int $employeeId, ?Carbon $date = null): string
}
```

## KISS Principle Implementation

### 1. Semplificazione Logica Validazione

```php
/**
 * Prima: Validazione complessa e verbosa
 */
private function validateTimeEntry($userId, $type) 
{
    if (!$userId) throw new Exception("User ID required");
    if (!in_array($type, ['clock_in', 'clock_out'])) throw new Exception("Invalid type");
    
    $user = User::find($userId);
    if (!$user) throw new Exception("User not found");
    if (!$user instanceof Employee) throw new Exception("Not an employee");
    
    // ... più validazioni verbose
}

/**
 * Dopo: Logica semplificata e trust-based
 */
private function createTimeEntry(WorkHourTypeEnum $type): WorkHour
{
    // Trust: se è nel panel admin = è autenticato
    // Trust: Laravel valida enum automaticamente  
    // Trust: Foreign key constraint valida employee_id
    
    return WorkHour::create([
        'employee_id' => auth()->id(),
        'type' => $type,
        'timestamp' => now(),
    ]);
}
```

### 2. Semplificazione UI Logic

```php
/**
 * Widget logic semplificata
 */
public function getNextAction(): array
{
    $employeeId = auth()->id();
    $nextAction = WorkHour::getNextAction($employeeId);
    
    return [
        'type' => $nextAction,
        'label' => trans("employee::time_tracking.{$nextAction->value}"),
        'color' => $this->getActionColor($nextAction),
    ];
}
```

## Performance Patterns

### 1. Query Optimization

```php
/**
 * Eager loading per evitare N+1
 */
public function getTodayEntriesWithEmployee(): Collection
{
    return WorkHour::with(['employee', 'approvedBy'])
        ->whereDate('timestamp', Carbon::today())
        ->orderBy('timestamp', 'desc')
        ->get();
}

/**
 * Indexed queries per performance
 */
public function scopeOptimizedForEmployee(Builder $query, int $employeeId): Builder
{
    return $query->where('employee_id', $employeeId) // Uses index
        ->orderBy('timestamp', 'desc'); // Uses composite index
}
```

### 2. Caching Strategy

```php
/**
 * Cache per statistiche frequenti
 */
public static function getCachedWorkedHours(int $employeeId, Carbon $date): float
{
    $cacheKey = "worked_hours:{$employeeId}:{$date->format('Y-m-d')}";
    
    return cache()->remember($cacheKey, 300, function() use ($employeeId, $date) {
        return static::calculateWorkedHours($employeeId, $date);
    });
}
```

## Error Handling Patterns

### 1. Graceful Degradation

```php
/**
 * Widget graceful degradation
 */
public function getCurrentEmployee(): ?Employee
{
    try {
        return Employee::find(auth()->id());
    } catch (Exception $e) {
        // Log error ma non bloccare UI
        \Log::warning('Employee retrieval failed', ['error' => $e->getMessage()]);
        return null;
    }
}
```

### 2. Business Logic Validation

```php
/**
 * Validation centralizzata nel model
 */
public static function validateTimeEntry(int $employeeId, WorkHourTypeEnum $type): bool
{
    // Solo validazioni business logic essenziali
    return static::isValidNextEntry($employeeId, $type);
}
```

## Architectural Benefits

### 1. Maintainability
- Codice organizzato in patterns riconoscibili
- Responsabilità chiare e separate
- Business logic centralizzata

### 2. Testability  
- Ogni pattern è facilmente testabile
- Mock/stub interfaces per unit testing
- Factory per integration testing

### 3. Extensibility
- Nuovo tipi timbratura via enum extension
- Nuovi widget via template method override
- Nuove validazioni via strategy pattern

### 4. Performance
- Query ottimizzate via scope pattern
- Caching strategico per operazioni frequenti
- Lazy loading dove appropriato

---

*Documento allineato con Laraxot Philosophy e principi SOLID+DRY+KISS+Robust*


---

## Fonte: `docs/architecture.md`

---
title: "Employee - ARCHITECTURE"
module: Employee
bmad: true
status: active
---
# Employee Module - System Architecture

## 🏗️ Architectural Overview

The Employee Module follows a **Laraxot/XotBase architecture** with strict separation of concerns and modern Laravel 11 + Filament 3 patterns.

### Core Architectural Principles
- **XotBase Extension**: All classes extend XotBase framework classes
- **Actions Pattern**: Business logic implemented as discrete actions
- **English Naming**: All code elements use English naming conventions
- **Multi-language Support**: Italian primary, English secondary translations
- **Modular Design**: Clean separation with well-defined boundaries

## 📊 System Components

### Core Models
```
Employee/
├── Models/
│   ├── Employee.php          # Main employee model
│   ├── Department.php        # Department management
│   ├── Location.php          # Company locations
│   ├── Role.php              # Job roles
│   ├── Contract.php          # Employment contracts
│   ├── Attendance.php        # Time tracking
│   ├── Leave.php             # Vacation and leave management
│   └── Document.php          # Document storage
```

### Filament Integration
```
Employee/
├── Filament/
│   ├── Resources/            # CRUD operations
│   │   ├── EmployeeResource.php
│   │   ├── DepartmentResource.php
│   │   └── WorkHourResource.php
│   ├── Pages/                # Custom pages and dashboards
│   └── Widgets/              # Dashboard widgets
│       ├── TimeClockWidget.php
│       ├── EmployeeOverviewWidget.php
│       └── WorkHourStatsWidget.php
```

### Business Logic (Actions Pattern)
```
Employee/
├── Actions/
│   ├── Employee/
│   │   ├── CreateEmployeeAction.php
│   │   ├── UpdateEmployeeAction.php
│   │   └── DeleteEmployeeAction.php
│   ├── TimeTracking/
│   │   ├── ClockInAction.php
│   │   ├── ClockOutAction.php
│   │   └── CalculateHoursAction.php
│   └── LeaveManagement/
│       ├── RequestLeaveAction.php
│       ├── ApproveLeaveAction.php
│       └── CalculateBalanceAction.php
```

## 🔗 Module Integration

### Internal Dependencies
- **User Module**: Authentication and user profiles
- **Media Module**: Document and file management
- **Notify Module**: Notification system
- **Setting Module**: System configuration
- **Geo Module**: GPS location tracking

### External Integrations
- **INPS**: Social security data transmission
- **INAIL**: Work injury management
- **Calendar Services**: Google Calendar, Outlook integration
- **Bank APIs**: Salary transfer integration

## 🗄️ Database Architecture

### Core Tables
- `employees` - Employee profiles and personal data
- `departments` - Organizational structure
- `positions` - Job roles and responsibilities
- `time_entries` - Time tracking records
- `leave_requests` - Vacation and leave management
- `documents` - Contract and document storage

### Key Relationships
- **Employee → Department**: Many-to-one (employees belong to departments)
- **Employee → TimeEntry**: One-to-many (employees have many time entries)
- **Department → Employee**: One-to-many (departments have many employees)
- **Department → Department**: Self-referential (hierarchical departments)

## 🎨 User Interface Architecture

### Dashboard System
- **Role-based Dashboards**: Different views for employees, managers, HR
- **Widget-based Layout**: Modular widgets for flexible dashboard composition
- **Real-time Updates**: Livewire-powered dynamic content
- **Responsive Design**: Mobile-first approach with Tailwind CSS

### Widget Architecture
- **XotBaseWidget Extension**: All widgets extend XotBaseWidget
- **Standardized API**: Consistent widget interface and data flow
- **Configuration Driven**: Widget behavior controlled through configuration
- **Theme Support**: Dark/light theme compatibility

## 🔧 Technical Stack

### Backend Technologies
- **Laravel 11**: Modern PHP framework
- **Filament 3**: Admin panel framework
- **Livewire 3**: Reactive components
- **XotBase Framework**: Laraxot base classes

### Frontend Technologies
- **Tailwind CSS**: Utility-first CSS framework
- **Alpine.js**: Lightweight JavaScript framework
- **Heroicons**: SVG icon system
- **Chart.js**: Data visualization

### Database & Storage
- **MySQL 8**: Primary relational database
- **Redis**: Caching and session management
- **File Storage**: Secure document storage
- **Elasticsearch**: Advanced search capabilities

## 🚀 Deployment Architecture

### Development Environment
- **Local Development**: Docker-based development environment
- **Testing**: PHPUnit test suite with coverage
- **Code Quality**: PHPStan Level 10 compliance
- **CI/CD**: Automated testing and deployment pipelines

### Production Environment
- **High Availability**: Load-balanced application servers
- **Database Replication**: Master-slave database configuration
- **Caching Layer**: Redis cluster for performance
- **Monitoring**: Application performance monitoring

## 🔒 Security Architecture

### Authentication & Authorization
- **Role-based Access Control**: Fine-grained permissions
- **Multi-factor Authentication**: Enhanced security options
- **Session Management**: Secure session handling
- **API Security**: Token-based API authentication

### Data Protection
- **GDPR Compliance**: Data protection and privacy
- **Encryption**: Data encryption at rest and in transit
- **Audit Logging**: Comprehensive activity tracking
- **Backup Strategy**: Regular automated backups

## 📈 Scalability Architecture

### Horizontal Scaling
- **Stateless Application**: Easy horizontal scaling
- **Database Sharding**: Data partitioning strategy
- **Cache Distribution**: Distributed caching layer
- **Load Balancing**: Traffic distribution across instances

### Performance Optimization
- **Query Optimization**: Database query performance
- **Caching Strategy**: Multi-level caching system
- **Asset Optimization**: Frontend asset delivery
- **CDN Integration**: Content delivery network

## 🛠️ Development Architecture

### Code Organization
- **Module Structure**: Well-defined module boundaries
- **Service Layers**: Clear separation of business logic
- **Repository Pattern**: Data access abstraction
- **DTO Pattern**: Data transfer objects for API

### Testing Strategy
- **Unit Tests**: Isolated component testing
- **Feature Tests**: End-to-end functionality testing
- **Integration Tests**: Cross-module integration testing
- **Performance Tests**: System performance validation

---

**Next Steps**:
- Read [Core Concepts](01-core/README.md) for detailed architecture
- Review [Implementation Guides](03-implementation/README.md) for setup
- Explore [Feature Documentation](02-features/README.md) for functionality

---

## Fonte: `docs/laraxot_actions_pattern.md`

---
title: "Employee - LARAXOT_ACTIONS_PATTERN"
module: Employee
bmad: true
status: active
---
# 🚨 CRITICAL: Laraxot Actions Pattern Implementation

## ⚠️ ABSOLUTE RULE: NO SERVICES - ONLY QUEUEABLE ACTIONS

**This is the most important architectural rule in Laraxot. Violation will cause immediate build failures and require complete rewrites.**

## 🎯 Why Queueable Actions Instead of Services

### Traditional Service Pattern (FORBIDDEN)
```php
// ❌ FORBIDDEN - NEVER CREATE SERVICES
class EmployeeService
{
    public function createEmployee(array $data): Employee
    {
        // Business logic here
    }
    
    public function updateEmployee(Employee $employee, array $data): bool
    {
        // More logic
    }
}

// ❌ FORBIDDEN USAGE
$service = new EmployeeService();
$employee = $service->createEmployee($data);
```

### Laraxot Actions Pattern (MANDATORY)
```php
// ✅ MANDATORY - ALWAYS USE QUEUEABLE ACTIONS
class CreateEmployeeAction extends QueueableAction
{
    public function handle(array $data): Employee
    {
        // Business logic here
        return $this->execute($data);
    }
    
    private function execute(array $data): Employee
    {
        // Implementation details
    }
}

// ✅ CORRECT USAGE
$employee = CreateEmployeeAction::dispatch($data);
```

## 📋 Actions Pattern Benefits

### 1. **Automatic Queueing**
- Actions can be queued automatically
- Background processing without extra code
- Built-in retry mechanisms

### 2. **Better Testing**
- Isolated business logic
- Mockable dependencies
- Clear input/output contracts

### 3. **Monitoring & Tracing**
- Built-in logging
- Performance tracking
- Error handling

### 4. **Scalability**
- Horizontal scaling
- Load distribution
- Priority management

## 🏗️ Actions Implementation Template

### Basic Action Structure
```php
<?php

declare(strict_types=1);

namespace Modules\Employee\Actions;

use Modules\Employee\Models\Employee;
use Spatie\QueueableAction\QueueableAction;

class CreateEmployeeAction extends QueueableAction
{
    public function handle(array $data): Employee
    {
        // Input validation
        $this->validateData($data);
        
        // Business logic execution
        return $this->executeCreation($data);
    }
    
    private function validateData(array $data): void
    {
        // Validation rules
        validator($data, [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email',
            // ... more rules
        ])->validate();
    }
    
    private function executeCreation(array $data): Employee
    {
        // Core business logic
        $employee = Employee::create([
            'employee_code' => $this->generateEmployeeCode(),
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'email' => $data['email'],
            // ... other fields
        ]);
        
        // Post-creation logic
        $this->sendWelcomeNotification($employee);
        $this->assignDefaultPermissions($employee);
        
        return $employee;
    }
    
    private function generateEmployeeCode(): string
    {
        return 'EMP' . now()->format('YmdHis') . rand(100, 999);
    }
}
```

### Action with Dependencies
```php
class ProcessEmployeeSalaryAction extends QueueableAction
{
    public function __construct(
        private TaxCalculator $taxCalculator,
        private BenefitsProcessor $benefitsProcessor,
        private NotificationService $notificationService
    ) {}
    
    public function handle(Employee $employee, array $periodData): SalaryResult
    {
        $grossSalary = $this->calculateGrossSalary($employee, $periodData);
        $deductions = $this->calculateDeductions($employee, $grossSalary);
        $netSalary = $grossSalary - $deductions;
        
        $result = new SalaryResult($grossSalary, $deductions, $netSalary);
        
        $this->notificationService->sendPayslip($employee, $result);
        
        return $result;
    }
}
```

## 🔄 Action Execution Methods

### 1. **Immediate Execution**
```php
// Execute immediately (synchronous)
$result = CreateEmployeeAction::execute($data);

// Or using helper
$result = action(CreateEmployeeAction::class, $data);
```

### 2. **Async Queue Execution**
```php
// Dispatch to queue (asynchronous)
CreateEmployeeAction::dispatch($data);

// With specific queue
CreateEmployeeAction::dispatch($data)->onQueue('high');

// With delay
CreateEmployeeAction::dispatch($data)->delay(now()->addMinutes(5));
```

### 3. **Chain Execution**
```php
// Chain multiple actions
CreateEmployeeAction::withChain([
    new AssignDepartmentAction($departmentId),
    new SendWelcomeEmailAction(),
    new SetupSystemAccessAction()
])->dispatch($data);
```

## 📁 Actions Organization Structure

### Directory Structure
```
Modules/Employee/
├── app/
│   ├── Actions/                    # Business logic actions
│   │   ├── Employee/              # Employee-related actions
│   │   │   ├── CreateEmployeeAction.php
│   │   │   ├── UpdateEmployeeAction.php
│   │   │   ├── DeleteEmployeeAction.php
│   │   │   └── ArchiveEmployeeAction.php
│   │   ├── TimeTracking/          # Time tracking actions
│   │   │   ├── ClockInAction.php
│   │   │   ├── ClockOutAction.php
│   │   │   ├── CalculateHoursAction.php
│   │   │   └── ApproveTimeAction.php
│   │   ├── Department/            # Department actions
│   │   │   ├── CreateDepartmentAction.php
│   │   │   ├── AssignEmployeeAction.php
│   │   │   └── ReorganizeAction.php
│   │   └── Notification/          # Notification actions
│   │       ├── SendWelcomeEmailAction.php
│   │       ├── NotifyManagerAction.php
│   │       └── BroadcastAnnouncementAction.php
│   ├── Models/
│   ├── Filament/
│   └── Providers/
```

## 🧪 Testing Actions

### Action Test Example
```php
class CreateEmployeeActionTest extends TestCase
{
    public function test_creates_employee_with_valid_data(): void
    {
        $data = [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john.doe@example.com',
        ];
        
        $employee = CreateEmployeeAction::execute($data);
        
        $this->assertInstanceOf(Employee::class, $employee);
        $this->assertEquals('John', $employee->first_name);
        $this->assertEquals('Doe', $employee->last_name);
        $this->assertStringStartsWith('EMP', $employee->employee_code);
    }
    
    public function test_throws_validation_error_for_invalid_email(): void
    {
        $this->expectException(ValidationException::class);
        
        $data = [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'invalid-email',
        ];
        
        CreateEmployeeAction::execute($data);
    }
}
```

## 🔧 Configuration & Optimization

### Queue Configuration
```php
// config/queue.php
'employee_actions' => [
    'driver' => 'database',
    'table' => 'jobs',
    'queue' => 'employee',
    'retry_after' => 90,
    'after_commit' => false,
],

// Action-specific queue
class ProcessLargeReportAction extends QueueableAction
{
    public $queue = 'reports';
    public $maxExceptions = 3;
    public $timeout = 300;
    public $tries = 5;
    
    public function handle(Report $report): void
    {
        // Long-running processing
    }
}
```

### Performance Optimization
```php
class OptimizedAction extends QueueableAction
{
    // Disable queue for high-frequency actions
    public $shouldQueue = false;
    
    // Cache results for identical inputs
    public function handle(string $input): string
    {
        return Cache::remember(
            "action_result_{$input}",
            3600,
            fn() => $this->computeResult($input)
        );
    }
}
```

## 🚨 Common Mistakes & Solutions

### Mistake 1: Creating Service Classes
```php
// ❌ WRONG - Service class
class EmployeeService {}

// ✅ CORRECT - Action class  
class ManageEmployeeAction extends QueueableAction {}
```

### Mistake 2: Putting Logic in Controllers
```php
// ❌ WRONG - Logic in controller
class EmployeeController
{
    public function store(Request $request)
    {
        // Business logic here ❌
        $employee = Employee::create($request->all());
        // More logic ❌
    }
}

// ✅ CORRECT - Controller calls action
class EmployeeController
{
    public function store(CreateEmployeeRequest $request)
    {
        $employee = CreateEmployeeAction::execute($request->validated());
        return response()->json($employee);
    }
}
```

### Mistake 3: Not Using Dependency Injection
```php
// ❌ WRONG - Direct instantiation
$action = new ProcessDataAction();

// ✅ CORRECT - Laravel container
$action = app(ProcessDataAction::class);
// Or better: use constructor injection
class MyController
{
    public function __construct(
        private ProcessDataAction $processAction
    ) {}
}
```

## 📊 Migration Guide: Services → Actions

### Step 1: Identify Service Methods
```php
// OLD SERVICE
class EmployeeService
{
    public function createEmployee($data) { /* logic */ }
    public function updateEmployee($id, $data) { /* logic */ }
    public function deleteEmployee($id) { /* logic */ }
}
```

### Step 2: Create Equivalent Actions
```php
// NEW ACTIONS
class CreateEmployeeAction extends QueueableAction
{
    public function handle(array $data) { /* logic */ }
}

class UpdateEmployeeAction extends QueueableAction  
{
    public function handle(Employee $employee, array $data) { /* logic */ }
}

class DeleteEmployeeAction extends QueueableAction
{
    public function handle(Employee $employee) { /* logic */ }
}
```

### Step 3: Update Usage
```php
// OLD: Service usage
$service = new EmployeeService();
$employee = $service->createEmployee($data);

// NEW: Action usage
$employee = CreateEmployeeAction::execute($data);
// Or async:
CreateEmployeeAction::dispatch($data);
```

## 🔍 Code Review Checklist

### Actions Pattern Compliance
- [ ] **NO** Service classes exist
- [ ] **ALL** business logic in QueueableAction classes
- [ ] **NO** logic in controllers (only action calls)
- [ ] **PROPER** dependency injection
- [ ] **CLEAR** input/output contracts
- [ ] **APPROPRIATE** queue configuration
- [ ] **COMPLETE** test coverage
- [ ] **PROPER** error handling
- [ ] **LOGICAL** action organization
- [ ] **CONSISTENT** naming conventions

### Performance Considerations
- [ ] Should this action be queued? (yes/no)
- [ ] Appropriate queue priority configured
- [ ] Timeout and retry settings appropriate
- [ ] Memory usage optimized
- [ ] Database queries optimized
- [ ] Caching strategy implemented

### Security Considerations
- [ ] Input validation complete
- [ ] Authorization checks implemented
- [ ] Sensitive data handling proper
- [ ] Audit logging included
- [ ] GDPR compliance verified

---

**🚨 VIOLATION CONSEQUENCES:**
- Build failures in CI/CD pipeline
- Code rejection during review
- Performance degradation
- Maintenance difficulties
- Security vulnerabilities

**✅ COMPLIANCE REWARDS:**
- Clean, maintainable code
- Better performance
- Easier testing
- Improved scalability
- Career advancement

*This pattern is non-negotiable. All new code must follow Actions pattern. Existing services must be migrated to Actions.*

### ✅ CORRETTO - Spatie QueueableAction

```php
<?php

declare(strict_types=1);

namespace Modules\Employee\Actions;

use Spatie\QueueableAction\QueueableAction;
use Modules\Employee\Models\Employee;
use Modules\Employee\Data\EmployeeData;

class CreateEmployeeAction
{
    use QueueableAction;

    public function execute(EmployeeData $data): Employee
    {
        return Employee::create([
            'name' => $data->name,
            'email' => $data->email,
            'department_id' => $data->departmentId,
            'hire_date' => $data->hireDate,
        ]);
    }
}
```

### ❌ ERRATO - Service Tradizionale

```php
<?php

// ❌ MAI CREARE QUESTO
namespace Modules\Employee\Services;

class EmployeeService
{
    public function createEmployee(array $data): Employee
    {
        // Logica di business
    }
}
```

## Utilizzo delle Actions

### In Controller

```php
class EmployeeController extends Controller
{
    public function store(CreateEmployeeRequest $request, CreateEmployeeAction $action): JsonResponse
    {
        $employeeData = EmployeeData::from($request->validated());
        
        // Esecuzione sincrona
        $employee = $action->execute($employeeData);
        
        return response()->json([
            'success' => true,
            'data' => $employee,
        ]);
    }
    
    public function storeAsync(CreateEmployeeRequest $request, CreateEmployeeAction $action): JsonResponse
    {
        $employeeData = EmployeeData::from($request->validated());
        
        // Esecuzione asincrona (queue)
        $action->onQueue('employees')->execute($employeeData);
        
        return response()->json([
            'success' => true,
            'message' => 'Employee creation queued',
        ]);
    }
}
```

### In Filament Resources

```php
class EmployeeResource extends XotBaseResource
{
    protected function handleRecordCreation(array $data)
    {
        $employeeData = EmployeeData::from($data);
        
        return app(CreateEmployeeAction::class)->execute($employeeData);
    }
}
```

### In Livewire Components

```php
class EmployeeForm extends Component
{
    public function save(): void
    {
        $this->validate();
        
        $employeeData = new EmployeeData(
            name: $this->name,
            email: $this->email,
            departmentId: $this->departmentId
        );
        
        app(CreateEmployeeAction::class)->execute($employeeData);
        
        $this->notify('Employee created successfully');
    }
}
```

## Actions per Employee Module

### Time Tracking Actions

```php
namespace Modules\Employee\Actions;

// Timbrature
class ClockInAction
{
    use QueueableAction;
    
    public function execute(int $employeeId, Carbon $timestamp, ?string $location = null): WorkHour
    {
        // Validazione business logic
        $this->validateClockIn($employeeId, $timestamp);
        
        return WorkHour::create([
            'employee_id' => $employeeId,
            'type' => WorkHourTypeEnum::CLOCK_IN,
            'timestamp' => $timestamp,
            'location_lat' => $location ? $this->extractLat($location) : null,
            'location_lng' => $location ? $this->extractLng($location) : null,
            'status' => WorkHourStatusEnum::PENDING,
        ]);
    }
}

class ClockOutAction
{
    use QueueableAction;
    
    public function execute(int $employeeId, Carbon $timestamp): WorkHour
    {
        $this->validateClockOut($employeeId, $timestamp);
        
        return WorkHour::create([
            'employee_id' => $employeeId,
            'type' => WorkHourTypeEnum::CLOCK_OUT,
            'timestamp' => $timestamp,
            'status' => WorkHourStatusEnum::PENDING,
        ]);
    }
}

class CalculateDailyHoursAction
{
    use QueueableAction;
    
    public function execute(int $employeeId, Carbon $date): float
    {
        $entries = WorkHour::where('employee_id', $employeeId)
            ->whereDate('timestamp', $date)
            ->orderBy('timestamp')
            ->get();
            
        return $this->calculateFromEntries($entries);
    }
}
```

### Employee Management Actions

```php
class CreateEmployeeAction
{
    use QueueableAction;
    
    public function execute(EmployeeData $data): Employee
    {
        return DB::transaction(function() use ($data) {
            $employee = Employee::create($data->toArray());
            
            // Trigger onboarding
            app(InitiateOnboardingAction::class)->execute($employee);
            
            return $employee;
        });
    }
}

class TransferEmployeeAction
{
    use QueueableAction;
    
    public function execute(Employee $employee, Department $newDepartment, User $actor, ?string $reason = null): void
    {
        $this->validateTransfer($employee, $newDepartment);
        
        DB::transaction(function() use ($employee, $newDepartment, $actor, $reason) {
            // Audit trail
            $this->createTransferRecord($employee, $newDepartment, $actor, $reason);
            
            // Update assignment
            $employee->update(['department_id' => $newDepartment->id]);
            
            // Handle manager reassignment
            app(ReassignManagerAction::class)->execute($employee, $newDepartment);
        });
    }
}

class ChangeEmployeeStatusAction
{
    use QueueableAction;
    
    public function execute(Employee $employee, EmployeeStatusEnum $newStatus, User $actor, ?string $reason = null): void
    {
        app(ValidateStatusTransitionAction::class)->execute($employee->status, $newStatus);
        
        // Create status history
        EmployeeStatusHistory::create([
            'employee_id' => $employee->id,
            'from_status' => $employee->status,
            'to_status' => $newStatus,
            'changed_by' => $actor->id,
            'reason' => $reason,
            'changed_at' => now()
        ]);
        
        $employee->update(['status' => $newStatus]);
        
        event(new EmployeeStatusChanged($employee, $newStatus, $actor));
    }
}
```

### Analytics & Reporting Actions

```php
class GenerateAttendanceReportAction
{
    use QueueableAction;
    
    public function execute(Department $department, Carbon $startDate, Carbon $endDate): AttendanceReport
    {
        $employees = $department->allEmployees();
        $reportData = [];
        
        foreach ($employees as $employee) {
            $reportData[] = app(CalculateEmployeeMetricsAction::class)
                ->execute($employee, $startDate, $endDate);
        }
        
        return new AttendanceReport($reportData, $department, $startDate, $endDate);
    }
}

class CalculateEmployeeMetricsAction
{
    use QueueableAction;
    
    public function execute(Employee $employee, Carbon $startDate, Carbon $endDate): array
    {
        return [
            'attendance_rate' => app(CalculateAttendanceRateAction::class)->execute($employee, $startDate, $endDate),
            'punctuality_score' => app(CalculatePunctualityScoreAction::class)->execute($employee, $startDate, $endDate),
            'overtime_hours' => app(CalculateOvertimeHoursAction::class)->execute($employee, $startDate, $endDate),
            'total_work_hours' => app(CalculateTotalWorkHoursAction::class)->execute($employee, $startDate, $endDate),
        ];
    }
}
```

## Migrazione da Services a Actions

### Identificazione Services Esistenti

Se esistono Services nel modulo, devono essere convertiti:

```php
// ❌ DA CONVERTIRE
class EmployeeService
{
    public function createEmployee(array $data): Employee { }
    public function updateEmployee(Employee $employee, array $data): Employee { }
    public function deleteEmployee(Employee $employee): bool { }
}

// ✅ CONVERTITO IN
class CreateEmployeeAction { use QueueableAction; }
class UpdateEmployeeAction { use QueueableAction; }
class DeleteEmployeeAction { use QueueableAction; }
```

### Processo di Migrazione

1. **Identificazione**: Trova tutti i Services esistenti
2. **Decomposizione**: Spezza ogni Service in Actions singole
3. **Conversione**: Implementa ogni Action con QueueableAction trait
4. **Testing**: Verifica funzionalità con nuove Actions
5. **Cleanup**: Rimuovi Services obsoleti

## Testing Actions

```php
class CreateEmployeeActionTest extends TestCase
{
    /** @test */
    public function it_creates_employee_with_valid_data(): void
    {
        $data = new EmployeeData(
            name: 'John Doe',
            email: 'john@example.com',
            departmentId: 1
        );
        
        $employee = app(CreateEmployeeAction::class)->execute($data);
        
        $this->assertInstanceOf(Employee::class, $employee);
        $this->assertEquals('John Doe', $employee->name);
        $this->assertEquals('john@example.com', $employee->email);
    }
    
    /** @test */
    public function it_can_be_queued(): void
    {
        Queue::fake();
        
        $data = new EmployeeData(/* ... */);
        
        app(CreateEmployeeAction::class)
            ->onQueue('employees')
            ->execute($data);
            
        Queue::assertPushed(CreateEmployeeAction::class);
    }
}
```

## Best Practices

### 1. Naming Convention
```php
// Pattern: {Verb}{Entity}Action
CreateEmployeeAction
UpdateEmployeeAction
DeleteEmployeeAction
CalculateHoursAction
GenerateReportAction
```

### 2. Single Responsibility
```php
// ✅ CORRETTO - Una responsabilità
class SendWelcomeEmailAction
{
    use QueueableAction;
    
    public function execute(Employee $employee): void
    {
        Mail::to($employee->email)->send(new WelcomeEmail($employee));
    }
}

// ❌ ERRATO - Troppe responsabilità
class EmployeeOnboardingAction
{
    public function execute(Employee $employee): void
    {
        $this->sendWelcomeEmail($employee);
        $this->createSystemAccounts($employee);
        $this->assignEquipment($employee);
        $this->scheduleTraining($employee);
    }
}
```

### 3. Data Objects Integration
```php
class UpdateEmployeeAction
{
    use QueueableAction;
    
    // ✅ CORRETTO - Usa Data Objects
    public function execute(Employee $employee, EmployeeData $data): Employee
    {
        $employee->update($data->toArray());
        return $employee->fresh();
    }
    
    // ❌ ERRATO - Array non tipizzati
    public function execute(Employee $employee, array $data): Employee
    {
        $employee->update($data);
        return $employee;
    }
}
```

## Checklist Conversione

- [ ] Identificare tutti i Services esistenti nel modulo
- [ ] Convertire ogni metodo Service in Action separata
- [ ] Implementare QueueableAction trait in tutte le Actions
- [ ] Aggiornare Controller per usare Actions
- [ ] Aggiornare Filament Resources per usare Actions
- [ ] Aggiornare test per testare Actions
- [ ] Rimuovere Services obsoleti
- [ ] Documentare tutte le Actions create

---

*Regola aggiornata: 2025-01-06*  
*Priorità: CRITICA - Non violabile*  
*Riferimento: Spatie Laravel QueueableAction*
