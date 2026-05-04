<?php

namespace App\Http\Controllers\Api;

use App\Models\Task;
use Illuminate\Http\Request;
use App\Traits\ApiResponser;
use App\Services\TaskService;
use App\Http\Controllers\Controller;
use App\Http\Resources\Task\Resource;
use App\Http\Resources\Task\Collection;
use App\Http\Requests\Task\UpdateStatus;
use App\Http\Requests\Task\Request as TaskRequest;

class TaskController extends Controller
{
    use ApiResponser;

    private TaskService $taskService;

    public function __construct()
    {
        $this->taskService = new TaskService;
    }

    public function index(Request $request)
    {
        $tasks = $this->taskService->collection($request->all());

        return $this->collection(new Collection($tasks));
    }

     public function store(TaskRequest $request)
    {
        $data = $this->taskService->store($request->validated());

        return $this->success($data);
    }

    public function show(Task $task)
    {
        $task = $this->taskService->resource($task->id);

        return $this->resource(new Resource($task));
    }

     public function update(Task $task, UpdateStatus $request)
    {
        $data = $this->taskService->update($task, $request->validated());

        return $this->success($data);
    }

    public function destroy(Task $task)
    {
        $data = $this->taskService->destroy($task);

        return $this->success($data);
    }
}
