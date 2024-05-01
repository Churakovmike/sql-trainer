bash:
	docker-compose exec backend bash
sync:
	docker-compose exec backend php artisan tasks:sync
prod-migrate:
	/opt/php/8.2/bin/php backend/artisan migrate
addgit:
	eval `ssh-agent -s`
	ssh-add ~/.ssh/id_github_sqltrainer
