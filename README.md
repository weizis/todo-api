
# Todo API

REST API и веб-интерфейс для управления списком задач.

Проект разработан в рамках тестового задания для Effective Mobile.

## Функциональность

- Создание задач
- Получение списка задач
- Просмотр отдельной задачи
- Редактирование задач
- Изменение статуса выполнения
- Удаление задач
- Валидация входных данных
- Управление задачами через веб-интерфейс

## Технологии

- PHP 8.4
- Laravel 11
- SQLite
- REST API
- JSON
- Composer

## API

| Метод | Endpoint | Описание |
|---|---|---|
| GET | /api/tasks | Получение всех задач |
| POST | /api/tasks | Создание задачи |
| GET | /api/tasks/{id} | Получение задачи |
| PUT | /api/tasks/{id} | Обновление задачи |
| DELETE | /api/tasks/{id} | Удаление задачи |

## Статусы задач

- pending
- in_progress
- completed

## Установка

```bash
git clone https://github.com/weizis/todo-api.git
cd todo-api
composer install
```

Создать файл .env на основе .env.example.

```bash
php artisan key:generate
```

Создать файл database/database.sqlite и указать путь к нему в конфигурации .env.

```bash
php artisan migrate
php artisan serve
```

## Веб-интерфейс

После запуска приложение доступно по адресу:

http://127.0.0.1:8000/tasks

## Пример запроса

```json
{
  "title": "New task",
  "description": "Task description",
  "status": "pending"
}
```

## Цель проекта

Практическое изучение PHP, Laravel, разработки REST API и взаимодействия приложения с базой данных.
