<?php

namespace App\Services\Admin;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

class UserService
{
    public function getAllWithPaginator(): LengthAwarePaginator
    {
        return User::query()
            ->orderBy('id', 'desc')
            ->paginate();
    }

    public function getById(int $id): User|Model|null
    {
        return User::query()
            ->where('id', $id)
            ->first();
    }
}
