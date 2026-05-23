<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPKOS - Sistem Informasi Kos</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased flex flex-col min-h-screen">

    <nav class="bg-white border-b border-slate-100 sticky top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="text-2xl font-black tracking-wider text-blue-600">SIPKOS</a>
            
            <div class="flex items-center space-x-8 font-medium text-sm text-slate-600">
                <a href="{{ route('home') }}" class="{{ Request::is('/') ? 'text-blue-600 font-bold border-b-2 border-blue-600 pb-5 pt-5 mt-1' : 'hover:text-blue-600 transition' }}">Kos</a>
                <a href="{{ route('bookings') }}" class="{{ Request::is('my-bookings') ? 'text-blue-600 font-bold border-b-2 border-blue-600 pb-5 pt-5 mt-1' : 'hover:text-blue-600 transition' }}">My Bookings</a>
                
                @if(auth()->check() && auth()->user()->is_admin)
                    <a href="{{ route('admin') }}" class="{{ Request::is('admin') ? 'text-blue-600 font-bold border-b-2 border-blue-600 pb-5 pt-5 mt-1' : 'hover:text-blue-600 transition' }}">Admin</a>
                @endif
                
                <span class="text-slate-300">|</span>
                
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="text-rose-500 hover:text-rose-600 font-semibold transition flex items-center gap-1">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main class="flex-grow max-w-7xl w-full mx-auto px-6 py-8">
        @yield('content')
    </main>

    <footer class="bg-white border-t border-slate-100 py-4 text-center text-xs text-slate-400">
        &copy; {{ date('Y') }} SIPKOS - Projek Sistem Informasi Pencarian Kos. All Rights Reserved.
    </footer>

</body>
</html>