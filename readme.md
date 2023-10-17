# test

## сборка бэка
из корня директории backend запустить

` ./vendor/bin/sail up`

проект будет доступен по адресу http://localhost:8095/

для админки необходимо отдельно накатить миграции
`php artisan voyager:install`

затем необходимо создать своего локально админа для доступа в админку

`php artisan voyager:admin your@email.com --create`

