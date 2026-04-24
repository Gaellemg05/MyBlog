@extends('Layout')

@section('title', 'Users List')

@section('content')
<div class="max-w-7xl mx-auto px-6 lg:px-8 py-12">
    <div class="flex items-center justify-between mb-10">
        <h1 class="text-4xl font-serif text-blue-900 tracking-tight">Community Members</h1>
        <p class="text-slate-500 font-bold text-xs uppercase tracking-widest bg-blue-50 px-4 py-2 rounded-full border border-blue-100">Total users: {{ count($users) }}</p>
    </div>

    <div class="overflow-hidden bg-white border border-blue-100 rounded-[2rem] shadow-xl shadow-blue-900/5">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-blue-50 bg-slate-50/50">
                    <th class="px-8 py-5 text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em]">ID</th>
                    <th class="px-8 py-5 text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em]">Member</th>
                    <th class="px-8 py-5 text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em]">Email</th>
                    <th class="px-8 py-5 text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em]">Joined</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-blue-50">
                @foreach ($users as $user)
                <tr class="hover:bg-blue-50/30 transition-colors group">
                    <td class="px-8 py-5 text-sm text-slate-400 font-mono">#{{ str_pad($user->id, 3, '0', STR_PAD_LEFT) }}</td>
                    <td class="px-8 py-5">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center text-white text-xs font-bold shadow-lg shadow-blue-500/20">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <span class="text-blue-900 font-bold group-hover:text-blue-600 transition-colors">{{ $user->name }}</span>
                        </div>
                    </td>
                    <td class="px-8 py-5 text-sm text-slate-500 font-medium">{{ $user->email }}</td>
                    <td class="px-8 py-5 text-sm text-slate-400 font-medium">{{ $user->created_at ? $user->created_at->format('M d, Y') : 'N/A' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
