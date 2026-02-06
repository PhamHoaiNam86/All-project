<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Quản lý Khách sạn')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    @auth
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside class="w-64 bg-blue-900 text-white flex flex-col">
            <!-- Logo -->
            <div class="p-6 border-b border-blue-800">
                <a href="{{ route('dashboard') }}" class="text-xl font-bold text-white flex items-center">
                    <i class="fas fa-hotel mr-2 text-blue-300"></i>
                    <span>Quản lý Khách sạn</span>
                </a>
            </div>

            <!-- Navigation Menu -->
            <nav class="flex-1 overflow-y-auto py-4">
                <ul class="space-y-1 px-3">
                    <li>
                        <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-blue-800 {{ request()->routeIs('dashboard') ? 'bg-blue-800' : '' }}">
                            <i class="fas fa-chart-line w-5 mr-3"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('rooms.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-blue-800 {{ request()->routeIs('rooms.*') ? 'bg-blue-800' : '' }}">
                            <i class="fas fa-bed w-5 mr-3"></i>
                            <span>Phòng</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('services.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-blue-800 {{ request()->routeIs('services.*') ? 'bg-blue-800' : '' }}">
                            <i class="fas fa-concierge-bell w-5 mr-3"></i>
                            <span>Dịch vụ</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('customers.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-blue-800 {{ request()->routeIs('customers.*') ? 'bg-blue-800' : '' }}">
                            <i class="fas fa-users w-5 mr-3"></i>
                            <span>Khách hàng</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('bookings.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-blue-800 {{ request()->routeIs('bookings.*') ? 'bg-blue-800' : '' }}">
                            <i class="fas fa-calendar-check w-5 mr-3"></i>
                            <span>Đặt phòng</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('payments.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-blue-800 {{ request()->routeIs('payments.*') ? 'bg-blue-800' : '' }}">
                            <i class="fas fa-money-bill-wave w-5 mr-3"></i>
                            <span>Thanh toán</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('reports.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-blue-800 {{ request()->routeIs('reports.*') ? 'bg-blue-800' : '' }}">
                            <i class="fas fa-chart-bar w-5 mr-3"></i>
                            <span>Báo cáo</span>
                        </a>
                    </li>
                </ul>
            </nav>

            <!-- User Menu -->
            <div class="p-4 border-t border-blue-800">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-blue-700 rounded-full flex items-center justify-center">
                            <i class="fas fa-user text-sm"></i>
                        </div>
                        <span class="ml-3 text-sm font-medium">{{ Auth::user()->name }}</span>
                    </div>
                </div>
                <div class="space-y-2">
                    <a href="{{ route('password.change') }}" class="flex items-center px-4 py-2 rounded-lg hover:bg-blue-800 text-sm">
                        <i class="fas fa-key w-4 mr-2"></i>
                        <span>Đổi mật khẩu</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center px-4 py-2 rounded-lg hover:bg-red-700 bg-red-600 text-sm">
                            <i class="fas fa-sign-out-alt w-4 mr-2"></i>
                            <span>Đăng xuất</span>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 overflow-y-auto">
            <main class="p-6">
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                        <span class="block sm:inline">{{ session('success') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
    @endauth
</body>
</html>

