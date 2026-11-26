# Dispatch Service

🇬🇧 English · [🇷🇺 Русский](#русский)

Laravel 11 microservice for a logistics company: pickup/delivery orders, vehicle assignment (manual and automatic), order lifecycle and a fleet monitoring page. All names and data are fictional — this is a portfolio project.

## Features

- Create pickup / delivery orders with a time window and cargo weight.
- Assign a vehicle manually, or let a **strategy** (`best_fit` / `least_loaded`) pick one.
- Eligibility rules (availability → capacity → schedule conflict) implemented as a **Pipeline**, shared by manual and automatic assignment.
- Order **state machine** (`new → assigned → in_progress → completed`, `cancelled`) enforced in one place.
- Every status change fires an event: a listener writes an audit log, another enqueues a **Job** that publishes a notification to a separate notification service (HTTP adapter, log fallback).
- Fleet monitoring: JSON endpoint and an HTML page, covered by a test that proves the **query count does not grow** with fleet size (no N+1).
- OpenAPI docs (swagger-php attributes, Swagger UI at `/docs`), API-key auth, Docker Compose, CI.

## Architecture

```
HTTP (routes, middleware, FormRequest, Resource)
  └─ Controller            thin: validate → build DTO → dispatch command → return resource
       └─ Command → Handler  one use case each: CreateOrder, AssignVehicle, AutoAssignVehicle, ChangeOrderStatus
            ├─ Dispatching  EligibleVehicleFinder (Pipeline stages) + VehicleSelectionStrategy (Strategy)
            ├─ Contracts    OrderRepository, VehicleRepository, NotificationPublisher  (interfaces, bound in the provider)
            │    └─ Repositories  Eloquent implementations
            └─ Events → Listeners → Jobs → NotificationPublisher adapters
Models / Enums               TransportOrder, Vehicle, OrderStatusLog; OrderStatus holds transition rules
```

| Principle | Where |
|---|---|
| **S**ingle responsibility | One command + handler per use case; controllers only translate HTTP ⇄ command |
| **O**pen/closed | New selection strategy = new class + config entry; new eligibility rule = new pipeline stage |
| **L**iskov / **I**nterface segregation | Small contracts (`VehicleSelectionStrategy`, `NotificationPublisher`) with interchangeable implementations |
| **D**ependency inversion | Handlers depend on repository/publisher/bus interfaces; bindings in service providers |
| **DRY** | `EligibleVehicleFinder` is the only place that answers "can this vehicle take this order?"; `ChangeOrderStatusHandler` is the only place that mutates status |
| **KISS** | No generic base repository; the command bus is a thin interface over Laravel's own bus, plus its pipeline/events/queues |

Concurrency: assignment runs in a transaction with `SELECT … FOR UPDATE` on the vehicle and re-validates eligibility under the lock.

## Commands and handlers

Every use case is a **command** (immutable data, `app/Commands`) handled by exactly one **handler** (`app/Handlers`). Callers depend on the `CommandBus` interface; `LaravelCommandBus` runs it on Laravel's bus synchronously, and the map lives in `CommandBusServiceProvider`. `Command<TResult>` is generic, so PHPStan knows what `dispatch()` returns, and a test fails the build if a command has no handler.

```php
$order = $this->bus->dispatch(new CreateOrderCommand($request->toDto()));
```

## Run with Docker

```bash
cp .env.example .env              # set DISPATCH_API_KEY
docker compose up -d --build
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --seed
```

- API: http://localhost:8080/api · Monitoring page: http://localhost:8080/monitoring · Swagger UI: http://localhost:8080/docs
- Queue worker runs as the `queue` service (Redis).

## Run locally (SQLite)

```bash
composer install
cp .env.example .env && php artisan key:generate
# in .env: DB_CONNECTION=sqlite, remove DB_HOST/DB_DATABASE, QUEUE_CONNECTION=sync, CACHE_STORE=file
touch database/database.sqlite
php artisan migrate --seed && php artisan serve
```

## Quality tools

```bash
composer test      # PHPUnit: unit + feature (SQLite in memory)
composer analyse   # Larastan (PHPStan) level 8
composer lint      # Laravel Pint (--test); `composer fix` to auto-fix
composer docs      # regenerate OpenAPI (a copy lives in docs/openapi.json)
```

## API examples

All `/api` requests need `X-Api-Key`.

```bash
H='-H X-Api-Key:change-me -H Accept:application/json -H Content-Type:application/json'

# register a vehicle
curl -X POST localhost:8080/api/vehicles $H -d '{"plate_number":"123ABC02","driver_name":"Ivan Petrov","capacity_kg":3000}'

# create an order
curl -X POST localhost:8080/api/orders $H -d '{"type":"pickup","client_name":"Northwind Trading","address":"12 Lake St","weight_kg":450,"scheduled_from":"2030-01-01T09:00:00Z","scheduled_to":"2030-01-01T11:00:00Z"}'

# auto-assign (omit vehicle_id) or assign manually
curl -X POST localhost:8080/api/orders/1/assign $H -d '{}'
curl -X POST localhost:8080/api/orders/1/assign $H -d '{"vehicle_id":2}'

# move through the lifecycle
curl -X PATCH localhost:8080/api/orders/1/status $H -d '{"status":"in_progress"}'

# list / filter, fleet overview
curl "localhost:8080/api/orders?status=assigned&per_page=20" $H
curl localhost:8080/api/monitoring/fleet $H
```

Errors: `401` bad key, `404` unknown id, `409` forbidden transition / no vehicle, `422` validation or unsuitable vehicle.

## Configuration

`DISPATCH_API_KEY`, `DISPATCH_STRATEGY` (`best_fit` | `least_loaded`), `NOTIFICATION_SERVICE_URL` / `NOTIFICATION_SERVICE_API_KEY` (empty URL → notifications are logged). See `.env.example`.

---

## Русский

Микросервис на Laravel 11 для логистической компании: заявки на забор/доставку, назначение машин (вручную и автоматически), жизненный цикл заявки и страница мониторинга автопарка. Все названия и данные вымышленные — проект для портфолио.

### Возможности

- Создание заявок на забор / доставку с временным окном и весом груза.
- Ручное назначение машины или автоматический выбор **стратегией** (`best_fit` — наименьшая подходящая по грузоподъёмности, `least_loaded` — наименее загруженная).
- Правила пригодности машины (доступность → грузоподъёмность → пересечение по времени) — **Pipeline**, общий для ручного и автоматического назначения.
- **Конечный автомат** статусов заявки в одном месте (`OrderStatus`).
- Смена статуса → событие → слушатели: аудит-лог и постановка **Job** на отправку уведомления в отдельный сервис уведомлений (HTTP-адаптер, лог как запасной вариант).
- Мониторинг автопарка: JSON и HTML-страница; тест доказывает, что **число запросов не растёт** с размером парка (нет N+1).
- OpenAPI (атрибуты swagger-php, Swagger UI на `/docs`), авторизация по API-ключу, Docker Compose, CI.

### Архитектура и принципы

Слои: **Controller → Command → Handler → Repository (интерфейс) → Model**. Контроллер только валидирует (FormRequest), собирает команду и отправляет её в `CommandBus`; хендлер зависит от контрактов, а не от Eloquent; карта «команда → хендлер» — в `CommandBusServiceProvider`.

- **SRP** — одна команда и один хендлер на сценарий. **OCP** — новая стратегия = класс + строка в конфиге; новое правило = новая стадия Pipeline. **DIP** — хендлеры зависят от интерфейсов репозиториев, публикатора уведомлений и шины команд.
- **DRY** — `EligibleVehicleFinder` единственное место, где решается «подходит ли машина»; `ChangeOrderStatusHandler` — единственное место смены статуса.
- **KISS** — без базового generic-репозитория; шина команд — тонкий интерфейс над встроенной шиной Laravel.
- Конкурентность: назначение в транзакции с `FOR UPDATE` на машину и повторной проверкой пригодности под блокировкой.

### Запуск

```bash
cp .env.example .env              # задайте DISPATCH_API_KEY
docker compose up -d --build
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --seed
```

API: http://localhost:8080/api, мониторинг: http://localhost:8080/monitoring, Swagger: http://localhost:8080/docs. Воркер очереди — сервис `queue` (Redis).

Проверки: `composer test`, `composer analyse` (Larastan, уровень 8), `composer lint` (Pint). Примеры запросов — в английской части выше.
