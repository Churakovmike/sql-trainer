<?php

namespace App\Services\Tasks;

enum TaskTypes: int
{
    // тип только выборок
    case TYPE_SELECT = 0;
    // тип для заданий с обновлением данных
    case TYPE_UPDATE_DATA = 1;
    //тип с обновлением структуры таблиц
    case TYPE_ALTER_TABLE = 2;
}
