<?php

use App\Services\Tasks\TaskComplexity;
use App\Services\Tasks\TaskTypes;
use App\Shared\Samples\SampleSchemas;
use App\Shared\Categories\BaseCategories;

$tableTaskDescription = <<< END
<p class="material-table-name">Таблица <b>products</b></p>
<table class="table-material">
<tr class="tr-material">
<td class="td-material">id</td>
<td class="td-material">name</td>
<td class="td-material">price</td>
</tr>
</table>
<p class="material-table-name">Таблица <b>clients</b></p>
<table class="table-material">
<tr class="tr-material">
<td class="td-material">id</td>
<td class="td-material">name</td>
<td class="td-material">address</td>
<td class="td-material">age</td>
</tr>
</table>
<p class="material-table-name">Таблица <b>client_products</b></p>
<table class="table-material">
<tr class="tr-material">
<td class="td-material">id</td>
<td class="td-material">client_id</td>
<td class="td-material">product_id</td>
<td class="td-material">count</td>
</tr>
</table>
END;

return [
    'baseTasks' =>
        [
            'name' => 'Получить список товаров больше заданной цены',
            'description' => 'Для выполнения задания необходимо вывести список товаров из таблицы <b>products</b>, стоимость которых больше 450',
            'uniqId' => 'testschema#1',
            'complexity' => TaskComplexity::NOVICE,
            'categoryUniqId' => BaseCategories::CATEGORY_NOVICE_EXERCISE->value,
            'type' => TaskTypes::TYPE_SELECT,
            'vip' => 0,
            'solution' => 'SELECT name from products where price > 450;',
            'sample_schema_name' => SampleSchemas::TEST_SCHEMA,
            'content' => $tableTaskDescription,
        ],
    [
        'name' => 'Подсчитать сколько товаров продается в магазине',
        'description' => 'Для выполнения задания необходимо подсчитать общее количество товаров из таблицы <b>products</b>. Полученную в результате запроса колонку необходимо назвать <b>products_count</b>.',
        'uniqId' => 'testschema#2',
        'complexity' => TaskComplexity::NOVICE,
        'categoryUniqId' => BaseCategories::CATEGORY_NOVICE_EXERCISE->value,
        'type' => TaskTypes::TYPE_SELECT,
        'vip' => 0,
        'solution' => 'SELECT count(1) as products_count from products;',
        'sample_schema_name' => SampleSchemas::TEST_SCHEMA,
        'content' => $tableTaskDescription,
    ],
    [
        'name' => 'Подсчитать сколько товаров продается по цене ниже заданной',
        'description' => 'Для выполнения задания необходимо подсчитать общее количество товаров из таблицы <b>products</b>, цена на которые ниже 1000. Полученную в результате запроса колонку необходимо назвать <b>products_count</b>.',
        'uniqId' => 'testschema#3',
        'complexity' => TaskComplexity::NOVICE,
        'categoryUniqId' => BaseCategories::CATEGORY_NOVICE_EXERCISE->value,
        'type' => TaskTypes::TYPE_SELECT,
        'vip' => 0,
        'solution' => 'SELECT count(1) as products_count from products where price < 1000;',
        'sample_schema_name' => SampleSchemas::TEST_SCHEMA,
        'content' => $tableTaskDescription,
    ],
    [
        'name' => 'Вывести список клиентов по возрасту',
        'description' => 'Для выполнения задания необходимо вывести имя (<b>name</b>) и возраст (<b>age</b>) клиентов из таблицы <b>clients</b> по убыванию возраста.',
        'uniqId' => 'testschema#4',
        'complexity' => TaskComplexity::NOVICE,
        'categoryUniqId' => BaseCategories::CATEGORY_NOVICE_EXERCISE->value,
        'type' => TaskTypes::TYPE_SELECT,
        'vip' => 0,
        'solution' => 'select name, age from clients order by age desc;',
        'sample_schema_name' => SampleSchemas::TEST_SCHEMA,
        'content' => $tableTaskDescription,
    ],
    [
        'name' => 'Узнать сколько клиентов старше 30 лет',
        'description' => 'Для выполнения задания необходимо вывести количество клиентов из таблицы <b>clients</b> которые старше 30 лет. Результат поместить в поле <b>clients_count</b>',
        'uniqId' => 'testschema#5',
        'complexity' => TaskComplexity::NOVICE,
        'categoryUniqId' => BaseCategories::CATEGORY_NOVICE_EXERCISE->value,
        'type' => TaskTypes::TYPE_SELECT,
        'vip' => 0,
        'solution' => 'select count(1) as clients_count from clients where age > 30;',
        'sample_schema_name' => SampleSchemas::TEST_SCHEMA,
        'content' => $tableTaskDescription,
    ],
    [
        'name' => 'Вывести список клиентов по условию',
        'description' => 'Для выполнения задания необходимо вывести имя клиентов (<b>name</b>) из таблицы <b>clients</b>, которые никогда не совершали покупок (таблица <b>client_products</b>). Полученный результат отсортировать по убыванию',
        'uniqId' => 'testschema#6',
        'complexity' => TaskComplexity::MEDIUM,
        'categoryUniqId' => BaseCategories::CATEGORY_NOVICE_EXERCISE->value,
        'type' => TaskTypes::TYPE_SELECT,
        'vip' => 0,
        'solution' => 'select name from clients where id not in (select client_id from client_products) order by name desc;',
        'sample_schema_name' => SampleSchemas::TEST_SCHEMA,
        'content' => $tableTaskDescription,
    ],
    [
        'name' => 'Подсчитать количество купленного товара каждым пользователем',
        'description' => 'Для выполнения задания необходимо вывести имена клиентов (<b>name</b>) из таблицы <b>clients</b> которые хоть раз совершали покупку, и количество их покупок (<b>products_count</b>) из таблицы <b>client_products</b>. Полученный результат отсортировать по возрастанию количества покупок.',
        'uniqId' => 'testschema#7',
        'complexity' => TaskComplexity::MEDIUM,
        'categoryUniqId' => BaseCategories::CATEGORY_NOVICE_EXERCISE->value,
        'type' => TaskTypes::TYPE_SELECT,
        'vip' => 0,
        'solution' => 'select clients.name, sum(cp.count) as products_count from clients inner join client_products cp on clients.id = cp.client_id group by clients.id order by products_count asc;',
        'sample_schema_name' => SampleSchemas::TEST_SCHEMA,
        'content' => $tableTaskDescription,
    ],
    [
        'name' => 'Получить список непроданных товаров',
        'description' => 'Для выполнения задания необходимо вывести <b>id</b> и <b>name</b> товаров из таблицы <b>products</b>, которые никто не покупал. Список проданных товаров находится в таблице <b>client_products</b>. Полученный результат отсортировать по возрастанию <b>id</b>.',
        'uniqId' => 'testschema#8',
        'complexity' => TaskComplexity::MEDIUM,
        'categoryUniqId' => BaseCategories::CATEGORY_NOVICE_EXERCISE->value,
        'type' => TaskTypes::TYPE_SELECT,
        'vip' => 0,
        'solution' => 'select id, name from products where id not in (select product_id from client_products) order by id asc;',
        'sample_schema_name' => SampleSchemas::TEST_SCHEMA,
        'content' => $tableTaskDescription,
    ],
    [
        'name' => 'Получить список непроданных товаров',
        'description' => 'Для выполнения задания необходимо вывести <b>id</b> и <b>name</b> товаров из таблицы <b>products</b>, которые никто не покупал. Список проданных товаров находится в таблице <b>client_products</b>. Полученный результат отсортировать по возрастанию <b>id</b>.',
        'uniqId' => 'testschema#9',
        'complexity' => TaskComplexity::MEDIUM,
        'categoryUniqId' => BaseCategories::CATEGORY_NOVICE_EXERCISE->value,
        'type' => TaskTypes::TYPE_SELECT,
        'vip' => 0,
        'solution' => 'select id, name from products where id not in (select product_id from client_products) order by id asc;',
        'sample_schema_name' => SampleSchemas::TEST_SCHEMA,
        'content' => $tableTaskDescription,
    ],
];
