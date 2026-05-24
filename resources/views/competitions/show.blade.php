@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    @if (session('status'))
    <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg shadow-sm">
        {{ session('status') }}
    </div>
    @endif

    <div class="flex flex-col md:flex-row gap-8">
        <div class="md:w-2/3">
            <div class="bg-white rounded-xl shadow-md overflow-hidden">
                <div class="relative">
                    <img src="{{ $competition->image ?: 'https://picsum.photos/800/400?random=' . $competition->id }}" alt="{{ $competition->name }}" class="w-full h-64 md:h-80 object-cover" loading="lazy">
                    @if($competition->recommended)
                    <div class="absolute top-4 left-4 bg-red-500 text-white text-sm font-bold px-3 py-1 rounded">推荐竞赛</div>
                    @endif
                </div>

                <div class="p-6">
                    <h1 class="text-3xl font-bold mb-4 text-gray-800">{{ $competition->name }}</h1>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8 bg-gray-50 p-4 rounded-lg">
                        <div>
                            <p class="text-gray-500 text-xs">级别</p>
                            <p class="font-bold text-primary">{{ $competition->level }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500 text-xs">类别</p>
                            <p class="font-bold">{{ $competition->category }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500 text-xs">形式</p>
                            <p class="font-bold">{{ $competition->type }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500 text-xs">截止</p>
                            <p class="font-bold text-red-500">{{ \Carbon\Carbon::parse($competition->deadline)->format('m-d') }}</p>
                        </div>
                    </div>

                    <h2 class="text-xl font-bold mb-3 border-l-4 border-primary pl-3">竞赛详情</h2>
                    <div class="text-gray-700 leading-relaxed mb-8 prose">
                        {!! nl2br(e($competition->details)) !!}
                    </div>
                </div>
            </div>
        </div>

        <div class="md:w-1/3">
            <div class="bg-white rounded-xl shadow-md p-6 sticky top-24">
                <div class="mb-6">
                    <h3 class="text-sm text-gray-400 mb-1">主办单位</h3>
                    <p class="font-medium text-gray-800">{{ $competition->organizer }}</p>
                </div>

                <div class="space-y-3">
                    <form action="{{ route('competitions.apply', $competition->id) }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="w-full py-4 rounded-lg font-bold transition {{ $isApplied ? 'bg-red-500 text-white hover:bg-red-600' : 'bg-blue-600 hover:bg-blue-700 text-white' }}">
                            <i class="fa fa-paper-plane mr-2"></i> {{ $isApplied ? '取消报名' : '立即在线报名' }}
                        </button>
                    </form>

                    <form action="{{ route('competitions.favorite', $competition->id) }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="w-full py-3 rounded-lg font-bold border-2 transition {{ $isFav ? 'border-yellow-500 text-yellow-500 bg-yellow-50' : 'border-gray-200 text-gray-600 hover:border-primary hover:text-primary' }}">
                            <i class="fa {{ $isFav ? 'fa-star' : 'fa-star-o' }} mr-2"></i> {{ $isFav ? '已收藏（点此取消）' : '收藏此竞赛' }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection