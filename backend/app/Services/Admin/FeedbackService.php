<?php

namespace App\Services\Admin;

use App\Models\Feedback;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

class FeedbackService
{
    public function getAllWithPaginator(): LengthAwarePaginator
    {
        return Feedback::query()
            ->orderBy('id', 'desc')
            ->paginate();
    }

    public function getById(int $id): Feedback|Model|null
    {
        return Feedback::query()
            ->where('id', $id)
            ->first();
    }
}
