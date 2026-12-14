up:
	docker compose up -d --build

down:
	docker compose down

# Перезалить дамп с нуля: initdb-скрипты выполняются
# только на пустом томе, поэтому том удаляем (--volumes)
reinit:
	docker compose down -v
	docker compose up -d --build

logs:
	docker compose logs -f app

ps:
	docker compose ps

.PHONY: up down reinit logs ps
