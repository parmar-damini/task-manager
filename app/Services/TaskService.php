<?php

namespace App\Services;

use App\Models\Task;
use App\Traits\PaginationTrait;
use App\Exceptions\CustomException;
use App\Http\Resources\Task\Resource;

class TaskService
{
    use PaginationTrait;

    private Task $taskObj;

    public function __construct()
    {
        $this->taskObj = new Task;
    }

    public function collection(array $inputs)
    {
       $tasks = $this->taskObj
        ->filter($inputs['filter'] ?? []);

        return $this->paginationAttribute($tasks);
    }

    public function store(array $inputs)
    {

         $inputs['status'] = $inputs['status'] ?? 'todo';

        $task = $this->taskObj->create($inputs);

        $data = [
            'message' => __('entity.entityCreated', ['entity' => 'Task']),
            'data' => new Resource($this->resource($task->id))
        ];

        return $data;
    }

    public function resource( int $id)
    {
        $task = $this->taskObj->findOrFail($id);

        return $task;
    }

    public function update(object $task, array $inputs)
    {
         if (isset($inputs['status'])) {
            $this->validateStatusTransition($task->status, $inputs['status']);
        }

        $task->update($inputs);

        return [
            'message' =>  __('entity.entityUpdated', ['entity' => 'Task']),
            'data' => new Resource($this->resource($task->id))
        ];
    }

     private function validateStatusTransition( string $current, string $new)
    {
        $allowed = [
            'todo' => ['in_progress'],
            'in_progress' => ['done'],
            'done' => []
        ];

        if (!in_array($new, $allowed[$current])) {
            throw new CustomException(__('message.invalid_status'));
        }
    }

    public function destroy(object $task)
    {
        $task->delete();
        $data['message'] = __('entity.entityDeleted', ['entity' => 'Task']);

        return $data;
    }

}