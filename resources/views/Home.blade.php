@extends('Layout')

@section('title', 'Welcome to MyBlog')

@section('content')
<div class="relative overflow-hidden pt-16 pb-32">
    <!-- Hero Section -->
    <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">
        <div class="text-left max-w-4xl">
            <h2 class="text-blue-600 font-bold uppercase tracking-[0.3em] text-xs mb-6 animate-fade-in">The Art of Expression</h2>
            <h1 class="text-7xl md:text-9xl font-serif text-blue-900 tracking-tighter mb-10 animate-fade-in leading-[0.85]">
                Curating <span class="italic font-light text-slate-400">Silence</span> & <span class="text-blue-600 underline decoration-blue-100 underline-offset-[12px]">Words.</span>
            </h1>
            <p class="max-w-xl text-slate-500 text-xl md:text-2xl leading-relaxed mb-16 font-medium border-l-4 border-blue-100 pl-8">
                Welcome to a refined digital sanctuary where thoughts are preserved, and stories find their rhythmic resonance.
            </p>
            <div class="flex items-center gap-10">
                <a href="{{ route('posts.index') }}" class="group flex items-center gap-4 text-blue-900 font-bold text-lg hover:text-blue-600 transition-all">
                    <span class="w-14 h-14 bg-blue-600 rounded-full flex items-center justify-center text-white shadow-2xl shadow-blue-500/40 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </span>
                    <span class="tracking-tight">Enter the Journal</span>
                </a>
                <div class="h-px w-24 bg-slate-200"></div>
                <a href="/about" class="text-slate-400 hover:text-blue-600 transition-colors font-bold text-sm uppercase tracking-widest">
                    Our Philosophy
                </a>
            </div>
        </div>
    </div>

    <!-- Philosophy Section -->
    <div class="mt-40 max-w-7xl mx-auto px-6 lg:px-8 pb-40">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-24 items-center">
            <div class="space-y-12">
                <div class="inline-block px-4 py-1 rounded-full bg-blue-50 border border-blue-100 text-[10px] font-bold text-blue-600 uppercase tracking-[0.2em]">Our Essence</div>
                <h3 class="text-4xl md:text-5xl font-serif text-blue-900 leading-tight">We believe that every word carries its own <span class="text-blue-600">weight.</span></h3>
                <div class="space-y-8 text-slate-500 font-medium leading-relaxed text-lg">
                    <p>In an age of rapid consumption, we offer a pause. A space where the velocity of life meets the stillness of the page. Our journal is not just a collection of posts, but a testament to the power of deliberate thought.</p>
                    <p>No distractions. No visual noise. Just the raw, unadulterated beauty of language and the stories that bind us together as a community of thinkers.</p>
                </div>
                <div class="flex gap-12 pt-4">
                    <div>
                        <span class="block text-3xl font-serif text-blue-900 mb-1">99%</span>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Focus on Text</span>
                    </div>
                    <div class="w-px h-12 bg-slate-100"></div>
                    <div>
                        <span class="block text-3xl font-serif text-blue-900 mb-1">∞</span>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Thought Capacity</span>
                    </div>
                </div>
            </div>
            
            <div class="relative">
                <div class="aspect-[4/5] bg-blue-50 rounded-[4rem] flex items-center justify-center p-12 overflow-hidden">
                    <div class="text-slate-200 font-serif text-[12rem] leading-none absolute -bottom-10 -right-10 select-none">"</div>
                    <p class="text-2xl md:text-3xl font-serif text-blue-900 italic leading-relaxed relative z-10">
                        "Writing is the only way I have to explain my own life to myself."
                    </p>
                </div>
                <!-- Decorative elements -->
                <div class="absolute -top-10 -left-10 w-40 h-40 bg-blue-600/5 rounded-full blur-3xl"></div>
                <div class="absolute -bottom-10 -right-10 w-60 h-60 bg-blue-600/5 rounded-full blur-3xl"></div>
            </div>
        </div>
    </div>

    <!-- Background Elements -->
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full pointer-events-none overflow-hidden">
        <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-blue-500/5 blur-[120px] rounded-full"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-indigo-500/5 blur-[120px] rounded-full"></div>
    </div>
</div>

<style>
@keyframes fade-in {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}
.animate-fade-in {
    animation: fade-in 1s ease-out forwards;
}
</style>
@endsection