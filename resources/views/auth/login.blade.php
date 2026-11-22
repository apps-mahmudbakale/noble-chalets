<x-layout title="Staff Login | StaySuite PMS" :fullWidth="true">
    <div class="min-h-screen bg-[#0A2540] flex items-center justify-center p-6 relative overflow-hidden">
        <!-- Ambient background glows -->
        <div class="absolute -top-32 -left-32 w-96 h-96 rounded-full bg-[#004ac6]/30 blur-3xl"></div>
        <div class="absolute -bottom-32 -right-32 w-96 h-96 rounded-full bg-[#39b8fd]/20 blur-3xl"></div>

        <div class="w-full max-w-md bg-[#0e2a4a]/90 backdrop-blur-xl border border-white/15 rounded-3xl p-8 shadow-2xl relative z-10 space-y-6">
            <!-- Header -->
            <div class="text-center space-y-2">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-gradient-to-tr from-[#004ac6] to-[#39b8fd] flex items-center justify-center font-['Geist'] font-extrabold text-2xl text-white shadow-xl shadow-[#004ac6]/40">
                    NC
                </div>
                <h1 class="font-['Geist'] text-2xl font-bold text-white tracking-tight">StaySuite PMS Login</h1>
                <p class="text-xs text-slate-300">Enter your credentials to access Noble Chalets portal</p>
            </div>

            @if (session('error'))
                <div class="px-4 py-3 rounded-xl bg-[#7f1d1d]/40 border border-[#ef4444]/40 text-sm text-red-100">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Login Form -->
            <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1">Email Address</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="w-full bg-[#081e35] border border-slate-700 rounded-xl px-4 py-3 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-[#39b8fd] focus:ring-2 focus:ring-[#39b8fd]/20 transition-all">
                    @error('email')
                        <p class="mt-1 text-xs text-red-300">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1">Password</label>
                    <input id="password" name="password" type="password" required autocomplete="current-password" class="w-full bg-[#081e35] border border-slate-700 rounded-xl px-4 py-3 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-[#39b8fd] focus:ring-2 focus:ring-[#39b8fd]/20 transition-all">
                    @error('password')
                        <p class="mt-1 text-xs text-red-300">{{ $message }}</p>
                    @enderror
                </div>

                <label class="flex items-center gap-2 text-xs text-slate-300">
                    <input type="checkbox" name="remember" value="1" class="w-3.5 h-3.5 rounded border-slate-600 bg-[#081e35] text-[#004ac6] focus:ring-[#39b8fd]">
                    Remember me
                </label>

                <button type="submit" class="w-full py-3 bg-[#004ac6] hover:bg-[#2563eb] text-white font-['Geist'] font-bold text-xs uppercase tracking-wider rounded-xl shadow-lg shadow-[#004ac6]/40 transition-all">
                    Sign In to Dashboard
                </button>
            </form>

            <div class="pt-4 border-t border-slate-800 text-center space-y-2">
                <p class="text-[11px] text-slate-500">Demo access: mahmud@noblechalets.ch / password</p>
                <a href="/" class="text-xs text-slate-400 hover:text-white transition-colors">
                    ← Back to Guest Landing Page
                </a>
            </div>
        </div>
    </div>
</x-layout>
