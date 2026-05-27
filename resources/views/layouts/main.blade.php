<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Main Layout' }}</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Vite Styles & Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Dark Mode Initializer Script -->
    <script>
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) &&
            window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
</head>
<body class="bg-slate-50 text-slate-900 dark:bg-slate-950 dark:text-slate-100 font-sans antialiased min-h-screen flex flex-col transition-colors duration-300">

    <!-- Navbar -->
    <header class="sticky top-0 z-50 bg-white/70 dark:bg-slate-900/70 backdrop-blur-xl border-b
    border-slate-200/50 dark:border-slate-800/50 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-center justify-between h-16 sm:h-20">
    <div class="flex-shrink-0">
    <a href="{{ route('blog.index') }}" class="flex items-center space-x-2 group">
    <span class="w-10 h-10 rounded-xl bg-gradient-to-tr from-indigo-500 via-purple-500
    to-rose-500 flex items-center justify-center text-white font-extrabold text-xl shadow-lg
    shadow-indigo-500/30 group-hover:scale-105 transition-transform duration-300"> L</span>
    <span class="text-xl font-bold bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600
    dark:from-indigo-400 dark:via-purple-400 dark:to-pink-400 bg-clip-text text-transparent tracking-tight">
    LaraBlog
    </span>
    </a>
    </div>
    <!-- Navigation Controls -->
    <div class="flex items-center space-x-4">
    <!-- Home link -->
    <a href="{{ route('blog.index') }}" class="text-sm font-medium text-slate-600 hover:text-indigo-600
    dark:text-slate-300 dark:hover:text-indigo-400 transition-colors duration-200">Articles</a>
    @auth
    <a href="{{ route('admin.dashboard') }}" class="text-sm font-medium text-slate-600 hover:text-indigo-600
    dark:text-slate-300 dark:hover:text-indigo-400 transition-colors duration-200">Dashboard</a>
    <form action="{{ route('logout') }}" method="POST" class="inline">
    @csrf
    <button type="submit" class="text-sm font-medium text-rose-600 hover:text-rose-700 dark:text-rose-400
    dark:hover:text-rose-300 transition-colors duration-200">Logout</button>
    </form>
    @else
    <a href="{{ route('login') }}" class="text-sm font-medium text-slate-600 hover:text-indigo-600
    dark:text-slate-300 dark:hover:text-indigo-400 transition-colors duration-200">
    Login
    </a>
    <a href="{{ route('register') }}" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600
    hover:bg-indigo-700 dark:bg-indigo-500 dark:hover:bg-indigo-600 rounded-xl transition-all duration-200
    shadow-md shadow-indigo-500/10 hover:shadow-indigo-500/20 hover:scale-[1.02]">
    Sign Up
    </a>
    @endauth
    <!-- Dark Mode Toggle Button -->
<button id="theme-toggle" class="p-2 rounded-xl border border-slate-200/60 dark:border-slate-800
bg-slate-50 dark:bg-slate-900 text-slate-600 dark:text-slate-400 hover:bg-slate-100
dark:hover:bg-slate-800 transition-all duration-200" aria-label="Toggle Theme">
<!-- Sun Icon (visible in Dark mode) -->
<svg id="theme-toggle-light-icon" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0
24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0
16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m2.828 0l-.707-.707M17.657
6.343l-.707-.707M12 8a4 4 0 100 8 4 4 0 000-8z" /> </svg>
    <!-- Moon Icon (visible in Light mode) -->
    <svg id="theme-toggle-dark-icon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646
    3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" /> </svg></button>
    </div>
    </div>
    </div>
    </header>
    <main class="flex-grow">
        @if (isset($header))
            {{ $header }}
        @endif
        {{ $slot }}
        @if (isset($footer))
            {{ $footer }}
        @endif
    </main>

    <!-- Theme Switcher Logics -->
<script>
    const themeToggleBtn = document.getElementById('theme-toggle');
    const themeToggleDarkIcon = document.getElementById('theme-toggle-dark-icon');
    const themeToggleLightIcon = document.getElementById('theme-toggle-light-icon');
    // Set icon states based on theme class
    function updateToggleIcons() {
        if (document.documentElement.classList.contains('dark')) {
        themeToggleLightIcon.classList.remove('hidden');
        themeToggleDarkIcon.classList.add('hidden');
        } else {
        themeToggleLightIcon.classList.add('hidden');
        themeToggleDarkIcon.classList.remove('hidden');
        }
    }
    updateToggleIcons();
    themeToggleBtn.addEventListener('click', function() {
        if (document.documentElement.classList.contains('dark')) {
        document.documentElement.classList.remove('dark');
        localStorage.setItem('theme', 'light');
        } else {
        document.documentElement.classList.add('dark');
        localStorage.setItem('theme', 'dark');
        }
    updateToggleIcons();
    });
    </script>
</body>
</html>