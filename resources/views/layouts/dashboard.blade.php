<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="Sistem Manajemen Kas Perusahaan – IRDIVE" />
    <title>@yield('title', 'Dashboard') – IRDIVE Kas</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        brand: {
                            50:  '#eef2ff',
                            100: '#e0e7ff',
                            200: '#c7d2fe',
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                            800: '#3730a3',
                            900: '#312e81',
                        }
                    }
                }
            }
        }
    </script>

    <style>
        body { font-family: 'Inter', sans-serif; }

        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

        /* Sidebar active state */
        .nav-link-active {
            background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);
            color: #fff !important;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.4);
        }
        .nav-link-active svg { color: #fff !important; }

        /* Card glass */
        .card-glass {
            background: rgba(255,255,255,0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }

        /* Subtle grid background */
        .main-bg {
            background-color: #f8fafc;
            background-image:
                linear-gradient(rgba(148,163,184,0.12) 1px, transparent 1px),
                linear-gradient(90deg, rgba(148,163,184,0.12) 1px, transparent 1px);
            background-size: 40px 40px;
        }

        /* Animated gradient on saldo card */
        .saldo-gradient {
            background: linear-gradient(135deg, #312e81 0%, #4f46e5 50%, #6366f1 100%);
        }

        /* Income card gradient */
        .income-gradient {
            background: linear-gradient(135deg, #064e3b 0%, #059669 100%);
        }

        /* Expense card gradient */
        .expense-gradient {
            background: linear-gradient(135deg, #7f1d1d 0%, #dc2626 100%);
        }

        /* Shimmer loader off (placeholder) */
        .transition-sidebar { transition: width 0.3s ease; }
    </style>
</head>
<body class="h-full bg-slate-50 text-slate-800 antialiased">

<div class="flex h-screen overflow-hidden">

    <!-- ════════════════════════════════════════════════════════════
         SIDEBAR
    ═══════════════════════════════════════════════════════════════ -->
    <aside id="sidebar"
           class="w-64 flex-shrink-0 flex flex-col bg-slate-900 text-white transition-sidebar overflow-y-auto">

        <!-- Brand / Logo -->
        <div class="flex items-center justify-center px-4 border-b border-slate-700/60 h-24 overflow-hidden relative">
            <img src="{{ asset('logo/irdive-logo.png') }}" alt="IRDIVE Logo" class="absolute w-full h-full object-contain scale-[2] origin-center cursor-pointer transition-transform hover:scale-[2.1]">
        </div>

        <!-- Navigation -->
        <nav class="flex-1 px-3 py-4 space-y-1">
            <p class="px-3 mb-2 text-xs font-semibold uppercase tracking-widest text-slate-500">Menu Utama</p>

            <!-- Dashboard -->
            <a href="{{ route('dashboard') }}"
               class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-300 hover:text-white hover:bg-slate-700/60 transition-all duration-200 text-sm font-medium
                      {{ request()->routeIs('dashboard') ? 'nav-link-active' : '' }}">
                <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('dashboard') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Dashboard
            </a>

            <p class="px-3 mt-4 mb-2 text-xs font-semibold uppercase tracking-widest text-slate-500">Master Data</p>

            <!-- Users -->
            <a href="{{ route('users.index') }}"
               class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-300 hover:text-white hover:bg-slate-700/60 transition-all duration-200 text-sm font-medium
                      {{ request()->routeIs('users.*') ? 'nav-link-active' : '' }}">
                <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('users.*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
                Anggota & Tim
            </a>

            <!-- Categories -->
            <a href="{{ route('categories.index') }}"
               class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-300 hover:text-white hover:bg-slate-700/60 transition-all duration-200 text-sm font-medium
                      {{ request()->routeIs('categories.*') ? 'nav-link-active' : '' }}">
                <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('categories.*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                </svg>
                Kategori Transaksi
            </a>

            <p class="px-3 mt-4 mb-2 text-xs font-semibold uppercase tracking-widest text-slate-500">Manajemen Kas</p>

            <!-- Kas Period -->
            <a href="{{ route('kas.index') }}"
               class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-300 hover:text-white hover:bg-slate-700/60 transition-all duration-200 text-sm font-medium
                      {{ request()->routeIs('kas.*') ? 'nav-link-active' : '' }}">
                <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('kas.*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
                Periode Kas
            </a>

            <!-- Transaksi -->
            <a href="{{ route('transactions.index') }}"
               class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-300 hover:text-white hover:bg-slate-700/60 transition-all duration-200 text-sm font-medium
                      {{ request()->routeIs('transactions.*') ? 'nav-link-active' : '' }}">
                <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('transactions.*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                </svg>
                Riwayat Transaksi
            </a>
        </nav>

        <!-- User Profile (bottom) -->
        <div class="px-4 py-4 border-t border-slate-700/60">
            @auth
            <div class="flex items-center gap-3 mb-3">
                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-indigo-400 to-indigo-600 flex items-center justify-center text-white text-sm font-bold flex-shrink-0">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <p class="text-sm font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-slate-400 truncate capitalize">{{ auth()->user()->role }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="w-full">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-3 py-2 text-sm font-semibold text-red-400 bg-red-400/10 rounded-lg hover:bg-red-400/20 hover:text-red-300 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    Keluar (Logout)
                </button>
            </form>
            @endauth
        </div>
    </aside>

    <!-- ════════════════════════════════════════════════════════════
         MAIN CONTENT AREA
    ═══════════════════════════════════════════════════════════════ -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">

        <!-- TOP NAVBAR -->
        <header class="flex-shrink-0 bg-white border-b border-slate-200 px-6 py-3.5 flex items-center justify-between shadow-sm z-10">
            <!-- Page Title -->
            <div class="flex items-center gap-3">
                <button id="toggleSidebar"
                        class="p-1.5 rounded-lg text-slate-500 hover:text-slate-700 hover:bg-slate-100 transition-colors"
                        aria-label="Toggle sidebar">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <div>
                    <h1 class="text-base font-semibold text-slate-800">@yield('page-title', 'Dashboard')</h1>
                    <p class="text-xs text-slate-500">@yield('page-subtitle', 'Ringkasan keuangan perusahaan')</p>
                </div>
            </div>

            <!-- Right side: date + profile -->
            <div class="flex items-center gap-4">
                <!-- Date -->
                <div class="hidden sm:flex items-center gap-2 text-sm text-slate-500">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    {{ now()->translatedFormat('l, d F Y') }}
                </div>

                <!-- Divider -->
                <div class="hidden sm:block w-px h-5 bg-slate-200"></div>

                <!-- Notification bell -->
                <button class="relative p-1.5 rounded-lg text-slate-500 hover:text-slate-700 hover:bg-slate-100 transition-colors" aria-label="Notifikasi">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full"></span>
                </button>

                <!-- Profile -->
                @auth
                <div class="flex items-center gap-2 cursor-pointer group">
                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-500 to-indigo-700 flex items-center justify-center text-white text-xs font-bold">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="hidden md:block">
                        <p class="text-sm font-medium text-slate-700 group-hover:text-slate-900">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-slate-500 capitalize">{{ auth()->user()->role }}</p>
                    </div>
                </div>
                @endauth
            </div>
        </header>

        <!-- Flash Messages -->
        @if(session('success'))
            <div class="mx-6 mt-4 flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl shadow-sm" role="alert">
                <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <p class="text-sm font-medium">{{ session('success') }}</p>
                <button onclick="this.parentElement.remove()" class="ml-auto text-emerald-500 hover:text-emerald-700">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="mx-6 mt-4 flex items-center gap-3 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl shadow-sm" role="alert">
                <svg class="w-5 h-5 text-red-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
                <p class="text-sm font-medium">{{ session('error') }}</p>
                <button onclick="this.parentElement.remove()" class="ml-auto text-red-500 hover:text-red-700">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                </button>
            </div>
        @endif

        <!-- Main Content Scrollable Area -->
        <main class="flex-1 overflow-y-auto main-bg">
            <div class="px-6 py-6">
                @yield('content')
            </div>
        </main>

        <!-- Footer -->
        <footer class="flex-shrink-0 bg-white border-t border-slate-200 px-6 py-2.5 flex items-center justify-between">
            <p class="text-xs text-slate-400">&copy; {{ date('Y') }} IRDIVE. Seluruh hak dilindungi.</p>
            <p class="text-xs text-slate-400">Versi 1.0.0 &middot; <span class="text-indigo-500 font-medium">Kas App</span></p>
        </footer>
    </div>
</div>

<!-- Sidebar Toggle Script -->
<script>
    const toggleBtn  = document.getElementById('toggleSidebar');
    const sidebar    = document.getElementById('sidebar');
    let sidebarOpen  = true;

    toggleBtn.addEventListener('click', () => {
        sidebarOpen = !sidebarOpen;
        if (sidebarOpen) {
            sidebar.classList.remove('w-0', 'overflow-hidden');
            sidebar.classList.add('w-64');
        } else {
            sidebar.classList.remove('w-64');
            sidebar.classList.add('w-0', 'overflow-hidden');
        }
    });
</script>

@stack('scripts')
</body>
</html>
