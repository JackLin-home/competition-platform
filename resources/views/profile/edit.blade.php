@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6">个人中心</h1>

    @if (session('status'))
    <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg shadow-sm">
        {{ session('status') }}
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl shadow p-6">
            <h2 class="font-bold text-xl mb-4">个人信息</h2>
            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                @method('PATCH')

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">用户名</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="mt-1 w-full border rounded px-3 py-2" />
                    @error('name')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">邮箱</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="mt-1 w-full border rounded px-3 py-2" />
                    @error('email')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">学院</label>
                    <input type="text" name="college" value="{{ old('college', $user->college) }}" class="mt-1 w-full border rounded px-3 py-2" />
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">专业</label>
                    <input type="text" name="major" value="{{ old('major', $user->major) }}" class="mt-1 w-full border rounded px-3 py-2" />
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">性别</label>
                    <select name="gender" class="mt-1 w-full border rounded px-3 py-2">
                        <option value="" {{ old('gender', $user->gender) == '' ? 'selected' : '' }}>请选择</option>
                        <option value="男" {{ old('gender', $user->gender) == '男' ? 'selected' : '' }}>男</option>
                        <option value="女" {{ old('gender', $user->gender) == '女' ? 'selected' : '' }}>女</option>
                        <option value="其他" {{ old('gender', $user->gender) == '其他' ? 'selected' : '' }}>其他</option>
                    </select>
                </div>

                <button type="submit" class="w-full py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700">保存资料</button>
            </form>
        </div>

        <div class="lg:col-span-2 grid grid-cols-1 gap-6">
            <div class="bg-white rounded-xl shadow p-6">
                <h2 class="font-bold text-xl mb-4">已报名竞赛</h2>
                @forelse($appliedCompetitions as $competition)
                <div class="mb-3 border p-3 rounded-lg">
                    <a href="{{ route('competitions.show', $competition->id) }}" class="text-blue-600 hover:underline">{{ $competition->name }}</a>
                    <p class="text-sm text-gray-500">{{ $competition->category }} / {{ $competition->level }}</p>
                </div>
                @empty
                <p class="text-gray-500">你还没有报名任何竞赛。</p>
                @endforelse
            </div>

            <div class="bg-white rounded-xl shadow p-6">
                <h2 class="font-bold text-xl mb-4">已收藏竞赛</h2>
                @forelse($favoriteCompetitions as $competition)
                <div class="mb-3 border p-3 rounded-lg">
                    <a href="{{ route('competitions.show', $competition->id) }}" class="text-blue-600 hover:underline">{{ $competition->name }}</a>
                    <p class="text-sm text-gray-500">{{ $competition->category }} / {{ $competition->level }}</p>
                </div>
                @empty
                <p class="text-gray-500">你还没有收藏任何竞赛。</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection