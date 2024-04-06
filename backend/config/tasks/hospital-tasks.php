<?php

use App\Services\Tasks\TaskComplexity;
use App\Services\Tasks\TaskTypes;
use App\Shared\Samples\SampleSchemas;
use App\Shared\Categories\BaseCategories;

$tableTaskDescription = <<< END
<p class="material-table-name">Таблица <b>patients</b></p>
<table class="table-material">
<tr class="tr-material">
<td class="td-material">id</td>
<td class="td-material">name</td>
<td class="td-material">birth_date</td>
<td class="td-material">gender</td>
</tr>
</table>
<p class="material-table-name">Таблица <b>doctors</b></p>
<table class="table-material">
<tr class="tr-material">
<td class="td-material">id</td>
<td class="td-material">name</td>
<td class="td-material">specialization_id</td>
</tr>
</table>
<p class="material-table-name">Таблица <b>specializations</b></p>
<table class="table-material">
<tr class="tr-material">
<td class="td-material">id</td>
<td class="td-material">name</td>
</tr>
</table>
<p class="material-table-name">Таблица <b>hospital_ward</b></p>
<table class="table-material">
<tr class="tr-material">
<td class="td-material">id</td>
<td class="td-material">number</td>
<td class="td-material">max_space_count</td>
</tr>
</table>
<p class="material-table-name">Таблица <b>doctors_vacations</b></p>
<table class="table-material">
<tr class="tr-material">
<td class="td-material">id</td>
<td class="td-material">doctor_id</td>
<td class="td-material">started_at</td>
<td class="td-material">ended_at</td>
</tr>
</table>

END;

return [
    'baseTasks' =>
        [
            'name' => 'Вывести имена врачей, которые никогда не ходили в отпуск.',
            'description' => 'Для выполнения задания необходимо вывести имена врачей (<b>name</b>) из таблицы <b>doctors</b>, которые никогда не были в отпуске (таблица <b>doctors_vacations</b>), результат отсортировать по убыванию.',
            'uniqId' => 'hospital#1',
            'complexity' => TaskComplexity::NOVICE,
            'categoryUniqId' => BaseCategories::HOSPITAL->value,
            'type' => TaskTypes::TYPE_SELECT,
            'vip' => 0,
            'solution' => 'select name from doctors where id not in (select doctor_id from doctors_vacations) order by name desc;',
            'sample_schema_name' => SampleSchemas::HOSPITAL_SCHEMA,
            'content' => $tableTaskDescription,
        ],
    [
        'name' => 'Вывести имена и даты рождения пациентов с форматированием',
        'description' => 'Для выполнения задания необходимо имя и дату рождения пациентов таблицы <b>patients</b>. Обратите внимание - дата рождения хранится в виде timestamp, значение при выводе необходимо преобразовать к формату YYYY-MM-DD (пример: 2015-04-02). Результат отсортировать по убыванию даты рождения.',
        'uniqId' => 'hospital#2',
        'complexity' => TaskComplexity::MEDIUM,
        'categoryUniqId' => BaseCategories::HOSPITAL->value,
        'type' => TaskTypes::TYPE_SELECT,
        'vip' => 0,
        'solution' => "select name, DATE(birth_date, 'unixepoch') as birth_date from patients order by birth_date DESC;",
        'sample_schema_name' => SampleSchemas::HOSPITAL_SCHEMA,
        'content' => $tableTaskDescription,
    ],
];
