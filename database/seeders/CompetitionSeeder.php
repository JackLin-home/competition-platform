<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Competition;

class CompetitionSeeder extends Seeder
{
    public function run(): void
    {
        // 创建 15 条随机数据
        \App\Models\Competition::factory(15)->create();

        // 额外手动创建一条带固定高清图的推荐数据
        Competition::create([
            'name' => '全国大学生计算机设计大赛',
            'description' => '由教育部高等学校计算机类专业教学指导委员会主办的顶级赛事。',
            'category' => '信息技术',
            'level' => '国家级',
            'deadline' => now()->addMonths(3),
            'type' => '团队赛',
            'status' => '报名中',
            'organizer' => '大赛组委会',
            'prize' => '一等奖 10000元',
            'recommended' => true,
            'image' => 'https://picsum.photos/seed/tech/800/600',
            'details' => '这里是详细的比赛规则和流程说明...'
        ]);
    }
}
