<?php

namespace Database\Factories;

use App\Models\Competition;
use Illuminate\Database\Eloquent\Factories\Factory;

class CompetitionFactory extends Factory
{
    protected $model = Competition::class;

    public function definition()
    {
        $categories = ['信息技术', '经济管理', '创新创业', '自然科学', '人文社科'];
        // 使用更真实的随机图片关键词
        $keyword = $this->faker->randomElement(['tech', 'business', 'science', 'university']);

        return [
            'name' => $this->faker->randomElement(['全国', '全省', '华东区']) . $this->faker->catchPhrase() . '大赛',
            'description' => $this->faker->paragraph(2),
            'category' => $this->faker->randomElement($categories),
            'level' => $this->faker->randomElement(['国家级', '省部级', '校级']),
            'deadline' => $this->faker->dateTimeBetween('now', '+3 months'),
            'type' => $this->faker->randomElement(['团队赛', '个人赛']),
            'status' => '进行中',
            'organizer' => $this->faker->company() . '组委会',
            'prize' => '一等奖奖金¥10,000及证书',
            'recommended' => $this->faker->boolean(30), // 30%概率推荐
            'image' => "https://api.dicebear.com/7.x/identicon/svg?seed=" . $this->faker->uuid, // 备选方案：随机矢量图
            'details' => "### 竞赛规则\n" . $this->faker->text(500) . "\n\n### 参赛要求\n" . $this->faker->text(200),
        ];
    }
}
