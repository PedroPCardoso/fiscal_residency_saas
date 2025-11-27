# Makefile
.PHONY: help install up down restart logs shell migrate seed test

help: ## Mostra esta ajuda
	@grep -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) | sort | awk 'BEGIN {FS = ":.*?## "}; {printf "\033[36m%-20s\033[0m %s\n", $$1, $$2}'

install: ## Instala o projeto completo
	@echo "🚀 Instalando projeto..."
	cp .env.example .env
	docker-compose up -d
	docker-compose exec php composer install
	docker-compose exec php php artisan key:generate
	docker-compose exec php php artisan migrate
	cd frontend && npm install
	@echo "✅ Instalação concluída!"

up: ## Inicia os containers
	docker-compose up -d

down: ## Para os containers
	docker-compose down

restart: ## Reinicia os containers
	docker-compose restart

logs: ## Mostra os logs
	docker-compose logs -f

shell: ## Acessa o shell do container PHP
	docker-compose exec php bash

migrate: ## Executa as migrations
	docker-compose exec php php artisan migrate

seed: ## Executa os seeders
	docker-compose exec php php artisan db:seed

test: ## Executa os testes
	docker-compose exec php php artisan test

fresh: ## Reseta o banco e executa migrations
	docker-compose exec php php artisan migrate:fresh --seed