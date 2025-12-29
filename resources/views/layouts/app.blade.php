<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TCIT - Talent Computer Institute of Technology ')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100 font-sans">

    <!-- Navbar -->
    <nav class="bg-white shadow">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            
            <!-- Logo -->
            <a href="{{ route('home') }}" class="text-xl font-bold text-gray-800">
                <div style="font-size: 40px;"><b style="color: #384158;">TC</b><b style="color: #14bdee;">IT</b></div>
            </a>

            <!-- Menu -->
            <div class="flex items-center space-x-6">
                <a href="{{ route('home') }}" class="hover:text-blue-500">Home</a>
                <a href="{{ route('about') }}" class="hover:text-blue-500">About</a>
                <a href="{{ route('courses') }}" class="hover:text-blue-500">Courses</a>
                <a href="{{ route('contact') }}" class="hover:text-blue-500">Contact</a>  

                @if(session('is_logged_in'))  
                    <!-- Logged In -->
                    <span class="text-gray-600 font-medium">
                        Welcome {{ session('user_name') }}
                    </span>

                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button class="text-red-600 hover:text-red-800 font-medium">
                            Logout
                        </button>
                    </form>
                @else
                    <!-- Logged Out -->
                    <a href="{{ route('register') }}" class="hover:text-green-500 font-medium">
                        Register
                    </a>
                    <a href="{{ route('login') }}" class="hover:text-blue-500 font-medium">
                        Login
                    </a>
                @endif
            </div>
        </div>
    </nav>

    <!-- Success Message -->
    @if(session('success'))
        <div class="container mx-auto px-4 mt-4">
            <div class="bg-green-100 text-green-700 p-3 rounded">
                {{ session('success') }}
            </div>
        </div>
    @endif

    <!-- Page Content -->
    <div class="container mx-auto px-4 py-8">
        @yield('content')
    </div>

    <!-- Footer -->
    <footer class="bg-white shadow p-4 text-center mt-8">
        &copy; {{ date('Y') }} TCIT. All rights reserved.
    </footer>

</body>
</html>
