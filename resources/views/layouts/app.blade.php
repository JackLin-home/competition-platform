<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', '竞赛一网通') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css" rel="stylesheet">

    <style>
        .text-primary {
            color: #2563eb;
        }

        /* 定义主色调蓝 */
        .bg-primary {
            background-color: #2563eb;
        }
    </style>
</head>

<body class="font-sans antialiased bg-gray-50">
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <div class="container mx-auto px-4 py-3 flex justify-between items-center">
            <a href="{{ route('home') }}" class="flex items-center space-x-2">
                <i class="fa fa-trophy text-primary text-2xl"></i>
                <span class="font-bold text-xl text-primary">竞赛一网通</span>
            </a>

            <nav class="hidden md:flex space-x-8">
                <a href="{{ route('home') }}" class="text-gray-700 hover:text-primary transition-colors font-medium">首页</a>
                <a href="{{ route('competitions.all') }}" class="text-gray-700 hover:text-primary transition-colors font-medium">竞赛列表</a>
                <a href="{{ route('help') }}" class="text-gray-700 hover:text-primary transition-colors font-medium">帮助中心</a>
            </nav>

            <div class="flex items-center space-x-6">
                @auth
                <div class="flex items-center space-x-4">
                    <a href="{{ route('profile.edit') }}" class="hidden md:inline text-gray-700 hover:text-primary transition-colors">
                        <i class="fa fa-user-circle-o mr-1"></i>个人中心
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-gray-500 hover:text-red-500 transition-colors text-sm">
                            <i class="fa fa-sign-out"></i> 退出
                        </button>
                    </form>
                </div>
                @else
                <div class="space-x-4">
                    <a href="{{ route('login') }}" class="text-gray-700 hover:text-primary transition-colors">登录</a>
                    <a href="{{ route('register') }}" class="bg-primary text-white px-4 py-2 rounded-lg hover:opacity-90 transition-opacity">注册</a>
                </div>
                @endauth
            </div>
        </div>
    </header>

    <main class="min-h-screen">
        @yield('content')
    </main>

    <footer class="bg-gray-800 text-white py-12 mt-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12">
                <div>
                    <h3 class="font-bold text-lg mb-4 text-white">竞赛一网通</h3>
                    <p class="text-gray-400 text-sm leading-relaxed">大学生竞赛信息一站式服务平台。我们致力于为学子提供最新、最全、最准的竞赛情报与便捷的报名体验。</p>
                </div>

                <div>
                    <h3 class="font-bold text-lg mb-4 text-white">快速链接</h3>
                    <ul class="space-y-3">
                        <li><a href="{{ route('home') }}" class="text-gray-400 hover:text-white transition-colors">首页入口</a></li>
                        <li><a href="{{ route('competitions.all') }}" class="text-gray-400 hover:text-white transition-colors">最新竞赛列表</a></li>
                        <li><a href="{{ route('help') }}" class="text-gray-400 hover:text-white transition-colors">常见问题解答</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="font-bold text-lg mb-4 text-white">联系我们</h3>
                    <ul class="space-y-3 text-gray-400">
                        <li class="flex items-center">
                            <i class="fa fa-envelope-o mr-3 w-5"></i>
                            <a href="mailto:support@competition.com" class="hover:text-white transition-colors">support@competition.com</a>
                        </li>
                        <li class="flex items-center">
                            <i class="fa fa-phone mr-3 w-5"></i>
                            <span>400-123-4567</span>
                        </li>
                    </ul>
                </div>

                <div>
                    <h3 class="font-bold text-lg mb-4 text-white">关注我们</h3>
                    <div class="flex space-x-5">
                        <a href="#" class="text-gray-400 hover:text-green-500 transition-colors text-2xl"><i class="fa fa-weixin"></i></a>
                        <a href="#" class="text-gray-400 hover:text-red-500 transition-colors text-2xl"><i class="fa fa-weibo"></i></a>
                        <a href="#" class="text-gray-400 hover:text-blue-400 transition-colors text-2xl"><i class="fa fa-qq"></i></a>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-700 mt-10 pt-8 text-center text-gray-500 text-sm">
                <p>&copy; {{ date('Y') }} 竞赛一网通 (Competition One-Stop). 保留所有权利.</p>
            </div>
        </div>
    </footer>
</body>

</html>