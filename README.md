# Microloans

API для создания и обработки заявок

---
## Установка

### 1. Проверка локальных портов
Закройте процессы или поменяйте порты в `.env.docker`, если заняты.

**Порты на хосте по умолчанию:**
- Redis: 6380
- PostgreSQL: 5433

#### Linux / Mac:
```
lsof -i :6380
lsof -i :5433
```
### Windows (PowerShell):
````
netstat -ano | findstr 6380
netstat -ano | findstr 5433
````

### 2. Запуск контейнеров Docker Compose
````
docker-compose --env-file .env.docker up
````
### 3. Инициализация проекта
Выполняет запуск контейнера приложения, накат миграций, запуск сидов
````
make init
````

Срок выполнения - 2 дня
