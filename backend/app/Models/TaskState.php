<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $task_id
 * @property int $completion_count
 * @property int $attempts_count
 * @property Carbon $created_at
 * @property Carbon $updated_at
 */
class TaskState extends Model
{
    protected $table = 'tasks_state';
}
