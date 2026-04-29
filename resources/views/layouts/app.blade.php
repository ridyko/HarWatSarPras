<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Harwat Sarpras') | Harwat Sarpras</title>
    
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#eff6ff', 100: '#dbeafe', 200: '#bfdbfe', 300: '#93c5fd', 
                            400: '#60a5fa', 500: '#3b82f6', 600: '#2563eb', 700: '#1d4ed8', 
                            800: '#1e40af', 900: '#1e3a8a', 950: '#172554',
                        },
                        accent: '#fbbf24',
                    },
                    fontFamily: {
                        sans: ['Outfit', 'Inter', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        [v-cloak] { display: none; }
        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .dark .glass {
            background: rgba(15, 23, 42, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
    </style>

    <script>
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
</head>
<body class="h-full bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100 transition-colors duration-300 font-sans">
    
    <div class="flex min-h-screen overflow-hidden">
        
        <!-- Sidebar -->
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-72 bg-white dark:bg-slate-900 border-r border-slate-200 dark:border-slate-800 transition-transform duration-300 transform -translate-x-full lg:translate-x-0">
            <div class="flex flex-col h-full">
                <!-- Sidebar Header -->
                <div class="p-6">
                    <div class="flex items-center gap-3">
                        <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-primary-600 shadow-lg shadow-primary-500/30">
                            <i class="fa-solid fa-screwdriver-wrench text-white"></i>
                        </div>
                        <h1 class="text-xl font-bold tracking-tight text-slate-800 dark:text-white">Harwat <span class="text-primary-600">Sarpras</span></h1>
                    </div>
                </div>

                <!-- Navigation -->
                <nav class="flex-1 px-4 py-4 space-y-1 overflow-y-auto">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ Request::is('dashboard') ? 'bg-primary-50 dark:bg-primary-900/20 text-primary-600 dark:text-primary-400 font-semibold shadow-sm' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                        <i class="fa-solid fa-grid-2 text-lg"></i>
                        <span>Ringkasan Dashboard</span>
                    </a>

                    @if(auth()->user()->role == 'super_admin' || auth()->user()->role == 'manager')
                    <a href="{{ route('assets.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ Request::is('assets*') ? 'bg-primary-50 dark:bg-primary-900/20 text-primary-600 dark:text-primary-400 font-semibold shadow-sm' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                        <i class="fa-solid fa-cubes-stacked text-lg"></i>
                        <span>Inventaris Aset</span>
                    </a>
                    @else
                    <a href="{{ route('assets.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ Request::is('assets*') ? 'bg-primary-50 dark:bg-primary-900/20 text-primary-600 dark:text-primary-400 font-semibold shadow-sm' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                        <i class="fa-solid fa-list-ul text-lg"></i>
                        <span>Daftar Aset</span>
                    </a>
                    @endif

                    <a href="{{ route('requests.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ Request::is('requests*') ? 'bg-primary-50 dark:bg-primary-900/20 text-primary-600 dark:text-primary-400 font-semibold shadow-sm' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                        <i class="fa-solid fa-headset text-lg"></i>
                        <span>Pusat Bantuan</span>
                    </a>

                    @if(in_array(auth()->user()->role, ['super_admin', 'manager', 'teknisi']))
                    <a href="{{ route('maintenance.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ Request::is('maintenance*') ? 'bg-primary-50 dark:bg-primary-900/20 text-primary-600 dark:text-primary-400 font-semibold shadow-sm' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                        <i class="fa-solid fa-tools text-lg"></i>
                        <span>Perintah Kerja</span>
                    </a>
                    @endif

                    @if(auth()->user()->role == 'super_admin' || auth()->user()->role == 'manager')
                    <a href="{{ route('reports.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ Request::is('reports*') ? 'bg-primary-50 dark:bg-primary-900/20 text-primary-600 dark:text-primary-400 font-semibold shadow-sm' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                        <i class="fa-solid fa-chart-line text-lg"></i>
                        <span>Log Analitik</span>
                    </a>
                    @endif
                </nav>

                <!-- Sidebar Footer -->
                <div class="p-4 mt-auto border-t border-slate-200 dark:border-slate-800">
                    <div class="flex items-center gap-3 p-3 rounded-2xl bg-slate-50 dark:bg-slate-800/50">
                        <div class="flex items-center justify-center w-10 h-10 rounded-full bg-accent text-slate-900 font-bold">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-bold truncate text-slate-800 dark:text-white">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-slate-500 truncate">{{ ucfirst(str_replace('_', ' ', auth()->user()->role)) }}</p>
                        </div>
                    </div>
                    
                    <form method="POST" action="{{ route('logout') }}" class="mt-3">
                        @csrf
                        <button type="submit" class="flex items-center justify-center w-full gap-2 px-4 py-2 text-sm font-semibold text-white bg-red-500 rounded-xl hover:bg-red-600 transition-colors shadow-lg shadow-red-500/20">
                            <i class="fa-solid fa-sign-out-alt"></i>
                            <span>Keluar Sesi</span>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Content Wrapper -->
        <div class="flex-1 lg:ml-72 flex flex-col min-h-screen">
            
            <!-- Top Navbar -->
            <header class="sticky top-0 z-40 flex items-center justify-between px-6 py-4 glass">
                <div class="flex items-center gap-4">
                    <button id="mobile-sidebar-toggle" class="lg:hidden p-2 text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl">
                        <i class="fa-solid fa-bars-staggered text-xl"></i>
                    </button>
                    <div>
                        <h2 class="text-lg font-bold text-slate-800 dark:text-white">@yield('header_title', 'Harwat Sarpras')</h2>
                        <p class="hidden sm:block text-sm text-slate-500 dark:text-slate-400">@yield('header_subtitle', 'Sistem Manajemen Pemeliharaan Terpadu')</p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <button id="theme-toggle" class="p-2.5 text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl transition-all duration-200">
                        <i class="fa-solid fa-moon text-lg dark:hidden"></i>
                        <i class="fa-solid fa-sun text-lg hidden dark:block text-yellow-400"></i>
                    </button>
                    <div class="h-6 w-px bg-slate-200 dark:bg-slate-800"></div>
                    <button class="p-2.5 text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl">
                        <i class="fa-solid fa-bell text-lg"></i>
                    </button>
                    <button class="p-2.5 text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl">
                        <i class="fa-solid fa-cog text-lg"></i>
                    </button>
                </div>
            </header>

            <!-- Content Area -->
            <main class="flex-1 p-6 sm:p-8 space-y-8 animate-fade-in">
                
                <!-- Notifications -->
                @if(session('success'))
                <div class="flex items-center gap-3 p-4 text-emerald-700 bg-emerald-50 dark:bg-emerald-900/20 dark:text-emerald-400 border border-emerald-100 dark:border-emerald-800 rounded-2xl">
                    <i class="fa-solid fa-circle-check text-xl"></i>
                    <p class="text-sm font-semibold">{{ session('success') }}</p>
                </div>
                @endif

                @if(session('error'))
                <div class="flex items-center gap-3 p-4 text-rose-700 bg-rose-50 dark:bg-rose-900/20 dark:text-rose-400 border border-rose-100 dark:border-rose-800 rounded-2xl">
                    <i class="fa-solid fa-triangle-exclamation text-xl"></i>
                    <p class="text-sm font-semibold">{{ session('error') }}</p>
                </div>
                @endif

                @yield('content')
            </main>

            <!-- Footer -->
            <footer class="p-6 text-center border-t border-slate-200 dark:border-slate-800">
                <p class="text-sm text-slate-500 dark:text-slate-400">&copy; 2026 Harwat Sarpras Ecosystem. Built for Excellence.</p>
            </footer>
        </div>
    </div>

    <!-- Scripts -->
    <script>
        // Theme Toggle Logic
        const themeToggle = document.getElementById('theme-toggle');
        themeToggle.addEventListener('click', () => {
            if (document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('theme', 'light');
            } else {
                document.documentElement.classList.add('dark');
                localStorage.setItem('theme', 'dark');
            }
        });

        // Mobile Sidebar Toggle
        const mobileToggle = document.getElementById('mobile-sidebar-toggle');
        const sidebar = document.getElementById('sidebar');
        mobileToggle.addEventListener('click', () => {
            sidebar.classList.toggle('-translate-x-full');
        });

        // Close sidebar on click outside on mobile
        document.addEventListener('click', (e) => {
            if (window.innerWidth < 1024) {
                if (!sidebar.contains(e.target) && !mobileToggle.contains(e.target)) {
                    sidebar.classList.add('-translate-x-full');
                }
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
