@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6">竞赛列表</h1>

    <!-- 搜索和筛选区域 -->
    <div class="bg-white rounded-xl shadow-md p-6 mb-8">
        <form method="GET" action="{{ route('competitions.all') }}" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">搜索</label>
                    <input type="text" name="search" value="{{ request('search') }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary transition-all">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">竞赛类别</label>
                    <select name="category" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary transition-all">
                        <option value="">全部类别</option>
                        <option value="经济管理" {{ request('category') == '经济管理' ? 'selected' : '' }}>经济管理</option>
                        <option value="信息技术" {{ request('category') == '信息技术' ? 'selected' : '' }}>信息技术</option>
                        <option value="创新创业" {{ request('category') == '创新创业' ? 'selected' : '' }}>创新创业</option>
                        <option value="自然科学" {{ request('category') == '自然科学' ? 'selected' : '' }}>自然科学</option>
                        <option value="人文社科" {{ request('category') == '人文社科' ? 'selected' : '' }}>人文社科</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">竞赛级别</label>
                    <select name="level" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary transition-all">
                        <option value="">全部级别</option>
                        <option value="国家级" {{ request('level') == '国家级' ? 'selected' : '' }}>国家级</option>
                        <option value="省部级" {{ request('level') == '省部级' ? 'selected' : '' }}>省部级</option>
                        <option value="校级" {{ request('level') == '校级' ? 'selected' : '' }}>校级</option>
                    </select>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="bg-primary hover:bg-primary/90 text-white px-6 py-2 rounded-lg transition-colors">
                    <i class="fa fa-search mr-2"></i> 搜索
                </button>
            </div>
        </form>
    </div>

    <!-- 竞赛列表 -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @forelse($competitions as $competition)
        <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition-all">
            <div class="relative">
                <img src="{{ $competition->image }}" alt="{{ $competition->name }}" class="w-full h-48 object-cover">
                @if($competition->recommended)
                <div class="absolute top-3 left-3 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded">
                    推荐
                </div>
                @endif
                @if($competition->status == '进行中')
                <div class="absolute top-3 right-3 bg-green-500 text-white text-xs font-bold px-2 py-1 rounded">
                    进行中
                </div>
                @elseif($competition->status == '即将截止')
                <div class="absolute top-3 right-3 bg-yellow-500 text-white text-xs font-bold px-2 py-1 rounded">
                    即将截止
                </div>
                @else
                <div class="absolute top-3 right-3 bg-gray-500 text-white text-xs font-bold px-2 py-1 rounded">
                    已截止
                </div>
                @endif
            </div>

            <div class="p-5">
                <div class="flex justify-between items-center mb-2">
                    <span class="text-sm bg-blue-100 text-blue-800 px-3 py-1 rounded-full">
                        {{ $competition->level }}
                    </span>
                    <span class="text-sm bg-purple-100 text-purple-800 px-3 py-1 rounded-full">
                        {{ $competition->category }}
                    </span>
                </div>

                <h3 class="font-bold text-lg mb-2">{{ $competition->name }}</h3>

                <div class="flex items-center text-gray-600 text-sm mb-3">
                    <i class="fa fa-calendar mr-2"></i>
                    截止日期: {{ $competition->deadline ? \Illuminate\Support\Carbon::parse($competition->deadline)->format('Y-m-d') : '未知' }}
                </div>

                <p class="text-gray-600 mb-4 line-clamp-3">{{ $competition->description }}</p>

                <div class="flex justify-between items-center">
                    <span class="text-sm">
                        <i class="fa fa-users mr-1"></i> {{ $competition->type }}
                    </span>
                    <a href="{{ route('competitions.show', $competition->id) }}" class="text-primary hover:text-primary/80">
                        查看详情 <i class="fa fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full text-center py-12">
            <i class="fa fa-search text-4xl text-gray-300 mb-4"></i>
            <p class="text-gray-500 text-lg">没有找到匹配的竞赛</p>
        </div>
        @endforelse
    </div>

    <!-- 分页 -->
    <div class="mt-10">
        {{ $competitions->links() }}
    </div>
</div>
@endsection