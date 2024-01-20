<?php

declare(strict_types=1);

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property string $title
 * @property string $chpu
 * @property string $description
 * @property string $content
 * @property int $status
 * @property int $views_count
 * @property int $user_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property User $user
 */
class Article extends Model
{
    public function user(): BelongsTo|User
    {
        return $this->belongsTo(User::class);
    }
}
