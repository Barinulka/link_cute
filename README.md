# link_cute

## Подготовка проекта к локальной работе

### Сборка и запуск контейнера:
```shell
docker compose up -d --build
```

### Установка зависимостей через Composer внутри контейнера:
```shell
docker compose exec app composer install
```

### Проверка состояния:
```shell
docker compose ps
```

### Проверка PHP, Composer и Symfony:
```shell
docker compose exec app php -m
docker compose exec app composer --version
docker compose exec app php bin/console about
```

### Полезные команды для диагностики
```shell
docker compose logs nginx
docker compose logs app
docker compose logs db
```


## Тесты
### Запуск phpunit тестов
```shell
docker compose exec app php bin/phpunit
```
