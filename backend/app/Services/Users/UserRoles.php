<?php

namespace App\Services\Users;

enum UserRoles: string
{
    //роль для обычных пользователей
    case USER = 'user';
    //роль для доступа к админке
    case ADMIN = 'admin';
}
