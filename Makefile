# Technopolis HR Platform - Makefile

.PHONY: help up down rebuild migrate seed test clean logs shell

# Цвета для вывода
GREEN=\033[0;32m
YELLOW=\033[1;33m
RED=\033[0;31m
NC=\033[0m # No Color

help: ## Показать справку
	@echo "$(GREEN)Technopolis HR Platform - Управление проектом$(NC)"
	@echo ""
	@echo "$(YELLOW)Доступные команды:$(NC)"
	@grep -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) | sort | awk 'BEGIN {FS = ":.*?## "}; {printf "  $(GREEN)%-15s$(NC) %s\n", $$1, $$2}'

up: ## Запустить контейнеры
	@echo "$(GREEN)Запуск контейнеров...$(NC)"
	@cp .env.docker .env
	@docker compose up -d
	@echo "$(GREEN)Контейнеры запущены!$(NC)"
	@echo "$(YELLOW)Приложение доступно по адресу: http://localhost:8000$(NC)"

down: ## Остановить контейнеры
	@echo "$(RED)Остановка контейнеров...$(NC)"
	@docker compose down
	@echo "$(GREEN)Контейнеры остановлены!$(NC)"

rebuild: ## Пересобрать и перезапустить контейнеры
	@echo "$(YELLOW)Пересборка контейнеров...$(NC)"
	@docker compose down
	@docker compose build --no-cache
	@docker compose up -d
	@echo "$(GREEN)Контейнеры пересобраны и запущены!$(NC)"

migrate: ## Запустить миграции
	@echo "$(GREEN)Запуск миграций...$(NC)"
	@docker compose exec php php artisan migrate --force
	@echo "$(GREEN)Миграции выполнены!$(NC)"

seed: ## Заполнить базу тестовыми данными
	@echo "$(GREEN)Заполнение базы тестовыми данными...$(NC)"
	@docker compose exec php php artisan db:seed --force
	@echo "$(GREEN)База заполнена тестовыми данными!$(NC)"

fresh: ## Очистить и пересоздать базу данных
	@echo "$(YELLOW)Очистка и пересоздание базы данных...$(NC)"
	@docker compose exec php php artisan migrate:fresh --seed --force
	@echo "$(GREEN)База данных пересоздана!$(NC)"

test: ## Запустить тесты
	@echo "$(GREEN)Запуск тестов...$(NC)"
	@docker compose exec php php artisan test
	@echo "$(GREEN)Тесты завершены!$(NC)"

clean: ## Очистить все (контейнеры, volumes, кэш)
	@echo "$(RED)Очистка всех данных...$(NC)"
	@docker compose down -v
	@docker system prune -f
	@docker volume prune -f
	@echo "$(GREEN)Очистка завершена!$(NC)"

logs: ## Показать логи контейнеров
	@docker compose logs -f

shell: ## Подключиться к PHP контейнеру
	@docker compose exec php sh

mysql: ## Подключиться к MySQL
	@docker compose exec mysql mysql -u technopolis -p technopolis_hr

install: ## Установить зависимости
	@echo "$(GREEN)Установка зависимостей...$(NC)"
	@docker compose exec php composer install --no-dev --optimize-autoloader
	@echo "$(GREEN)Зависимости установлены!$(NC)"

key: ## Сгенерировать ключ приложения
	@echo "$(GREEN)Генерация ключа приложения...$(NC)"
	@docker compose exec php php artisan key:generate
	@echo "$(GREEN)Ключ приложения сгенерирован!$(NC)"

storage-link: ## Создать символическую ссылку на storage
	@echo "$(GREEN)Создание символической ссылки на storage...$(NC)"
	@docker compose exec php php artisan storage:link
	@echo "$(GREEN)Символическая ссылка создана!$(NC)"

# Команды для разработки
dev-up: ## Запустить в режиме разработки
	@echo "$(GREEN)Запуск в режиме разработки...$(NC)"
	@cp .env.docker .env
	@docker compose up -d
	@make key
	@make migrate
	@make seed
	@echo "$(GREEN)Режим разработки запущен!$(NC)"
	@echo "$(YELLOW)Приложение доступно по адресу: http://localhost:8000$(NC)"

# Команды для продакшена
prod-build: ## Сборка для продакшена
	@echo "$(GREEN)Сборка для продакшена...$(NC)"
	@docker compose -f docker-compose.yml -f docker-compose.prod.yml build
	@echo "$(GREEN)Сборка для продакшена завершена!$(NC)"

prod-up: ## Запуск в продакшене
	@echo "$(GREEN)Запуск в продакшене...$(NC)"
	@docker compose -f docker-compose.yml -f docker-compose.prod.yml up -d
	@echo "$(GREEN)Продакшен запущен!$(NC)"
