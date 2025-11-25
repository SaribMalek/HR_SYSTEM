<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'HR Management System')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-blue-600 text-white shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-4">
                    <h1 class="text-2xl font-bold">HR Management</h1>
                    @auth
                        <div class="hidden md:flex space-x-4">
                            @if(auth()->user()->role_id == 1)
                                <a href="{{ route('admin.dashboard') }}" class="hover:bg-blue-700 px-3 py-2 rounded">Admin Dashboard</a>
                            @else
                                <a href="{{ route('dashboard') }}" class="hover:bg-blue-700 px-3 py-2 rounded">Dashboard</a>
                            @endif
                            <a href="{{ route('employees.index') }}" class="hover:bg-blue-700 px-3 py-2 rounded">Employees</a>
                            <a href="{{ route('attendance.index') }}" class="hover:bg-blue-700 px-3 py-2 rounded">Attendance</a>
                            <a href="{{ route('leaves.index') }}" class="hover:bg-blue-700 px-3 py-2 rounded">Leaves</a>
                        </div>
                    @endauth
                </div>
                <div class="flex items-center space-x-4">
                    @auth
                        <span class="text-sm">{{ auth()->user()->name }}</span>
                        @if(auth()->user()->role_id == 1)
                            <span class="px-2 py-1 text-xs bg-yellow-500 rounded-full font-semibold">Admin</span>
                        @endif
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="hover:bg-blue-700 px-3 py-2 rounded">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="hover:bg-blue-700 px-3 py-2 rounded">Login</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="container mx-auto px-4 py-8">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
