<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Services\Admin\UserService;
use App\Shared\Session\SessionKeys;
use App\Shared\Urls\UrlGenerator;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

final readonly class UserController extends AdminController
{
    public function __construct(private UserService $userService)
    {
    }

    public function index(): Renderable
    {
        return view('admin.users.index', [
            'users' => $this->userService->getAllWithPaginator(),
        ]);
    }

    public function show(int $id): Renderable|RedirectResponse
    {
        $user = $this->userService->getById($id);
        if (is_null($user)) {
            Session::put(SessionKeys::ERROR_MESSAGE->value, "Пользователь с id: $id не найден");

            return redirect()->back();
        }

        return view('admin.users.show', [
            'user' => $user,
        ]);
    }

    public function update(int $id, Request $request): Renderable|RedirectResponse
    {
        $user = $this->userService->getById($id);
        if (is_null($user)) {
            Session::put(SessionKeys::ERROR_MESSAGE->value, "Пользователь с id: $id не найден");

            return redirect()->back();
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:64', 'min:5'],
            'email' => ['required', 'string', 'max:64', 'min:7'],
            'password' => ['nullable', 'string', 'min:8', 'max:128'],
            'vip' => ['required', 'integer', 'max:30', 'min:0'],
            'role' => ['required', 'string', 'nullable', 'in:user,admin'],
        ]);

        $user->name = $validated['name'] ?? $user->name;
        $user->email = $validated['email'] ?? $user->email;
        $user->password = $validated['password'] ? Hash::make($validated['password']) : $user->password;
        $user->vip = $validated['vip'] ?? $user->vip;
        $user->role = $validated['role'] ?? $user->role;
        $user->save();

        Session::put(SessionKeys::SUCCESS_MESSAGE->value, 'Пользователь успешно обновлен');

        return view('admin.users.show', [
            'user' => $user,
            'postData' => Session::getOldInput(),
        ]);
    }

    public function store(Request $request): Renderable|RedirectResponse
    {
        $user = null;

        if ($request->isMethod('post')) {
            $validated = $request->validate([
                'name' => ['required', 'string', 'max:64', 'min:5'],
                'email' => ['required', 'string', 'max:64', 'min:7'],
                'password' => ['required', 'string', 'min:8', 'max:128'],
                'vip' => ['required', 'integer', 'max:30', 'min:0'],
                'role' => ['required', 'string', 'nullable', 'in:user,admin'],
            ]);

            $user = new User();
            $user->name = $validated['name'];
            $user->email = $validated['email'];
            $user->password = Hash::make($validated['password']);
            $user->vip = $validated['vip'];
            $user->role = $validated['role'];
            $user->save();

            Session::put(SessionKeys::SUCCESS_MESSAGE->value, "Пользователь '$user->name' успешно создан");

            return redirect()->to(UrlGenerator::generateAdminUrl("users/$user->id"));
        }

        return view('admin.users.show', [
            'user' => $user,
            'postData' => Session::getOldInput(),
        ]);
    }
}
