## To-Do API (Laravel)

Простое API для задач (CRUD): создание, список, просмотр, обновление, удаление. Валидация вынесена в `TaskRequest`, бизнес-логика — в `TaskService`, доступ к БД — через `TaskRepository` (реализация `TaskInterface`).

### Установка и запуск
1. Склонировать проект и перейти в директорию:
   ```bash
   git clone <repo-url>
   cd test-to-do
   ```
2. Установить зависимости:
   ```bash
   composer install
   ```
3. Создать и настроить `.env` (если отсутствует):
   ```bash
   cp .env.example .env
   ```
   В `.env` укажите доступ к БД (`DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).
4. Сгенерировать ключ приложения:
   ```bash
   php artisan key:generate
   ```
5. Применить миграции:
   ```bash
   php artisan migrate
   ```
6. Заполнить таблицы тестовыми данными (10 задач):
   ```bash
   php artisan db:seed --class=Database\\Seeders\\TaskSeeder
   ```
   Либо запустить все сидеры проекта:
   ```bash
   php artisan db:seed
   ```
7. Запустить встроенный сервер (если не используете OSPanel/nginx):
   ```bash
   php artisan serve
   ```
   По умолчанию API будет доступно на `http://127.0.0.1:8000`.


- Создание задачи: `POST /api/tasks`
- Список задач: `GET /api/tasks`
- Просмотр задачи: `GET /api/tasks/{id}`
- Обновление задачи: `PUT /api/tasks/{id}`
- Удаление задачи: `DELETE /api/tasks/{id}`

Статусы: `pending`, `in_progress`, `done` (по умолчанию — `pending`).


