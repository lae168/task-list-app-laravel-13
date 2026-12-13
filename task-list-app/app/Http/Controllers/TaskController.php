<?php

namespace App\Http\Controllers;

use App\Contracts\Services\TaskServiceInterface;
use App\Http\Requests\StoreOrUpdateTaskRequest;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TaskController extends Controller
{
    /**
     * @var TaskServiceInterface
     */
    private $taskService;

    /**
     * TaskController constructor.
     *
     * @param TaskServiceInterface $taskService
     */
    public function __construct(TaskServiceInterface $taskService)
    {
        $this->taskService = $taskService;
    }
    public function index(): View
    {
        $tasks = $this->taskService->all();

        return view('tasks.index', compact('tasks'));
    }

    public function create(): View
    {
        return view('tasks.create');
    }

    public function store(StoreOrUpdateTaskRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $this->taskService->create($validated);

        return redirect()->route('tasks.index')->with('success', 'Task created.');
    }

    public function edit(Task $task): View
    {
        return view('tasks.edit', compact('task'));
    }

    public function update(StoreOrUpdateTaskRequest $request, Task $task): RedirectResponse
    {
        $validated = $request->validated();

        $this->taskService->update($task->id, $validated);

        return redirect()->route('tasks.index')->with('success', 'Task updated.');
    }

    public function delete(Task $task): RedirectResponse
    {
        $this->taskService->delete($task->id);

        return redirect()->route('tasks.index')->with('success', 'Task deleted.');
    }
}
