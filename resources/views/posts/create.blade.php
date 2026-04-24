@extends('Layout')

@section('title', 'Write a New Story')

@section('content')
<div class="max-w-3xl mx-auto px-6 py-24">
    <header class="mb-16">
        <a href="{{ route('posts.index') }}" class="text-blue-600 font-bold text-xs uppercase tracking-widest hover:text-blue-700 transition-colors flex items-center gap-2 mb-8">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back to Journal
        </a>
        <h1 class="text-6xl font-serif text-blue-900 tracking-tighter leading-none mb-4">Write a Story</h1>
        <p class="text-slate-400 font-bold uppercase tracking-[0.4em] text-[10px]">Your thoughts deserve a sanctuary</p>
    </header>

    <div class="bg-white border border-blue-50 rounded-[3rem] p-12 shadow-2xl shadow-blue-900/5">
        <form action="{{ route('posts.store') }}" method="POST" class="space-y-12">
            @csrf
            
            <div class="space-y-4">
                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em]">Headline</label>
                <input type="text" name="title" placeholder="Give your thought a title..." required
                    class="w-full bg-transparent border-b-2 border-blue-50 rounded-none px-0 py-6 text-4xl font-serif text-blue-900 placeholder-slate-200 focus:outline-none focus:border-blue-600 transition-all">
                @error('title')
                    <p class="text-red-500 text-xs mt-2 font-bold">{{ $message }}</p>
                @enderror
            </div>

            <div class="space-y-4">
                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em]">The Narrative</label>
                <textarea name="content" rows="12" placeholder="What's on your mind today? Let the words flow..." required
                    class="w-full bg-slate-50 border-none rounded-[2rem] px-8 py-8 text-slate-600 placeholder-slate-300 focus:outline-none focus:ring-8 focus:ring-blue-500/5 transition-all resize-none text-xl leading-relaxed"></textarea>
                @error('content')
                    <p class="text-red-500 text-xs mt-2 font-bold">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between pt-8 border-t border-blue-50">
                <p class="text-[10px] text-slate-400 font-medium italic">Your story will be preserved in the Journal.</p>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-12 py-5 rounded-full font-bold transition-all shadow-2xl shadow-blue-500/40 active:scale-95 text-lg">
                    Release to the Journal
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
