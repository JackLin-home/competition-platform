<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. 先创建一个测试账号，方便你登录
        User::factory()->create([
            'name' => '测试用户',
            'email' => 'test@example.com',
            'password' => Hash::make('password'),
        ]);

        // 2. 调用竞赛数据的 Seeder
        $this->call([
            CompetitionSeeder::class,
        ]);
    }
}
