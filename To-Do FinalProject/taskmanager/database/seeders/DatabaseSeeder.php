<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Task;
use App\Models\Category;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(CategorySeeder::class);

        // Sample tasks for demo
        $work     = Category::where('name', 'Work')->first();
        $personal = Category::where('name', 'Personal')->first();
        $study    = Category::where('name', 'Study')->first();

        $tasks = [
            [
                'title'       => 'Finish Laravel project',
                'description' => 'Complete the Task Management System assignment.',
                'category_id' => $work->id,
                'due_date'    => now()->addDays(3)->toDateString(),
                'status'      => 'pending',
            ],
            [
                'title'       => 'Read chapter 5',
                'description' => 'Read the Eloquent ORM chapter in Laravel docs.',
                'category_id' => $study->id,
                'due_date'    => now()->addDays(1)->toDateString(),
                'status'      => 'pending',
            ],
            [
                'title'       => 'Buy groceries',
                'description' => null,
                'category_id' => $personal->id,
                'due_date'    => now()->addDays(7)->toDateString(),
                'status'      => 'completed',
            ],
        ];

        foreach ($tasks as $task) {
            Task::create($task);
        }
    }
}
