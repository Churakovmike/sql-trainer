<?php

declare(strict_types=1);

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $task_id
 * @property string $content
 * @property string $solution
 * @property string $sample_schema_name
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Task $task
 */
class TasksMaterial extends Model
{
    protected $table = 'tasks_material';

    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }
}
