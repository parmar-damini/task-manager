<?php

namespace App\Livewire\Tasks;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Task;
use App\Services\TaskService;
use App\Exceptions\CustomException;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;

class TaskManager extends Component
{
    use WithPagination;

    private TaskService $taskService;

    public $statusFilter = null;
    public $priorityFilter = null;
    public $search = '';
    public $sortBy = '-created_at';

    public $title = '';
    public $description = '';
    public $priority = 'medium';
    public $due_date = '';
    public $status = 'todo';

    protected $rules = [
        'title' => 'required|min:3',
        'description' => 'nullable|string',
        'priority' => 'required|in:low,medium,high',
        'due_date' => ['required', 'date', 'after_or_equal:today'],
    ];

    public function mount()
    {
        $this->taskService = new TaskService();
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedSortBy()
    {
        $this->resetPage();
    }

    public function filterByStatus($status)
    {
        $this->statusFilter = $this->statusFilter === $status ? null : $status;
        $this->resetPage();
    }

    public function filterByPriority($priority)
    {
        $this->priorityFilter = $this->priorityFilter === $priority ? null : $priority;
        $this->resetPage();
    }

    public function openCreateForm()
    {
        $this->resetForm();
        $this->showForm = true;
        $this->isEditing = false;
    }

    public function openEditForm($taskId)
    {
        $task = Task::findOrFail($taskId);
        $this->editingTaskId = $taskId;
        $this->title = $task->title;
        $this->description = $task->description;
        $this->priority = $task->priority;
        $this->due_date = $task->due_date;
        $this->status = $task->status;
        $this->showForm = true;
        $this->isEditing = true;
    }

    public function closeForm()
    {
        $this->showForm = false;
        $this->resetForm();
    }

    public function viewTask($taskId)
    {
        $this->selectedTask = $this->taskService->resource($taskId);
        $this->showDetail = true;
    }

    public function closeDetail()
    {
        $this->showDetail = false;
        $this->selectedTask = null;
    }


    private function createTask()
    {
        $this->validate();

        $data = [
            'title' => $this->title,
            'description' => $this->description,
            'priority' => $this->priority,
            'due_date' => $this->due_date,
            'status' => 'todo',
        ];

        $result = $this->taskService->store($data);
        $this->dispatch('notify', ['message' => $result['message'], 'type' => 'success']);
    }

    private function validateHighPriorityDeadline()
    {
        if (
            $this->priority === 'high' &&
            $this->due_date &&
            Carbon::parse($this->due_date)->gt(now()->addDays(7))
        ) {
            $this->addError('due_date', 'High priority tasks must be within 7 days.');
        }
    }

    private function resetForm()
    {
        $this->title = '';
        $this->description = '';
        $this->priority = 'medium';
        $this->due_date = '';
        $this->status = 'todo';
        $this->editingTaskId = null;
        $this->resetErrorBag();
    }

    public function render()
    {
        $filters = array_filter([
            'status' => $this->statusFilter,
            'priority' => $this->priorityFilter,
            'search' => $this->search,
        ]);

        $tasks = Task::filter($filters)->sort($this->sortBy)->paginate(10);

        return view('livewire.tasks.task-manager', [
            'tasks' => $tasks,
            'statusFilter' => $this->statusFilter,
            'priorityFilter' => $this->priorityFilter,
            'search' => $this->search,
            'sortBy' => $this->sortBy
        ]);
    }
}
