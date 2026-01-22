.PHONY: up down restart fresh build logs backend frontend artisan composer npm

# Docker
up:
	docker-compose up -d

down:
	docker-compose down

restart: down up

fresh:
	docker-compose down -v
	docker-compose up -d

build:
	docker-compose build

logs:
	docker-compose logs -f

# Backend
backend:
	docker-compose exec backend $(filter-out $@,$(MAKECMDGOALS))

artisan:
	docker-compose exec backend php artisan $(filter-out $@,$(MAKECMDGOALS))

composer:
	docker-compose exec backend composer $(filter-out $@,$(MAKECMDGOALS))

# Frontend
frontend:
	docker-compose exec frontend $(filter-out $@,$(MAKECMDGOALS))

npm:
	docker-compose exec frontend npm $(filter-out $@,$(MAKECMDGOALS))

%:
	@:
