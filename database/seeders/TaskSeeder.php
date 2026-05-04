<?php

namespace Database\Seeders;

use Carbon\Carbon;
use App\Models\Task;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class TaskSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Task::insert([
            [
                'title' => 'Design Homepage Layout',
                'description' => 'Create mockups and design for the new homepage layout',
                'status' => 'todo',
                'priority' => 'high',
                'due_date' => Carbon::now()->addDays(3)->toDateString(),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'title' => 'Implement User Authentication',
                'description' => 'Set up login and registration system with email verification',
                'status' => 'in_progress',
                'priority' => 'high',
                'due_date' => Carbon::now()->addDays(5)->toDateString(),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'title' => 'Write API Documentation',
                'description' => 'Document all REST API endpoints with examples',
                'status' => 'todo',
                'priority' => 'medium',
                'due_date' => Carbon::now()->addDays(7)->toDateString(),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'title' => 'Fix Login Button Bug',
                'description' => 'Fix the bug where login button is not responsive on mobile devices',
                'status' => 'in_progress',
                'priority' => 'medium',
                'due_date' => Carbon::now()->addDays(2)->toDateString(),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'title' => 'Update Dependencies',
                'description' => 'Update all npm and composer packages to latest versions',
                'status' => 'done',
                'priority' => 'low',
                'due_date' => Carbon::now()->subDays(2)->toDateString(),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}
