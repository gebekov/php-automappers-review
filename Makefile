init: down build up

build: ## Build services.
	docker compose build $(c) --no-cache --progress=plain

up: ## Create and start services.
	docker compose up -d $(c)

stop: ## Stop services.
	docker compose stop $(c)

down: ## Stop and remove containers and volumes.
	docker compose down -v $(c)