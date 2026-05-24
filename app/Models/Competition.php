<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Competition extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'category',
        'level',
        'deadline',
        'type',
        'status',
        'organizer',
        'prize',
        'attachment',
        'recommended',
        'image',
        'details'
    ];

    public function scopeRecommended($query)
    {
        return $query->where('recommended', true);
    }

    public function scopeByCategory($query, $category)
    {
        return $category ? $query->where('category', $category) : $query;
    }

    public function scopeByLevel($query, $level)
    {
        return $level ? $query->where('level', $level) : $query;
    }

    public function scopeSearch($query, $search)
    {
        return $search
            ? $query->where('name', 'like', "%$search%")
            ->orWhere('description', 'like', "%$search%")
            ->orWhere('category', 'like', "%$search%")
            ->orWhere('level', 'like', "%$search%")
            : $query;
    }

    // 优先输出中文字段值（兼容已入库英文数据）
    protected function getTypeAttribute($value)
    {
        $map = [
            'team' => '团队赛',
            '个人赛' => '个人赛',
            '团队赛' => '团队赛',
            'solo' => '个人赛',
            'group' => '团体赛',
        ];

        return $map[strtolower($value)] ?? $value;
    }

    protected function getCategoryAttribute($value)
    {
        $map = [
            'technology' => '信息技术',
            'innovation' => '创新创业',
            'science' => '自然科学',
            'arts' => '人文社科',
        ];

        return $map[strtolower($value)] ?? $value;
    }

    protected function getLevelAttribute($value)
    {
        $map = [
            'national' => '国家级',
            'province' => '省部级',
            'school' => '校级',
        ];

        return $map[strtolower($value)] ?? $value;
    }
}
