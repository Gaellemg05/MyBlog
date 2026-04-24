@extends('Layout')

@section('title', 'Community Posts')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-12" x-data="{ showForm: false }">
    
    <div class="flex items-end justify-between mb-20">
        <div>
            <h1 class="text-7xl font-serif text-blue-900 tracking-tighter leading-none mb-4">The Journal</h1>
            <p class="text-slate-400 font-bold uppercase tracking-[0.4em] text-[10px]">Documenting thoughts in silence</p>
        </div>
        @auth
        <button @click="showForm = !showForm" 
                class="bg-blue-600 hover:bg-blue-700 text-white w-14 h-14 rounded-full flex items-center justify-center transition-all shadow-2xl shadow-blue-500/20 transform active:scale-95 group">
            <svg x-show="!showForm" class="w-6 h-6 group-hover:rotate-90 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <svg x-show="showForm" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
        @endauth
    </div>

    <div x-show="showForm" 
         x-transition:enter="transition ease-out duration-500"
         x-transition:enter-start="opacity-0 transform -translate-y-8 scale-95"
         x-transition:enter-end="opacity-100 transform translate-y-0 scale-100"
         class="max-w-2xl mx-auto bg-white border border-blue-50 rounded-[2.5rem] p-10 mb-24 shadow-2xl shadow-blue-900/5">
        <form action="{{ route('posts.store') }}" method="POST" class="space-y-8">
            @csrf
            <div>
                <input type="text" name="title" placeholder="Give your thought a title..." required
                    class="w-full bg-transparent border-b-2 border-blue-50 rounded-none px-0 py-4 text-3xl font-serif text-blue-900 placeholder-slate-200 focus:outline-none focus:border-blue-600 transition-all">
            </div>
            <div>
                <textarea name="content" rows="4" placeholder="What's on your mind today?" required
                    class="w-full bg-slate-50 border-none rounded-3xl px-6 py-6 text-slate-600 placeholder-slate-300 focus:outline-none focus:ring-4 focus:ring-blue-500/5 transition-all resize-none text-lg"></textarea>
            </div>
            <div class="flex justify-between items-center pt-4">
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">No images, just pure words.</p>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-10 py-4 rounded-full font-bold transition-all shadow-xl shadow-blue-500/20 active:scale-95">
                    Release to the Journal
                </button>
            </div>
        </form>
    </div>

    <!-- Posts Grid -->
    <div class="max-w-4xl mx-auto space-y-32">
        @forelse($posts as $post)
        <article class="relative grid grid-cols-1 md:grid-cols-[120px_1fr] gap-12 group"
                 x-data="{ showMenu: false }">
            
            <!-- Side Date -->
            <div class="hidden md:flex flex-col items-center pt-2">
                <span class="text-5xl font-serif text-blue-100 font-bold leading-none mb-2 group-hover:text-blue-600 transition-colors duration-500">{{ $post->created_at->format('d') }}</span>
                <span class="text-[10px] font-bold text-slate-300 uppercase tracking-[0.3em] vertical-text">{{ $post->created_at->format('M Y') }}</span>
            </div>

            <div class="relative">
                <!-- User Tag -->
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-8 h-8 rounded-full bg-blue-50 flex items-center justify-center text-blue-600 text-[10px] font-bold border border-blue-100">
                        {{ strtoupper(substr($post->user->name, 0, 1)) }}
                    </div>
                    <span class="text-slate-400 font-bold text-[10px] uppercase tracking-widest">{{ $post->user->name }}</span>
                    <span class="h-px w-8 bg-slate-100"></span>
                    <span class="text-slate-300 text-[10px] font-medium">{{ $post->created_at->diffForHumans() }}</span>
                </div>

                <!-- Main Content -->
                <div class="mb-8">
                    <a href="{{ route('posts.show', $post) }}" class="block group/title">
                        <h2 class="text-4xl md:text-5xl font-serif text-blue-900 leading-[1.1] mb-6 group-hover/title:text-blue-600 transition-colors">
                            {{ $post->title }}
                        </h2>
                    </a>
                    <p class="text-slate-500 text-lg leading-relaxed font-medium line-clamp-3">
                        {{ $post->content }}
                    </p>
                </div>

                <!-- Interaction Bar -->
                <div class="flex items-center justify-between pt-8 border-t border-blue-50/50 mb-8">
                    <div class="flex items-center gap-8">
                        @auth
                        <form action="{{ route('posts.like', $post) }}" method="POST" class="flex items-center">
                            @csrf
                            <button type="submit" class="flex items-center gap-2 group/like">
                                <svg class="w-5 h-5 {{ $post->isLikedBy(auth()->id()) ? 'text-blue-600 fill-blue-600' : 'text-slate-300 group-hover/like:text-blue-400' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                </svg>
                                <span class="text-slate-400 font-bold text-xs">{{ $post->likes->count() }}</span>
                            </button>
                        </form>
                        @else
                        <a href="{{ route('login') }}" class="flex items-center gap-2 group/like">
                            <svg class="w-5 h-5 text-slate-300 group-hover/like:text-blue-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                            </svg>
                            <span class="text-slate-400 font-bold text-xs">{{ $post->likes->count() }}</span>
                        </a>
                        @endauth

                        <a href="{{ route('posts.show', $post) }}#comments" class="flex items-center gap-2 group/comment">
                            <svg class="w-5 h-5 text-slate-300 group-hover/comment:text-blue-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                            </svg>
                            <span class="text-slate-400 font-bold text-xs">{{ $post->comments->count() }}</span>
                        </a>
                    </div>

                    <div class="flex items-center gap-4">
                        @if(auth()->id() === $post->user_id)
                        <form action="{{ route('posts.destroy', $post) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-slate-200 hover:text-red-500 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                        @endif
                        <a href="{{ route('posts.show', $post) }}" class="text-blue-600 font-bold text-xs uppercase tracking-widest hover:text-blue-700 transition-colors">
                            Read Full Story
                        </a>
                    </div>
                </div>

                <!-- Inline Comment Form -->
                @auth
                <form action="{{ route('posts.comment', $post) }}" method="POST" class="relative group/comment-form">
                    @csrf
                    <input type="text" name="content" placeholder="Share a quick thought..." required
                        class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 text-sm text-slate-600 placeholder-slate-300 focus:outline-none focus:ring-4 focus:ring-blue-500/5 transition-all">
                    <button type="submit" class="absolute right-4 top-1/2 -translate-y-1/2 text-blue-600 font-bold text-xs uppercase tracking-widest opacity-0 group-hover/comment-form:opacity-100 transition-opacity">Post</button>
                </form>
                @endauth
            </div>
        </article>
        @empty
        <div class="text-center py-32 border-2 border-dashed border-blue-50 rounded-[3rem]">
            <p class="text-slate-300 font-serif text-2xl">The journal is currently empty.</p>
        </div>
        @endforelse
    </div>

    <style>
        .vertical-text {
            writing-mode: vertical-rl;
            text-orientation: mixed;
        }
    </style>
</div>
@endsection
