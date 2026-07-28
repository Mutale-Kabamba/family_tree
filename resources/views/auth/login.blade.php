@extends('layouts.app')

@section('content')
<div class="min-h-[70vh] flex items-center justify-center py-12 px-4">
    <div class="max-w-md w-full bg-slate-900 border border-slate-800 rounded-3xl p-8 shadow-2xl space-y-6 relative overflow-hidden">
        <div class="absolute -top-10 -right-10 w-40 h-40 bg-indigo-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="text-center space-y-2">
            <h2 class="text-2xl font-bold text-white">Sign In to GeneaTree</h2>
            <p class="text-xs text-slate-400">Access your generational member dashboard (Level 1 to Level 4)</p>
        </div>

        <form action="/login" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-white text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                @error('email')
                    <span class="text-xs text-red-400 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Password</label>
                <input type="password" name="password" required class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-white text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
            </div>

            <div class="flex items-center justify-between text-xs text-slate-400">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded bg-slate-800 border-slate-700 text-indigo-600 focus:ring-indigo-500">
                    Remember Me
                </label>
            </div>

            <button type="submit" class="w-full py-3 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white font-semibold rounded-xl text-sm transition shadow-lg shadow-indigo-500/20">
                Sign In
            </button>
        </form>

        <div class="pt-4 border-t border-slate-800/80 text-center text-xs text-slate-400 space-y-2">
            <p>Demo Level Accounts (Password: <code class="text-indigo-300 bg-slate-800 px-1.5 py-0.5 rounded">password</code>):</p>
            <div class="grid grid-cols-2 gap-1 text-[11px] font-mono text-slate-300">
                <span>L1: grandparent@family.test</span>
                <span>L2: parent@family.test</span>
                <span>L3: child@family.test</span>
                <span>L4: greatchild@family.test</span>
            </div>
        </div>
    </div>
</div>
@endsection
