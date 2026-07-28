<!DOCTYPE html>
<html lang="en" class="h-full antialiased">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes">
    <title>{{ $title ?? 'GeneaTree — Dynamic Family Heritage' }}</title>
    <meta name="description" content="Explore your multi-generational family heritage through an interactive visual family tree.">

    <!-- PWA Settings -->
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#14532d">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="GeneaTree">
    <link rel="apple-touch-icon" href="/icons/icon-192.png">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        tree: {
                            50:  '#f0fdf4',
                            100: '#dcfce7',
                            200: '#bbf7d0',
                            300: '#86efac',
                            400: '#4ade80',
                            500: '#22c55e',
                            600: '#16a34a',
                            700: '#15803d',
                            800: '#166534',
                            900: '#14532d',
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.4s ease-out',
                        'slide-down': 'slideDown 0.35s ease-out',
                    },
                    keyframes: {
                        fadeIn: { '0%': { opacity: '0', transform: 'translateY(-4px)' }, '100%': { opacity: '1', transform: 'translateY(0)' } },
                        slideDown: { '0%': { opacity: '0', transform: 'translateY(-12px)' }, '100%': { opacity: '1', transform: 'translateY(0)' } },
                    }
                }
            }
        }
    </script>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">


    @livewireStyles

    <style>
        body { font-family: 'Inter', sans-serif; background: #f0fdf4; touch-action: manipulation; }

        /* Tree connector lines */
        .tree-connector-v {
            width: 2px;
            background: linear-gradient(to bottom, #16a34a, #86efac);
            margin: 0 auto;
        }
        .tree-connector-h {
            height: 2px;
            background: linear-gradient(to right, #86efac, #16a34a, #86efac);
        }

        /* Node card hover lift */
        .tree-node-card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .tree-node-card:hover {
            transform: translateY(-3px);
        }

        /* Custom scrollbar for desktop & mobile smooth scroll */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #dcfce7; border-radius: 99px; }
        ::-webkit-scrollbar-thumb { background: #16a34a; border-radius: 99px; }

        /* Backdrop blur for modal */
        .modal-backdrop { backdrop-filter: blur(8px); }
    </style>
</head>
<body class="min-h-screen flex flex-col selection:bg-tree-500 selection:text-white">

    <!-- ====== NAVIGATION ====== -->
    <nav class="bg-white/95 backdrop-blur-md border-b border-tree-200 sticky top-0 z-40 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">

                <!-- Logo -->
                <a href="/" class="flex items-center gap-2.5 group">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-tree-600 to-tree-400 flex items-center justify-center shadow-md shadow-tree-300/50 group-hover:shadow-tree-400/60 transition-shadow">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </div>
                    <div>
                        <span class="text-xl font-black text-tree-800 tracking-tight">GeneaTree</span>
                        <span class="hidden sm:block text-[10px] font-medium text-tree-500 -mt-1 tracking-wider uppercase">Family Heritage</span>
                    </div>
                </a>

                <!-- Nav links -->
                <div class="flex items-center gap-2 sm:gap-3">
                    <a href="/" class="px-3 py-1.5 text-xs sm:text-sm font-bold text-tree-800 bg-tree-100 hover:bg-tree-200 rounded-xl transition flex items-center gap-1.5 border border-tree-300/60">
                        <svg class="w-4 h-4 text-tree-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        Family Lineage (Tree)
                    </a>

                    @auth
                        <a href="/dashboard" class="px-3 py-1.5 text-xs sm:text-sm font-bold text-indigo-700 bg-indigo-50 hover:bg-indigo-100 rounded-xl transition border border-indigo-200 flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            My Family (Manage)
                        </a>

                        <a href="/admin" class="px-3 py-1.5 text-xs sm:text-sm font-semibold text-white bg-tree-700 hover:bg-tree-800 rounded-xl transition shadow-sm flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Admin Panel
                        </a>

                        <form action="/logout" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="px-2.5 py-1.5 text-xs sm:text-sm font-medium text-red-600 hover:bg-red-50 rounded-lg transition">
                                Logout
                            </button>
                        </form>
                    @else
                        <a href="/admin/login" class="px-3.5 py-1.5 text-xs sm:text-sm font-semibold text-white bg-tree-600 hover:bg-tree-700 rounded-xl transition shadow-sm shadow-tree-400/30">
                            Sign In
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- ====== FLASH MESSAGES ====== -->
    @if (session('success'))
        <div class="max-w-7xl mx-auto w-full px-4 pt-4">
            <div class="p-3.5 rounded-xl bg-tree-50 border border-tree-300 text-tree-700 text-sm flex items-center gap-2.5 shadow-sm">
                <svg class="w-5 h-5 text-tree-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ session('success') }}
            </div>
        </div>
    @endif

    <!-- ====== MAIN CONTENT ====== -->
    <main class="flex-1 max-w-full mx-auto w-full py-6 sm:py-8 px-2 sm:px-6 lg:px-8">
        {{ $slot ?? '' }}
        @yield('content')
    </main>

    <!-- ====== FOOTER ====== -->
    <footer class="bg-tree-900 text-tree-300 py-6 text-center text-xs mt-auto">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex items-center justify-center gap-2 mb-1">
                <svg class="w-4 h-4 text-tree-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                <span class="font-semibold text-tree-200">GeneaTree</span>
            </div>
            <p>Multi-Generational Family Heritage Application · PWA Enabled</p>
        </div>
    </footer>

    @livewireScripts

    <!-- html2canvas for PNG Tree Export (must load after Livewire/Alpine) -->
    <script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js" defer></script>

    <!-- PWA Service Worker Registration -->
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js')
                    .then(reg => console.log('PWA ServiceWorker registered successfully:', reg.scope))
                    .catch(err => console.log('PWA ServiceWorker registration failed:', err));
            });
        }
    </script>
</body>
</html>
