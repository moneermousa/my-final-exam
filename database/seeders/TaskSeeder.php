<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
    $categories = Category::all();

    // التأكد من وجود بيانات أولاً
    if ($users->isEmpty() || $categories->isEmpty()) {
        return;
    }

    $titles = ['Finish Laravel Project', 'Buy Groceries', 'Gym Session', 'Meeting with Client', 'Read a Book', 'Fix Styling Bugs'];

    foreach ($users as $user) {
        // إضافة 3 مهام عشوائية لكل مستخدم
        for ($i = 0; $i < 3; $i++) {
            Task::create([
                'user_id'     => $user->id,
                'category_id' => $categories->random()->id, // اختيار تصنيف عشوائي
                'title'       => $titles[array_rand($titles)] . " " . ($i + 1),
                'description' => 'This is a random description for testing purposes.',
                'status'      => collect(['pending', 'completed'])->random(), // حالة عشوائية
            ]);
        }
    }
    }
}
