<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $user_id
 * @property string $feedback_title
 * @property string $feedback
 * @property string $email
 * @property Carbon $created_at
 * @property Carbon $updated_at
 */
class Feedback extends Model
{
    protected $table = 'feedback';
}
