<aside class="w-full lg:w-64 bg-navy-dark text-white flex-shrink-0 flex flex-col justify-between min-h-screen border-r border-primary/10">
    <div>
        <!-- Brand Header -->
        <div class="h-20 px-6 flex items-center justify-between border-b border-primary/10">
            <a href="/" class="flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-primary to-secondary flex items-center justify-center font-['Geist'] font-bold text-lg text-white shadow-md shadow-primary/30 group-hover:scale-105 transition-transform">
                    NC
                </div>
                <div>
                    <span class="font-['Geist'] font-bold text-lg tracking-tight text-white block leading-tight">Noble Chalets</span>
                    <span class="text-[11px] font-medium text-[#89ceff] tracking-wider uppercase block">StaySuite PMS Pro</span>
                </div>
            </a>
        </div>

        <!-- Property Switcher Badge -->
        <div class="p-4 mx-3 my-3 bg-primary/10 rounded-xl border border-primary/30 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-2.5 h-2.5 rounded-full bg-success animate-pulse"></div>
                <span class="text-xs font-semibold text-outline-variant">Main Resort (Alpine)</span>
            </div>
            <svg class="w-4 h-4 text-outline-variant" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
        </div>

        <!-- Navigation Menu -->
        <nav class="px-3 py-2 space-y-1">
            <p class="px-3 text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Operations</p>

            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all {{ request()->routeIs('dashboard') ? 'bg-primary text-white font-semibold shadow-md shadow-primary/30' : 'text-outline-variant hover:bg-primary/10 hover:text-white' }}">
                <svg class="w-5 h-5 text-current" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                <span>Executive Dashboard</span>
            </a>

            <a href="{{ route('reservations') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all {{ request()->routeIs('reservations') ? 'bg-primary text-white font-semibold shadow-md shadow-primary/30' : 'text-outline-variant hover:bg-primary/10 hover:text-white' }}">
                <svg class="w-5 h-5 text-current" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <span>Reservations</span>
            </a>

            <a href="{{ route('front-desk') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all {{ request()->routeIs('front-desk') ? 'bg-primary text-white font-semibold shadow-md shadow-primary/30' : 'text-outline-variant hover:bg-primary/10 hover:text-white' }}">
                <svg class="w-5 h-5 text-current" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2h8a2 2 0 012 2v1"/></svg>
                <span>Front Desk</span>
            </a>

            <a href="{{ route('rooms.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all {{ request()->routeIs('rooms.*') ? 'bg-primary text-white font-semibold shadow-md shadow-primary/30' : 'text-outline-variant hover:bg-primary/10 hover:text-white' }}">
                <svg class="w-5 h-5 text-current" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                <span>Rooms & Suites</span>
            </a>

            <p class="px-3 text-[10px] font-bold text-outline-variant uppercase tracking-wider pt-4 mb-2">Finance & CRM</p>

            <a href="{{ route('accounting') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all {{ request()->routeIs('accounting') ? 'bg-primary text-white font-semibold shadow-md shadow-primary/30' : 'text-outline-variant hover:bg-primary/10 hover:text-white' }}">
                <svg class="w-5 h-5 text-current" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>Accounting & Finance</span>
            </a>

            <a href="{{ route('expenses.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all {{ request()->routeIs('expenses.*') ? 'bg-primary text-white font-semibold shadow-md shadow-primary/30' : 'text-outline-variant hover:bg-primary/10 hover:text-white' }}">
                <svg class="w-5 h-5 text-current" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"/></svg>
                <span>Expenses</span>
            </a>

            <a href="{{ route('reports') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all {{ request()->routeIs('reports') ? 'bg-primary text-white font-semibold shadow-md shadow-primary/30' : 'text-outline-variant hover:bg-primary/10 hover:text-white' }}">
                <svg class="w-5 h-5 text-current" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                <span>Reports & Analytics</span>
            </a>

            <a href="{{ route('guests') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all {{ request()->routeIs('guests') ? 'bg-primary text-white font-semibold shadow-md shadow-primary/30' : 'text-outline-variant hover:bg-primary/10 hover:text-white' }}">
                <svg class="w-5 h-5 text-current" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                <span>Guest Directory</span>
            </a>

            <a href="{{ route('staff.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all {{ request()->routeIs('staff.*') ? 'bg-primary text-white font-semibold shadow-md shadow-primary/30' : 'text-outline-variant hover:bg-primary/10 hover:text-white' }}">
                <svg class="w-5 h-5 text-current" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                <span>Staff Roster</span>
            </a>

            @role('admin')
            <p class="px-3 text-[10px] font-bold text-outline-variant uppercase tracking-wider pt-4 mb-2">Administration</p>

            <a href="{{ route('users.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all {{ request()->routeIs('users.*') ? 'bg-primary text-white font-semibold shadow-md shadow-primary/30' : 'text-outline-variant hover:bg-primary/10 hover:text-white' }}">
                <svg class="w-5 h-5 text-current" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>Users</span>
            </a>

            <a href="{{ route('roles.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all {{ request()->routeIs('roles.*') ? 'bg-primary text-white font-semibold shadow-md shadow-primary/30' : 'text-outline-variant hover:bg-primary/10 hover:text-white' }}">
                <svg class="w-5 h-5 text-current" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                <span>Roles & Permissions</span>
            </a>
            @endrole

            <p class="px-3 text-[10px] font-bold text-outline-variant uppercase tracking-wider pt-4 mb-2">Public Portal</p>

            <a href="/" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-outline-variant hover:bg-primary/10 hover:text-white transition-all">
                <svg class="w-5 h-5 text-current" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                <span>Guest Portal View</span>
            </a>
        </nav>
    </div>

    <!-- User & Quick Logout Footer -->
    <div class="p-4 border-t border-primary/10 bg-navy-dark">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-9 h-9 rounded-full bg-primary text-white flex items-center justify-center font-bold text-sm shrink-0">
                    {{ \Illuminate\Support\Str::of(auth()->user()->name)->explode(' ')->map(fn ($part) => strtoupper($part[0] ?? ''))->take(2)->join('') }}
                </div>
                <div class="min-w-0">
                    <span class="text-sm font-semibold text-white block leading-tight truncate">{{ auth()->user()->name }}</span>
                    <span class="text-[11px] text-outline-variant capitalize">{{ auth()->user()->getRoleNames()->first() ?? 'No role' }}</span>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-outline-variant hover:text-white p-1 rounded-lg hover:bg-primary/20" title="Sign Out">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                </button>
            </form>
        </div>
    </div>
</aside>
