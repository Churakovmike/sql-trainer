<?php

declare(strict_types=1);

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @property int $id
 * @property string $name
 * @property int $complexity
 * @property int $category_id
 * @property string $description
 * @property int $type
 * @property boolean $vip
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string $uniqId
 * @property UsersTask $usersTask
 * @property TasksMaterial $tasksMaterial
 * @property Category $category
 * @property TaskState|null $taskState
 */
class Task extends Model
{
    public function usersTask(): HasMany
    {
        return $this->hasMany(UsersTask::class);
    }

    public function tasksMaterial(): HasOne
    {
        return $this->hasOne(TasksMaterial::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function taskState(): HasOne
    {
        return $this->hasOne(TaskState::class);
    }
}
