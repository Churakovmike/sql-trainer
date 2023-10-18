<?php

namespace App\Services\Users;

enum UserTaskStatuses: int
{
    //успешное решение задачи
    case SUCCESSFUL_SOLUTION = 10;
    //попытка решить задачу
    case TRY_SOLUTION = 5;
}
