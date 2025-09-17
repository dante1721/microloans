# Makefile
PHP_CONTAINER=microloans_php

.PHONY: init composer migrate seed

init: composer migrate seed
	@echo "✅ Инициализация завершена!"

# Устанавливаем зависимости через Composer
composer:
	@echo "🔄 Устанавливаем зависимости Composer..."
	docker exec -it $(PHP_CONTAINER) composer install

# Запускаем миграции Yii
migrate:
	@echo "🔄 Применяем миграции..."
	docker exec -it $(PHP_CONTAINER) ./yii migrate --interactive=0

# Запускаем сиды
seed:
	@echo "🔄 Применяем сиды..."
	docker exec -it $(PHP_CONTAINER) ./yii seed/all
