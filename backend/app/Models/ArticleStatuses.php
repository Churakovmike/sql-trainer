<?php

declare(strict_types=1);

namespace App\Models;

enum ArticleStatuses: int
{
    //черновик, все новые статьи в этом статусе
    case DRAFT = 0;
    //опубликована и доступна, в этот статус переводим руками
    case PUBLISHED = 10;
}
