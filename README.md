# Приложение для работы с задачами (PHP / Laravel)

## Настройка базы данных:

```bash
cp .env.example .env
```

Отредактируйте .env файл(настройка почты)

```
#тестовый email-получатель
TEST_EMAIL=admin@example.com

#настройка почты
MAIL_MAILER=log
MAIL_SCHEME=null
MAIL_HOST=127.0.0.1
MAIL_PORT=2525
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"
```


## Локальный запуск:
```bash
docker compose up app-webserver
docker compose run --rm composer install
docker compose run --rm artisan migrate
docker compose run --rm artisan db:seed
```

## API Endpoints

### Регистрация

Base url: `http://tasks.loc/api`

```bash
POST /register
Content-Type: application/json

{
  "name": "Test User",
  "email": "user@example.com",
  "password": "password",
  "password_confirmation": "password"
}
```
### Аутентификация

```bash
POST /login
Content-Type: application/json

{
  "email": "user@example.com",
  "password": "password"
}
```

### Создать задачу

```bash
POST /projects/{{project_id}}/tasks
Authorization: Bearer {token}
Content-Type: multipart/form-data

title: Новая задача
description: Описание задачи
status: planned
due_date: 2024-12-31 23:59:59
assignee_id: 1
attachment: [file]
```

### Получить список задач проекта с фильтрацией

```bash
GET /projects/{{project_id}}/tasks?status=planned&assignee_id=1&due_date=2025-12-31
Authorization: Bearer {token}
```

### Получить задачу

```bash
GET /tasks/{{task_id}}
Authorization: Bearer {token}
```

### Обновить задачу

```bash
PUT /tasks/{{task_id}}
Authorization: Bearer {token}
Content-Type: multipart/form-data

title: Обновленный заголовок
status: in_progress
```

### Удалить задачу

```bash
DELETE /tasks/{{task_id}}
Authorization: Bearer {token}
```

## Запуск тестирования

```bash
docker compose run --rm artisan api:test

```

