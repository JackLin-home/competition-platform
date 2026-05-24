<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'college',
        'major',
        'gender',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * 定义与竞赛的多对多关联
     * 必须包含 withPivot('type') 才能在控制器中使用 wherePivot('type', ...)
     */
    public function competitions(): BelongsToMany
    {
        return $this->belongsToMany(Competition::class, 'user_competition')
            ->withPivot('type')
            ->withTimestamps();
    }
}
