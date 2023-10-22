<?php

declare(strict_types=1);

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $name
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string $uniqId
 * @property Task $task
 */
class Category extends Model
{
    public function task(): HasMany
    {
        return $this->hasMany(Task::class);
    }
}
