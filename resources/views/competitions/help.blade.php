@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-12 max-w-4xl">
    <div class="text-center mb-12">
        <h1 class="text-4xl font-bold text-gray-800">帮助中心</h1>
        <p class="text-gray-500 mt-4">如果您在使用“竞赛一网通”时遇到问题，请参考以下指南</p>
    </div>

    <div class="space-y-6">
        <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="text-xl font-bold mb-3 text-blue-600">Q: 如何报名参加竞赛？</h3>
            <p class="text-gray-600 leading-relaxed">在“竞赛列表”中选择您感兴趣的竞赛，进入详情页后点击右侧的“立即报名”按钮即可。报名成功后，您可以在“个人中心”查看到已报名的竞赛记录。</p>
        </div>

        <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="text-xl font-bold mb-3 text-blue-600">Q: 收藏竞赛有什么作用？</h3>
            <p class="text-gray-600 leading-relaxed">您可以将心仪但尚未决定报名的竞赛加入收藏夹，方便日后在“个人中心”快速找回，避免错过报名时间。</p>
        </div>

        <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="text-xl font-bold mb-3 text-blue-600">Q: 忘记密码怎么办？</h3>
            <p class="text-gray-600 leading-relaxed">在登录页面点击“忘记密码”，按照提示输入您的注册邮箱，系统将发送一封重置密码的邮件给您。</p>
        </div>
    </div>
</div>
@endsection