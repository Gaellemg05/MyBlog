<header class="fixed top-0 left-0 right-0 z-50 bg-white/90 backdrop-blur-xl border-b border-blue-100 transition-all duration-300 shadow-sm">
  <nav class="max-w-7xl mx-auto px-6 lg:px-8">
    <div class="flex items-center justify-between h-20">
      
      <!-- Logo / Brand -->
      <a href="/" class="text-2xl font-serif tracking-tight text-blue-900 hover:text-blue-700 transition-colors">
        MyBlog
      </a>

      <!-- Desktop menu -->
      <div class="hidden md:flex items-center gap-10">
        <a href="/" class="text-slate-600 hover:text-blue-600 transition-colors text-sm font-semibold tracking-wide">Home</a>
        <a href="/about" class="text-slate-600 hover:text-blue-600 transition-colors text-sm font-semibold tracking-wide">About</a>
        <a href="/contact" class="text-slate-600 hover:text-blue-600 transition-colors text-sm font-semibold tracking-wide">Contact</a>
        <a href="{{ route('posts.index') }}" class="text-slate-600 hover:text-blue-600 transition-colors text-sm font-semibold tracking-wide">Post</a>
        <a href="/users" class="text-slate-600 hover:text-blue-600 transition-colors text-sm font-semibold tracking-wide">Users</a>
        
        @auth
          <a href="{{ route('posts.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-full shadow-lg shadow-blue-500/20 transition-all active:scale-95 text-sm font-bold">Write Story</a>
          <a href="{{ route('logout') }}" 
             onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
             class="text-rose-500 hover:text-rose-400 transition-colors text-sm font-medium tracking-wide">
            Logout
          </a>
          <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
          </form>
        @else
          <a href="{{ route('login') }}" class="text-slate-600 hover:text-blue-600 transition-colors text-sm font-semibold tracking-wide">Login</a>
          <a href="{{ route('register') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-full shadow-lg shadow-blue-500/20 transition-all active:scale-95 text-sm font-bold">Register</a>
        @endauth
      </div>

      <!-- Right side (mobile toggle only – no extra CTA) -->
      <div class="flex items-center">
        <!-- Mobile menu button -->
        <button id="mobile-menu-btn" 
                class="md:hidden text-gray-300 hover:text-white focus:outline-none"
                aria-label="Toggle menu"
                aria-expanded="false">
          <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path id="menu-open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" class="text-slate-900"/>
            <path id="menu-close" class="hidden text-slate-900" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
          </svg>
        </button>
      </div>
    </div>

    <!-- Mobile menu panel -->
    <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-blue-50 overflow-hidden transition-all duration-300 ease-in-out">
      <div class="px-6 py-8 space-y-6">
        <a href="/" class="block text-slate-600 hover:text-blue-600 text-lg font-semibold transition-colors">Home</a>
        <a href="/about" class="block text-slate-600 hover:text-blue-600 text-lg font-semibold transition-colors">About</a>
        <a href="/contact" class="block text-slate-600 hover:text-blue-600 text-lg font-semibold transition-colors">Contact</a>
        <a href="{{ route('posts.index') }}" class="block text-slate-600 hover:text-blue-600 text-lg font-semibold transition-colors">Post</a>
        <a href="/users" class="block text-slate-600 hover:text-blue-600 text-lg font-semibold transition-colors">Users</a>
        
        @auth
          <a href="{{ route('posts.create') }}" class="block bg-blue-600 hover:bg-blue-700 text-white px-4 py-3 rounded-xl text-lg font-bold text-center shadow-lg shadow-blue-500/20">Write Story</a>
          <a href="{{ route('logout') }}" 
             onclick="event.preventDefault(); document.getElementById('logout-form-mobile').submit();"
             class="block text-rose-500 hover:text-rose-400 text-lg font-medium transition-colors">
            Logout
          </a>
          <form id="logout-form-mobile" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
          </form>
        @else
          <a href="{{ route('login') }}" class="block text-slate-600 hover:text-blue-600 text-lg font-semibold transition-colors">Login</a>
          <a href="{{ route('register') }}" class="block bg-blue-600 hover:bg-blue-700 text-white px-4 py-3 rounded-xl text-lg font-bold text-center shadow-lg shadow-blue-500/20">Register</a>
        @endauth
      </div>
    </div>
  </nav>
</header>

<!-- Spacer so content isn't hidden under fixed navbar -->
<div class="h-20"></div>