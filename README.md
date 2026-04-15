# WB API Sync

Интеграция с API Wildberries для сбора данных по продажам, заказам, доходам и складам.

## Стек
- PHP 8.2 / Laravel 8
- MySQL 8.0
- Docker (Laravel Sail)

## Доступы к удаленной БД
- **Host:** 188.17.148.15
- **Port:** 3306
- **Database:** wb_api
- **User:** sail
- **Password:** password

## Установка
1. `cp .env.example .env`
2. `./vendor/bin/sail up -d`
3. `./vendor/bin/sail artisan migrate`

## Запуск синхронизации
```bash
./vendor/bin/sail artisan wb:sync
