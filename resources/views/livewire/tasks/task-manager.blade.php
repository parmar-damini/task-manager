@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Task Manager</h1>
                <p class="mt-1 text-gray-500">Manage your tasks efficiently</p>
            </div>
            <button wire:click="openCreateForm"
                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                + New Task
            </button>
        </div>

        <!-- Search and Filters -->
        <div class="bg-white rounded-lg shadow mb-6 p-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <input wire:model.live="search" type="text" placeholder="Search tasks..."
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" />
                </div>

                <div>
                    <select wire:model.live="sortBy"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="-created_at">Newest</option>
                        <option value="created_at">Oldest</option>
                        <option value="-due_date">Due Soon</option>
                        <option value="due_date">Due Later</option>
                    </select>
                </div>

                <!-- Status Filter -->
                <div class="flex gap-2">
                    <button wire:click="filterByStatus('todo')"
                        class="px-3 py-2 rounded-lg text-sm font-medium transition {{ $statusFilter === 'todo' ? 'bg-yellow-500 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                        To Do
                    </button>
                    <button wire:click="filterByStatus('in_progress')"
                        class="px-3 py-2 rounded-lg text-sm font-medium transition {{ $statusFilter === 'in_progress' ? 'bg-blue-500 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                        In Progress
                    </button>
                    <button wire:click="filterByStatus('done')"
                        class="px-3 py-2 rounded-lg text-sm font-medium transition {{ $statusFilter === 'done' ? 'bg-green-500 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                        Done
                    </button>
                </div>

                <!-- Priority Filter -->
                <div class="flex gap-2">
                    <button wire:click="filterByPriority('low')"
                        class="px-3 py-2 rounded-lg text-sm font-medium transition {{ $priorityFilter === 'low' ? 'bg-green-400 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                        Low
                    </button>
                    <button wire:click="filterByPriority('medium')"
                        class="px-3 py-2 rounded-lg text-sm font-medium transition {{ $priorityFilter === 'medium' ? 'bg-orange-500 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                        Medium
                    </button>
                    <button wire:click="filterByPriority('high')"
                        class="px-3 py-2 rounded-lg text-sm font-medium transition {{ $priorityFilter === 'high' ? 'bg-red-500 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                        High
                    </button>
                </div>
            </div>
        </div>

        <!-- Tasks List -->
        <div class="space-y-4">
            @forelse($tasks as $task)
                <div class="bg-white rounded-lg shadow hover:shadow-lg transition p-6">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                <h3 class="text-lg font-semibold text-gray-900">{{ $task->title }}</h3>
                                <span
                                    class="px-3 py-1 text-xs font-medium rounded-full
                                {{ $task->priority === 'high' ? 'bg-red-100 text-red-800' : ($task->priority === 'medium' ? 'bg-orange-100 text-orange-800' : 'bg-green-100 text-green-800') }}">
                                    {{ ucfirst($task->priority) }}
                                </span>
                                <span
                                    class="px-3 py-1 text-xs font-medium rounded-full
                                {{ $task->status === 'todo' ? 'bg-yellow-100 text-yellow-800' : ($task->status === 'in_progress' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800') }}">
                                    {{ str_replace('_', ' ', ucfirst($task->status)) }}
                                </span>
                            </div>
                            @if ($task->description)
                                <p class="text-gray-600 text-sm mb-3">{{ Str::limit($task->description, 100) }}</p>
                            @endif
                            <div class="flex items-center gap-4 text-sm text-gray-500">
                                <span>📅 Due: {{ Carbon\Carbon::parse($task->due_date)->format('M d, Y') }}</span>
                                <span>Created: {{ Carbon\Carbon::parse($task->created_at)->diffForHumans() }}</span>
                            </div>
                        </div>

                        <div class="flex gap-2 ml-4">
                            <button wire:click="viewTask({{ $task->id }})"
                                class="px-3 py-1 text-sm bg-gray-100 text-gray-700 rounded hover:bg-gray-200 transition">
                                View
                            </button>
                            <button wire:click="openEditForm({{ $task->id }})"
                                class="px-3 py-1 text-sm bg-blue-100 text-blue-700 rounded hover:bg-blue-200 transition">
                                Edit
                            </button>
                            <button wire:click="deleteTask({{ $task->id }})"
                                wire:confirm="Are you sure you want to delete this task?"
                                class="px-3 py-1 text-sm bg-red-100 text-red-700 rounded hover:bg-red-200 transition">
                                Delete
                            </button>
                        </div>
                    </div>

                    <!-- Status Transitions -->
                    @if ($task->status !== 'done')
                        <div class="mt-4 flex gap-2">
                            @if ($task->status === 'todo')
                                <button wire:click="changeStatus({{ $task->id }}, 'in_progress')"
                                    class="px-3 py-1 text-xs bg-blue-500 text-white rounded hover:bg-blue-600 transition">
                                    Start Progress
                                </button>
                            @elseif($task->status === 'in_progress')
                                <button wire:click="changeStatus({{ $task->id }}, 'done')"
                                    class="px-3 py-1 text-xs bg-green-500 text-white rounded hover:bg-green-600 transition">
                                    Mark Done
                                </button>
                            @endif
                        </div>
                    @endif
                </div>
            @empty
                <div class="bg-white rounded-lg shadow p-12 text-center">
                    <p class="text-gray-500 text-lg">No tasks found</p>
                </div>
            @endforelse
        </div>

    </div>
</div>
@endsection
