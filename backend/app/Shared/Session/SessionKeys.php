<?php

namespace App\Shared\Session;

enum SessionKeys: string
{
    case ERROR_MESSAGE = 'errorMessage';
    case SUCCESS_MESSAGE = 'successMessage';
}
