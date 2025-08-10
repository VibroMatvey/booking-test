# Booking API

API для управления бронированиями и слотами.

---

## Требования

- PHP >= 8.3
- Composer
- MySQL
- Laravel 12 (или другая версия, если используешь)

---

## Установка и запуск проекта

1. **Клонируйте репозиторий:**

   ```bash
   git clone https://github.com/VibroMatvey/booking-test.git
   cd booking-api
   ```

2. **Установите зависимости:**

   ```bash
   composer install
   ```
   ```bash
   npm i
   ```

3. **Создайте файл окружения:**

   ```bash
   cp .env.example .env
   ```

4. **Настройте подключение к базе данных в `.env` файле:**

5. **Создайте базу данных и выполните миграции:**

   ```bash
   php artisan migrate
   ```

6. **Запустите локальный сервер:**

   ```bash
   php artisan serve
   ```

   По умолчанию API будет доступно по адресу: `http://127.0.0.1:8000`

---

## Запуск тестов

Проект использует PHPUnit и Mockery.

1. Запустите тесты командой:

   ```bash
   ./vendor/bin/phpunit
   ```

   Или, если хотите видеть прогресс:

   ```bash
   ./vendor/bin/phpunit --testdox
   ```

---

## Документация API

1. Документация OpenAPI находится в файле:

    ```
    docs/openapi/Booking.yaml
    ```

   Для просмотра документации:

    - [Swagger Editor](https://editor.swagger.io/) — загрузите туда `docs/openapi.yaml`

2. Документация Postman находится в файле:

    ```
   docs/postman/booking-app.postman_collection.json
   ```

---

## Структура проекта

- `app/Http/Controllers` — контроллеры API
- `app/Models` — модели User, Booking и BookingSlot
- `app/Services` — сервисы бизнес-логики, например, проверка конфликтов слотов
- `routes/api.php` — маршруты API
- `tests/Unit` — функциональные тесты API
- `docs/openapi.yaml` — OpenAPI спецификация API

