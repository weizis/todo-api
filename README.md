# Todo API
![PHP Version](https://img.shields.io/badge/PHP-8.4-blue)
![Laravel Version](https://img.shields.io/badge/Laravel-11-red)
![SQLite](https://img.shields.io/badge/Database-SQLite-green)

REST API для управления списком задач. Тестовое задание для Effective Mobile.

##  Технологии
- PHP 8.4
- Laravel 11
- SQLite

## Установка и запуск

### 1. Клонируйте репозиторий

```bash
git clone https://github.com/weizis/todo-api.git
cd todo-api
```

### 2. Установите зависимости
```bash
composer install
```

### 3. Настройте окружение
```bash
cp .env.example .env
php artisan key:generate
```
### 4. Создайте базу данных SQLite
```bash
touch database/database.sqlite
```

### 5. Настройте подключение к базе данных
Отредактируйте файл .env. Найдите строки с DB_ и приведите к такому виду:
```bash
DB_CONNECTION=sqlite
DB_DATABASE=/полный/путь/до/проекта/database/database.sqlite
```
Важно: Укажите полный путь к файлу database.sqlite.
Чтобы узнать полный путь, выполните команду pwd и скопируйте результат.
### 6. Выполните миграции
```bash
php artisan migrate
```
### 7. Запустите сервер
```bash
php artisan serve
```

Сервер будет доступен по адресу: http://127.0.0.1:8000

## Веб-интерфейс
После запуска сервера откройте в браузере:
```bash
http://127.0.0.1:8000/tasks
```
Вы увидите удобный интерфейс для управления задачами:

- Добавление новых задач
- Изменение статуса
- Удаление задач

## API Endpoints
| Метод | URL | Описание |
|-------|-----|----------|
| GET | `/api/tasks` | Получить все задачи |
| POST | `/api/tasks` | Создать задачу |
| GET | `/api/tasks/{id}` | Получить одну задачу |
| PUT | `/api/tasks/{id}` | Обновить задачу |
| DELETE | `/api/tasks/{id}` | Удалить задачу |

## Примеры запросов

### Создание задачи
```bash
curl -X POST http://127.0.0.1:8000/api/tasks \
  -H "Content-Type: application/json" \
  -d '{"title":"Моя задача","description":"Описание","status":"pending"}'
```
### Получение всех задач
```bash
curl http://127.0.0.1:8000/api/tasks
```
### Обновление задачи
```bash
curl -X PUT http://127.0.0.1:8000/api/tasks/1 \
  -H "Content-Type: application/json" \
  -d '{"status":"completed"}'
```
### Удаление задачи
```bash
curl -X DELETE http://127.0.0.1:8000/api/tasks/1
```
## Статусы задач

| Статус | Описание |
|--------|----------|
| `pending` | Ожидает выполнения |
| `in_progress` | В процессе выполнения |
| `completed` | Выполнено |

## Коды ответов
| Код | Описание |
|-----|----------|
| 200 | Успешно |
| 201 | Создано |
| 404 | Не найдено |
| 422 | Ошибка валидации |

## Ответы сервера
### Успешное создание (201 Created)
```json
{
  "id": 1,
  "title": "Моя первая задача",
  "description": "Тестовое описание",
  "status": "pending",
  "created_at": "2026-03-27T13:34:33.000000Z",
  "updated_at": "2026-03-27T13:34:33.000000Z"
}
```
### Ошибка валидации (422 Unprocessable Entity)
```json
{
  "errors": {
    "title": ["The title field is required."]
  }
}
```
### Задача не найдена (404 Not Found)
```json
{
  "message": "Task not found"
}
```
