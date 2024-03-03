<?php

namespace App\Services\ViewComposers;

use App\Models\UsersTask;
use App\Services\Users\UserTaskStatuses;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class UserTaskRating
{
    public function __construct()
    {
    }

    public function compose(View $view): void
    {
        $ratings = Cache::remember('user-rating', 300, function () {
            return UsersTask::query()
                ->selectRaw('user_id, count(task_id) as task_count')
                ->where('status', UserTaskStatuses::SUCCESSFUL_SOLUTION)
                ->with(['user'])
                ->groupBy('user_id')
                ->orderBy('task_count', 'desc')
                ->orderBy('user_id')
                ->limit(10)
                ->get();
        });

        $view->with('ratings', $ratings);
    }
}
