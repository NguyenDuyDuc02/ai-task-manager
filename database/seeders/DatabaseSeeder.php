<?php

namespace Database\Seeders;

use App\Models\Plan;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Test User', 'password' => bcrypt('password')]
        );

        if (Plan::count() === 0) {
            $plan = Plan::create([
                'user_id' => $user->id,
                'title' => 'Xây dựng nền tảng Laravel trong 7 ngày',
                'description' => 'Lộ trình học Laravel thực hành qua các dự án nhỏ và ôn tập hàng ngày.',
                'start_date' => now()->toDateString(),
                'end_date' => now()->addDays(7)->toDateString(),
                'status' => 'active',
            ]);

            Task::insert([
                ['user_id' => $user->id, 'plan_id' => $plan->id, 'title' => 'Ôn tập routing và Blade', 'description' => 'Tạo các route và layout Blade cơ bản.', 'due_at' => now()->addDay(), 'priority' => 'high', 'status' => 'in_progress', 'estimated_minutes' => 90, 'created_at' => now(), 'updated_at' => now()],
                ['user_id' => $user->id, 'plan_id' => $plan->id, 'title' => 'Nắm vững Eloquent ORM', 'description' => 'Luyện migration, model và quan hệ.', 'due_at' => now()->addDays(2), 'priority' => 'high', 'status' => 'todo', 'estimated_minutes' => 120, 'created_at' => now(), 'updated_at' => now()],
                ['user_id' => $user->id, 'plan_id' => $plan->id, 'title' => 'Xây dựng CRUD Task API', 'description' => 'Hoàn thành API tạo, xem, sửa và xoá công việc.', 'due_at' => now()->addDays(3), 'priority' => 'medium', 'status' => 'todo', 'estimated_minutes' => 150, 'created_at' => now(), 'updated_at' => now()],
                ['user_id' => $user->id, 'plan_id' => $plan->id, 'title' => 'Hoàn thiện giao diện dashboard', 'description' => 'Thiết kế dashboard và thống kê tiến độ.', 'due_at' => now()->subDay(), 'priority' => 'medium', 'status' => 'done', 'estimated_minutes' => 100, 'created_at' => now(), 'updated_at' => now()],
                ['user_id' => $user->id, 'plan_id' => null, 'title' => 'Chuẩn bị buổi họp sprint', 'description' => 'Tổng hợp backlog và cập nhật trạng thái.', 'due_at' => now()->addHours(20), 'priority' => 'low', 'status' => 'todo', 'estimated_minutes' => 45, 'created_at' => now(), 'updated_at' => now()],
            ]);
        }
    }
}
