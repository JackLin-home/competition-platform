<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * 显示用户的个人资料表单（及报名的竞赛数据）。
     * 修改点：返回 view 而不是 Inertia::render
     */
    public function edit(Request $request): View
    {
        $user = $request->user();

        // 获取用户报名的竞赛（这里调用了我们之前在 User 模型中定义的关联）
        $appliedCompetitions = $user->competitions()
            ->wherePivot('type', 'apply')
            ->get();

        // 获取用户收藏的竞赛
        $favoriteCompetitions = $user->competitions()
            ->wherePivot('type', 'favorite')
            ->get();

        return view('profile.edit', [
            'user' => $user,
            'appliedCompetitions' => $appliedCompetitions,
            'favoriteCompetitions' => $favoriteCompetitions,
            'status' => session('status'),
        ]);
    }

    /**
     * 更新用户的个人资料信息。
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * 删除用户的账号。
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
