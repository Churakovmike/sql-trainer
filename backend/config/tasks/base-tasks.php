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
            'name' => 'Подсчитать количество товаров по цене',
            'description' => 'Для выполнения задания необходимо подсчитать количество товаров, стоимость которых больше 450',
            'uniqId' => 'productGetCount#1',
            'complexity' => TaskComplexity::NOVICE,
            'categoryUniqId' => BaseCategories::CATEGORY_NOVICE_EXERCISE->value,
            'type' => TaskTypes::TYPE_SELECT,
            'vip' => 0,
            'solution' => 'SELECT name from products where price > 450;',
            'sample_schema_name' => SampleSchemas::TEST_SCHEMA,
            'content' => $tableTaskDescription,
        ],
];
