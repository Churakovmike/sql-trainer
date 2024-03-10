# test

## сборка бэка
из корня директории backend запустить

` ./vendor/bin/sail up`

либо

`docker-compose up -d`

проект будет доступен по адресу http://localhost:8095/

админка лежит по пути http://localhost:8066/panelofsuperpower/v73#
новые путь к сайту http://localhost:8066

дока по редактору кода CodeMirror:
- https://codemirror.net/docs/guide/
- https://codemirror.net/5/mode/sql/

тестовая sqllite субд лежит под гитом по пути - backend/storage/databaseSamples/testsamples.sqlite
она легко подключается в шторме. ВНИМАНИЕ! все ее изменения лежат под гитом!любые правки необходимо внимательно проверять!



после обновления на сервере обязательно выполнять команду:
```composer post-deploy```

базовое наполнение бд заданиями по сэмплу testsamples
```php artisan tasks:sync``` или ```make sync```


разворот на виртуалке
корневой путь интерпретатора /opt/php/8.2/bin/php
- /opt/php/8.2/bin/php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
- /opt/php/8.2/bin/php -r "if (hash_file('sha384', 'composer-setup.php') === 'e21205b207c3ff031906575712edab6f13eb0b361f2085f1f1237b7126d785e826a450292b6cfd1d64d92e6563bbde02') { echo 'Installer verified'; } else { echo 'Installer corrupt'; unlink('composer-setup.php'); } echo PHP_EOL;"
- /opt/php/8.2/bin/php composer-setup.php
- /opt/php/8.2/bin/php -r "unlink('composer-setup.php');"
- /opt/php/8.2/bin/php composer.phar install

на странице с заданием - структуру БД вставить картиной и не ебать мозг
