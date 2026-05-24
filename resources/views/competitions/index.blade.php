@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6">为你推荐的竞赛</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($recommendedCompetitions as $competition)
        <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition-all">
            <img src="{{ $competition->image }}" alt="{{ $competition->name }}" class="w-full h-48 object-cover" loading="lazy">
            <div class="p-5">
                <h3 class="font-bold text-lg mb-2">{{ $competition->name }}</h3>
                <p class="text-gray-600 mb-4 line-clamp-3">{{ $competition->description }}</p>
                <div class="flex justify-between items-center">
                    <span class="text-sm bg-blue-100 text-blue-800 px-3 py-1 rounded-full">
                        {{ $competition->level }}
                    </span>
                    <a href="{{ route('competitions.show', $competition->id) }}" class="text-primary hover:text-primary/80">
                        查看详情
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-10 text-center">
        <a href="{{ route('competitions.all') }}" class="inline-block px-6 py-3 bg-primary text-white rounded-lg hover:bg-primary/90 transition-colors">
            查看全部竞赛
        </a>
    </div>
</div>
@endsection