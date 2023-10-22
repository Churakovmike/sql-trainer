<?php

namespace App\Http\Controllers\Admin;

use App\Models\Task;
use App\Models\TasksMaterial;
use App\Services\Admin\CategoryService;
use App\Services\Admin\TaskService;
use App\Shared\Samples\SampleSchemas;
use App\Shared\Session\SessionKeys;
use App\Shared\Urls\UrlGenerator;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rules\Enum;

final readonly class TaskController extends AdminController
{
    public function __construct(private TaskService $taskService, private CategoryService $categoryService)
    {
    }

    public function index(): Renderable
    {
        return view('admin.tasks.index', [
            'tasks' => $this->taskService->getAllWithPaginator(),
        ]);
    }

    public function show(int $id): Renderable|RedirectResponse
    {
        $task = $this->taskService->getById($id);
        if (is_null($task)) {
            Session::put(SessionKeys::ERROR_MESSAGE->value, "Задание с id: $id не найдено");

            return redirect()->back();
        }

        return view('admin.tasks.show', [
            'task' => $task,
            'categories' => $this->categoryService->getForSelect(),
        ]);
    }

    public function update(int $id, Request $request): Renderable|RedirectResponse
    {
        $task = $this->taskService->getById($id);
        if (is_null($task)) {
            Session::put(SessionKeys::ERROR_MESSAGE->value, "Задание с id: $id не найдено");

            return redirect()->back();
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:256', 'min:10'],
            'complexity' => ['required', 'integer', 'min:0', 'max:3'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'description' => ['required', 'string', 'min: 10', 'max:2048'],
            'type' => ['required', 'string', 'min:0', 'max:3'],
            'vip' => ['required', 'integer', 'min:0', 'max:1'],
            'content' => ['required', 'string', 'min:10', 'max:2048'],
            'solution' => ['required', 'string', 'min:2', 'max:2048'],
            'sample_schema_name' => ['required', new Enum(SampleSchemas::class)],
            'uniqId' => ['required', 'string', 'min:5', 'max:64'],
        ]);

        try {
            DB::beginTransaction();
            $task->name = $validated['name'] ?? $task->name;
            $task->complexity = $validated['complexity'] ?? $task->complexity;
            $task->category_id = $validated['category_id'] ?? $task->category_id;
            $task->description = $validated['description'] ?? $task->description;
            $task->type = $validated['type'] ?? $task->type;
            $task->vip = $validated['vip'] ?? $task->vip;
            $task->uniqId = $validated['uniqId'] ?? $task->uniqId;
            $task->save();

            if (!$task->tasksMaterial) {
                $task->tasksMaterial = new TasksMaterial();
                $task->tasksMaterial->task_id = $task->id;
            }

            $task->tasksMaterial->content = $validated['content'] ?? $task->tasksMaterial->content;
            $task->tasksMaterial->solution = $validated['solution'] ?? $task->tasksMaterial->solution;
            $task->tasksMaterial->sample_schema_name = $validated['sample_schema_name'] ?? $task->tasksMaterial->sample_schema_name;
            $task->tasksMaterial->save();
            DB::commit();
        } catch (\Throwable $exception) {
            DB::rollBack();
            Session::put(SessionKeys::ERROR_MESSAGE->value, 'Ошибка при обновлении: ' . $exception->getMessage());
        }

        Session::put(SessionKeys::SUCCESS_MESSAGE->value, 'Задание успешно обновлено');

        return view('admin.tasks.show', [
            'task' => $task,
            'postData' => Session::getOldInput(),
            'categories' => $this->categoryService->getForSelect(),
        ]);
    }

    public function store(Request $request): Renderable|RedirectResponse
    {
        $task = null;

        if ($request->isMethod('post')) {
            $validated = $request->validate([
                'name' => ['required', 'string', 'max:256', 'min:10'],
                'complexity' => ['required', 'integer', 'min:0', 'max:3'],
                'category_id' => ['required', 'integer', 'exists:categories,id'],
                'description' => ['required', 'string', 'min: 10', 'max:2048'],
                'type' => ['required', 'string', 'min:0', 'max:3'],
                'vip' => ['required', 'integer', 'min:0', 'max:1'],
                'content' => ['required', 'string', 'min:10', 'max:2048'],
                'solution' => ['required', 'string', 'min:2', 'max:2048'],
                'sample_schema_name' => ['required', new Enum(SampleSchemas::class)],
                'uniqId' => ['required', 'string', 'min:5', 'max:64'],
            ]);

            try {
                DB::beginTransaction();
                $task = new Task();
                $task->name = $validated['name'];
                $task->complexity = $validated['complexity'];
                $task->category_id = $validated['category_id'];
                $task->description = $validated['description'];
                $task->type = $validated['type'];
                $task->vip = $validated['vip'];
                $task->uniqId = $validated['uniqId'];
                $task->save();

                $taskMaterial = new TasksMaterial();
                $taskMaterial->task_id = $task->id;
                $taskMaterial->content = '';
                $taskMaterial->solution = '';
                $taskMaterial->sample_schema_name = '';

                DB::commit();
            } catch (\Throwable $exception) {
                DB::rollBack();
                Session::put(SessionKeys::ERROR_MESSAGE->value, 'Ошибка при создании: ' . $exception->getMessage());
            }

            Session::put(SessionKeys::SUCCESS_MESSAGE->value, "Задание '$task->name' успешно создано");

            return redirect()->to(UrlGenerator::generateAdminUrl("tasks/$task->id"));
        }

        return view('admin.tasks.show', [
            'task' => $task,
            'postData' => Session::getOldInput(),
            'categories' => $this->categoryService->getForSelect(),
        ]);
    }
}
