@extends('Layout')

@section('title', $post->title)

@section('content')
<div class="max-w-3xl mx-auto px-6 py-24">
    <!-- Post Header -->
    <header class="mb-20 text-center">
        <div class="flex items-center justify-center gap-4 mb-10">
            <div class="w-12 h-12 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold shadow-xl shadow-blue-500/20">
                {{ strtoupper(substr($post->user->name, 0, 1)) }}
            </div>
            <div class="text-left">
                <p class="text-blue-900 font-bold text-sm leading-tight">{{ $post->user->name }}</p>
                <p class="text-slate-400 text-[10px] font-bold uppercase tracking-widest leading-tight">{{ $post->created_at->format('M d, Y') }}</p>
            </div>
        </div>
        <h1 class="text-5xl md:text-7xl font-serif text-blue-900 leading-[1.1] mb-12 tracking-tighter">
            {{ $post->title }}
        </h1>
        <div class="h-px w-24 bg-blue-100 mx-auto"></div>
    </header>

    <!-- Post Body -->
    <div class="prose prose-xl prose-blue mx-auto mb-16">
        <p class="text-slate-600 text-xl md:text-2xl leading-relaxed font-medium first-letter:text-7xl first-letter:font-serif first-letter:text-blue-600 first-letter:mr-3 first-letter:float-left">
            {{ $post->content }}
        </p>
    </div>

    <!-- Create Post CTA -->
    <div class="max-w-xl mx-auto mb-24 text-center">
        <div class="bg-slate-50 border border-blue-50 rounded-[2.5rem] p-10">
            <h4 class="text-blue-900 font-serif text-2xl mb-4">Inspired by this thought?</h4>
            <p class="text-slate-500 mb-8 text-sm font-medium">Every perspective adds a new layer to our collective journal.</p>
            <a href="{{ route('posts.create') }}" class="inline-flex items-center gap-3 bg-blue-600 hover:bg-blue-700 text-white px-8 py-4 rounded-full font-bold transition-all shadow-xl shadow-blue-500/20 active:scale-95">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Write Your Story
            </a>
        </div>
    </div>

    <!-- Interactions -->
    <div class="flex items-center justify-between py-10 border-t border-b border-blue-50 mb-24">
        <div class="flex items-center gap-10">
            <form action="{{ route('posts.like', $post) }}" method="POST" class="flex items-center">
                @csrf
                <button type="submit" class="flex items-center gap-3 group/like">
                    <div class="w-14 h-14 rounded-full border border-blue-100 flex items-center justify-center group-hover/like:bg-blue-600 group-hover/like:text-white transition-all">
                        <svg class="w-6 h-6 {{ $post->isLikedBy(auth()->id()) ? 'text-blue-600 fill-blue-600 group-hover/like:text-white group-hover/like:fill-white' : 'text-slate-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                    </div>
                    <div>
                        <span class="block text-blue-900 font-bold leading-none">{{ $post->likes->count() }}</span>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Appreciations</span>
                    </div>
                </button>
            </form>

            <div class="flex items-center gap-3">
                <div class="w-14 h-14 rounded-full border border-blue-100 flex items-center justify-center text-slate-300">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                    </svg>
                </div>
                <div>
                    <span class="block text-blue-900 font-bold leading-none">{{ $post->comments->count() }}</span>
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Dialogues</span>
                </div>
            </div>
        </div>
        
        <button class="text-slate-300 hover:text-blue-600 transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg>
        </button>
    </div>

    <!-- Comments Section -->
    <section id="comments">
        <h3 class="text-2xl font-serif text-blue-900 mb-12">Dialogues</h3>
        
        <!-- Comment Input -->
        @auth
        <form action="{{ route('posts.comment', $post) }}" method="POST" class="mb-16">
            @csrf
            <div class="relative group">
                <textarea name="content" rows="1" placeholder="Join the conversation..." required
                    class="w-full bg-slate-50 border-b-2 border-blue-50 rounded-none px-0 py-4 text-slate-900 placeholder-slate-300 focus:outline-none focus:border-blue-600 transition-all resize-none"></textarea>
                <button type="submit" class="absolute right-0 bottom-4 text-blue-600 font-bold text-xs uppercase tracking-widest hover:text-blue-700 transition-colors">Submit</button>
            </div>
        </form>
        @endauth

        <div class="space-y-12">
            @foreach($post->comments as $comment)
            <div class="group">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-8 h-8 rounded-full bg-slate-50 flex items-center justify-center text-blue-600 text-[10px] font-bold border border-blue-100">
                        {{ strtoupper(substr($comment->user->name, 0, 1)) }}
                    </div>
                    <div>
                        <span class="text-blue-900 font-bold text-xs">{{ $comment->user->name }}</span>
                        <span class="text-[10px] text-slate-300 font-medium ml-2">{{ $comment->created_at->diffForHumans() }}</span>
                    </div>
                </div>
                <p class="text-slate-600 leading-relaxed pl-12 group-hover:text-slate-900 transition-colors">
                    {{ $comment->content }}
                </p>
            </div>
            @endforeach
        </div>
    </section>
</div>

<style>
.custom-scrollbar::-webkit-scrollbar { width: 4px; }
.custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
.custom-scrollbar::-webkit-scrollbar-thumb { background: #333; border-radius: 10px; }
</style>
@endsection
