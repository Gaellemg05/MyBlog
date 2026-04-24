<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Dynamic page title -->
    <title>@yield('title', 'MyBlog')</title>
    
    <!-- Basic SEO meta -->
    <meta name="description" content="@yield('meta_description', 'Thoughts on design, life, technology, and slow living.')">
    <meta name="author" content="Elate Ekoa">
    
    <!-- Favicon (add your own later) -->
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">

    <!-- Tailwind CDN (for development / simple projects) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    @stack('styles') <!-- Allow pages to add extra CSS -->
</head>

<body class="bg-slate-50 text-slate-900 min-h-screen antialiased selection:bg-blue-600/20 selection:text-blue-900"
      x-data="{ showWelcome: {{ session('welcome') && auth()->check() ? 'true' : 'false' }}, progress: 100 }"
      x-init="if(showWelcome) { 
          let interval = setInterval(() => { 
              progress -= 2; 
              if(progress <= 0) { 
                  clearInterval(interval); 
                  showWelcome = false; 
              } 
          }, 100); 
      }">

    <!-- Navigation -->
    <x-navbar />

    <!-- Welcome Notification -->
    <template x-if="showWelcome">
        <div class="fixed top-24 right-8 z-[60] w-80 bg-white border border-blue-100 rounded-2xl shadow-2xl shadow-blue-500/10 overflow-hidden"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 transform translate-x-10"
             x-transition:enter-end="opacity-100 transform translate-x-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 transform translate-x-0"
             x-transition:leave-end="opacity-0 transform translate-x-10">
            <div class="p-5">
                <div class="flex items-center gap-4 mb-3">
                    <div class="w-12 h-12 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold shadow-lg shadow-blue-500/20">
                        {{ auth()->check() ? strtoupper(substr(auth()->user()->name, 0, 1)) : '' }}
                    </div>
                    <div>
                        <h4 class="text-slate-900 font-bold">Hello, {{ auth()->check() ? explode(' ', auth()->user()->name)[0] : '' }}!</h4>
                        <p class="text-blue-600 text-xs font-medium">Welcome back to MyBlog</p>
                    </div>
                </div>
                <!-- Progress Bar -->
                <div class="h-1 w-full bg-blue-50 rounded-full overflow-hidden">
                    <div class="h-full bg-blue-600 transition-all duration-100 ease-linear" :style="`width: ${progress}%` font-size: 0px"></div>
                </div>
            </div>
        </div>
    </template>

    <!-- Flash Messages -->
    <div class="fixed bottom-8 left-8 z-[60] space-y-4">
        @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
             class="bg-white border border-blue-100 rounded-2xl shadow-2xl p-4 flex items-center gap-4 transition-all"
             x-transition:leave="opacity-0 translate-y-4">
            <div class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center text-white">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
            </div>
            <p class="text-sm font-bold text-blue-900">{{ session('success') }}</p>
        </div>
        @endif

        @if(session('error'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
             class="bg-white border border-red-100 rounded-2xl shadow-2xl p-4 flex items-center gap-4 transition-all"
             x-transition:leave="opacity-0 translate-y-4">
            <div class="w-8 h-8 rounded-full bg-red-600 flex items-center justify-center text-white">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/></svg>
            </div>
            <p class="text-sm font-bold text-red-900">{{ session('error') }}</p>
        </div>
        @endif
    </div>

    <!-- Main content -->
    <main class="min-h-[calc(100vh-160px)]">
        @yield('content')
    </main>

    <!-- Footer -->
    <x-footer />

    <!-- Mobile menu toggle script -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const btn = document.getElementById('mobile-menu-btn');
            const menu = document.getElementById('mobile-menu');
            const menuOpen = document.getElementById('menu-open');
            const menuClose = document.getElementById('menu-close');

            if (btn && menu) {
                btn.addEventListener('click', () => {
                    menu.classList.toggle('hidden');
                    menuOpen.classList.toggle('hidden');
                    menuClose.classList.toggle('hidden');
                    
                    const expanded = !menu.classList.contains('hidden');
                    btn.setAttribute('aria-expanded', expanded);
                    
                    // Optional: trap focus inside mobile menu (accessibility)
                    if (expanded) {
                        menu.querySelector('a')?.focus();
                    }
                });

                // Close menu on Escape key
                document.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape' && !menu.classList.contains('hidden')) {
                        btn.click();
                    }
                });
            }
        });
    </script>

    @stack('scripts') <!-- Allow pages to add extra JS -->

</body>
</html>