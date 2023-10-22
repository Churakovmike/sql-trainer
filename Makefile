bash:
	docker-compose exec backend bash
sync:
	docker-compose exec backend php artisan tasks:sync
