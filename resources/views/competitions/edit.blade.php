@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex items-center gap-4 mb-8">
        <div class="w-16 h-16 bg-primary text-white rounded-full flex items-center justify-center text-2xl font-bold">
            {{ substr($user->name, 0, 1) }}
        </div>
        <div>
            <h1 class="text-2xl font-bold">{{ $user->name }}</h1>
            <p class="text-gray-500">{{ $user->email }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="bg-white rounded-xl shadow p-6">
            <h2 class="text-xl font-bold mb-4 flex items-center"><i class="fa fa-send text-blue-500 mr-2"></i>我的报名</h2>
            <div class="space-y-4">
                @forelse($appliedCompetitions as $comp)
                <a href="{{ route('competitions.show', $comp->id) }}" class="flex items-center p-3 hover:bg-gray-50 rounded-lg border">
                    <img src="https://picsum.photos/seed/{{ $comp->id }}/100/100" class="w-12 h-12 rounded object-cover mr-4">
                    <span class="font-medium text-gray-800">{{ $comp->name }}</span>
                </a>
                @empty
                <p class="text-gray-400">暂无报名竞赛</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-xl shadow p-6">
            <h2 class="text-xl font-bold mb-4 flex items-center"><i class="fa fa-star text-yellow-500 mr-2"></i>我的收藏</h2>
            <div class="space-y-4">
                @forelse($favoriteCompetitions as $comp)
                <a href="{{ route('competitions.show', $comp->id) }}" class="flex items-center p-3 hover:bg-gray-50 rounded-lg border">
                    <span class="font-medium text-gray-800">{{ $comp->name }}</span>
                </a>
                @empty
                <p class="text-gray-400">暂无收藏</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection