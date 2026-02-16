<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Sistem Inventaris')</title>
    <link rel="icon" type="image/png" href="img/logo.png">
    @vite('resources/css/app.css')

    @stack('styles')
</head>
<body class="bg-gray-100 min-h-screen">

    <nav class="bg-white shadow-md mb-6 fixed top-0 z-50 w-full">
        <div class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between">
            
            {{-- 🔹 LOGO --}}
            <a href="{{ route('inventaris.index') }}" 
            class="text-lg font-bold text-gray-700 flex items-center gap-2 whitespace-nowrap">
                <img src="{{ asset('img/logo.png') }}" alt="Logo" width="30">
                <span class="sm:inline">Sistem Inventaris</span>
            </a>

            {{-- 🔹 LOGOUT BUTTON --}}
            <form action="{{ route('logout') }}" method="POST" class="flex-shrink-0">
                @csrf
                <button type="submit"
                    class="bg-red-600 text-white px-3 py-2 rounded text-sm hover:bg-red-700 whitespace-nowrap">
                    Logout
                </button>
            </form>

        </div>
    </nav>



    {{-- 🔹 CONTENT --}}
    <main class="max-w-7xl mx-auto px-4 pb-10 mt-20">
        @yield('content')
    </main>

</body>
</html>
