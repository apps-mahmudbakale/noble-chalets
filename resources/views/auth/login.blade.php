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

            <!-- Login Form -->
            <form action="/dashboard" method="GET" class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1">Email Address</label>
                    <input type="email" value="mahmud@noblechalets.ch" required class="w-full bg-[#081e35] border border-slate-700 rounded-xl px-4 py-3 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-[#39b8fd] focus:ring-2 focus:ring-[#39b8fd]/20 transition-all">
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider">Password</label>
                        <a href="#" class="text-xs text-[#39b8fd] hover:underline">Forgot?</a>
                    </div>
                    <input type="password" value="••••••••••••" required class="w-full bg-[#081e35] border border-slate-700 rounded-xl px-4 py-3 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-[#39b8fd] focus:ring-2 focus:ring-[#39b8fd]/20 transition-all">
                </div>

                <button type="submit" class="w-full py-3 bg-[#004ac6] hover:bg-[#2563eb] text-white font-['Geist'] font-bold text-xs uppercase tracking-wider rounded-xl shadow-lg shadow-[#004ac6]/40 transition-all">
                    Sign In to Dashboard
                </button>
            </form>

            <div class="pt-4 border-t border-slate-800 text-center">
                <a href="/" class="text-xs text-slate-400 hover:text-white transition-colors">
                    ← Back to Guest Landing Page
                </a>
            </div>
        </div>
    </div>
</x-layout>
