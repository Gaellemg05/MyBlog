@extends('Layout')

@section('title', 'Login')

@section('content')
<div class="min-h-screen flex items-center justify-center px-6 py-12">
    <div class="w-full max-w-md">
        <!-- Header -->
        <div class="mb-10 text-center">
            <h1 class="text-4xl font-serif font-bold text-blue-900 mb-3">Welcome Back</h1>
            <p class="text-slate-500 font-medium">Login to your account</p>
        </div>

        <!-- Login Form -->
        <form method="POST" action="{{ route('login') }}" class="space-y-6">
            @csrf

            <!-- Email Field -->
            <div>
                <label for="email" class="block text-sm font-bold text-slate-700 mb-2">Email Address</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email"
                    value="{{ old('email') }}"
                    class="w-full px-5 py-3 bg-white border border-blue-100 rounded-2xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-blue-400 transition-all"
                    placeholder="your@email.com"
                    required
                >
                @error('email')
                    <span class="text-red-500 text-xs mt-2 block font-bold">{{ $message }}</span>
                @enderror
            </div>

            <!-- Password Field -->
            <div>
                <label for="password" class="block text-sm font-bold text-slate-700 mb-2">Password</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password"
                    class="w-full px-5 py-3 bg-white border border-blue-100 rounded-2xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-blue-400 transition-all"
                    placeholder="Your password"
                    required
                >
                @error('password')
                    <span class="text-red-500 text-xs mt-2 block font-bold">{{ $message }}</span>
                @enderror
            </div>

            <!-- Remember Me -->
            <div class="flex items-center">
                <input 
                    type="checkbox" 
                    id="remember" 
                    name="remember"
                    class="w-5 h-5 bg-white border border-blue-100 rounded-lg accent-blue-600 cursor-pointer focus:ring-blue-500/10"
                >
                <label for="remember" class="ml-3 text-sm text-slate-500 font-medium cursor-pointer">Remember me</label>
            </div>

            <!-- Submit Button -->
            <button 
                type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 px-6 rounded-2xl transition-all shadow-xl shadow-blue-500/20 active:scale-95"
            >
                Login
            </button>
        </form>

        <!-- Register Link -->
        <div class="mt-8 text-center">
            <p class="text-slate-500 font-medium">
                Don't have an account? 
                <a href="{{ route('register') }}" class="text-blue-600 hover:text-blue-700 font-bold transition-colors underline underline-offset-4 decoration-blue-100 hover:decoration-blue-400">Register here</a>
            </p>
        </div>
    </div>
</div>
@endsection
