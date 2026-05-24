<?php

namespace App\Http\Controllers;

use App\Models\Competition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CompetitionController extends Controller
{
    /**
     * 首页 - 推荐竞赛
     * 修复：增加对推荐状态的校验，并确保数据存在
     */
    public function index()
    {
        $recommendedCompetitions = Competition::where('recommended', true)
            ->where('status', '!=', '已结束')
            ->latest()
            ->take(6)
            ->get();

        return view('competitions.index', compact('recommendedCompetitions'));
    }

    /**
     * 所有竞赛
     * 修复：Laravel 的 wherePivot 必须在特定的关联查询中使用
     * 修复：all 是 PHP/Laravel 的保留字或常用词，建议保留此名但优化内部逻辑
     */
    public function all(Request $request)
    {
        $query = Competition::query();

        // 搜索逻辑：确保模型中定义了 scopeSearch
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        if ($request->filled('category') && $request->category !== '全部类别') {
            $query->where('category', $request->category);
        }

        if ($request->filled('level') && $request->level !== '全部级别') {
            $query->where('level', $request->level);
        }

        $competitions = $query->latest()->paginate(9)->withQueryString();

        return view('competitions.all', compact('competitions'));
    }

    /**
     * 详情页
     */
    public function show($id)
    {
        $competition = Competition::findOrFail($id);

        // 相关竞赛：同类别且不是当前这一条
        $relatedCompetitions = Competition::where('category', $competition->category)
            ->where('id', '!=', $competition->id)
            ->limit(3)
            ->get();

        $user = Auth::user();
        $isApplied = false;
        $isFav = false;

        if ($user) {
            $isApplied = $user->competitions()
                ->wherePivot('competition_id', $id)
                ->wherePivot('type', 'apply')
                ->exists();

            $isFav = $user->competitions()
                ->wherePivot('competition_id', $id)
                ->wherePivot('type', 'favorite')
                ->exists();
        }

        return view('competitions.show', compact('competition', 'relatedCompetitions', 'isApplied', 'isFav'));
    }

    /**
     * 收藏切换
     * BUG 修复：使用 wherePivot 来准确过滤中间表的 type 字段
     */
    public function toggleFavorite($id)
    {
        $user = Auth::user();
        $competition = Competition::findOrFail($id);

        // 检查中间表 user_competition 是否已经存在该用户的该竞赛收藏
        $isFavorited = $user->competitions()
            ->where('competition_id', $id)
            ->wherePivot('type', 'favorite')
            ->exists();

        if ($isFavorited) {
            // 取消收藏
            \DB::table('user_competition')
                ->where('user_id', $user->id)
                ->where('competition_id', $id)
                ->where('type', 'favorite')
                ->delete();

            return back()->with('status', '已取消收藏');
        }

        // 添加关联并设置中间表字段
        \DB::table('user_competition')
            ->insertOrIgnore([
                'user_id' => $user->id,
                'competition_id' => $id,
                'type' => 'favorite',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

        return back()->with('status', '收藏成功！');
    }

    /**
     * 报名逻辑
     * BUG 修复：防止用户重复报名
     */
    public function apply($id)
    {
        $user = Auth::user();
        $competition = Competition::findOrFail($id);

        // 检查是否已经报名
        $isApplied = $user->competitions()
            ->wherePivot('competition_id', $id)
            ->wherePivot('type', 'apply')
            ->exists();

        if ($isApplied) {
            // 取消报名
            \DB::table('user_competition')
                ->where('user_id', $user->id)
                ->where('competition_id', $id)
                ->where('type', 'apply')
                ->delete();

            return back()->with('status', '已取消报名');
        }

        // 报名
        \DB::table('user_competition')
            ->insertOrIgnore([
                'user_id' => $user->id,
                'competition_id' => $id,
                'type' => 'apply',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

        return back()->with('status', '报名成功！准备起航吧！');
    }

    /**
     * 个人中心数据
     * BUG 修复：正确过滤中间表数据
     */
    public function profile()
    {
        $user = Auth::user();

        // 获取该用户关联的、类型为报名的竞赛
        $appliedCompetitions = $user->competitions()
            ->wherePivot('type', 'apply')
            ->get();

        // 获取该用户关联的、类型为收藏的竞赛
        $favoriteCompetitions = $user->competitions()
            ->wherePivot('type', 'favorite')
            ->get();

        return view('profile.edit', compact('user', 'appliedCompetitions', 'favoriteCompetitions'));
    }
}
