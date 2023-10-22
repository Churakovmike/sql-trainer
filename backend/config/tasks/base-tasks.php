<?php

use App\Services\Tasks\TaskComplexity;
use App\Services\Tasks\TaskTypes;
use App\Shared\Samples\SampleSchemas;
use App\Shared\Categories\BaseCategories;

$tableTaskDescription = <<< END
<p>Структура таблиц для задания</p>
<p>Таблица <b>products</b></p>
<table class="table-material">
<tr class="tr-material">
<td class="td-material">id</td>
<td class="td-material">name</td>
<td class="td-material">price</td>
</tr>
</table>
<br/>
<p>Таблица <b>clients</b></p>
<table class="table-material">
<tr class="tr-material">
<td class="td-material">id</td>
<td class="td-material">name</td>
<td class="td-material">address</td>
<td class="td-material">age</td>
</tr>
</table>
<br/>
<p>Таблица <b>client_products</b></p>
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
];
