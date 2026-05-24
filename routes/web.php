<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CompetitionController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// 认证路由（Breeze / Laravel 认证由 routes/auth.php 管理）
// Auth::routes(); // 已注释，避免与自定义 home 路由冲突
require __DIR__ . '/auth.php';

// 登录后的重定向逻辑
Route::get('/dashboard', function () {
    return redirect()->route('home');
})->name('dashboard');

// 核心业务路由（必须登录后访问）
Route::middleware('auth')->group(function () {

    // 首页（展示推荐竞赛）
    Route::get('/', [CompetitionController::class, 'index'])->name('home');
    Route::get('/home', [CompetitionController::class, 'index']);

    // 竞赛列表与详情
    Route::get('/competitions', [CompetitionController::class, 'all'])->name('competitions.all');
    Route::get('/competitions/{id}', [CompetitionController::class, 'show'])->name('competitions.show');

    // 交互操作：收藏与报名（注意：这是 POST 请求）
    Route::post('/competitions/{id}/favorite', [CompetitionController::class, 'toggleFavorite'])->name('competitions.favorite');
    Route::post('/competitions/{id}/apply', [CompetitionController::class, 'apply'])->name('competitions.apply');

    // 个人中心（展示已报名/已收藏 + 资料编辑）
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');

    // 帮助中心
    Route::get('/help', function () {
        return view('competitions.help');
    })->name('help');
});
