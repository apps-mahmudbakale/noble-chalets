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

            <a href="/dashboard" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all {{ request()->is('dashboard') ? 'bg-primary text-white font-semibold shadow-md shadow-primary/30' : 'text-outline-variant hover:bg-primary/10 hover:text-white' }}">
                <svg class="w-5 h-5 text-current" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                <span>Executive Dashboard</span>
            </a>

            <a href="/reservations" class="flex items-center justify-between px-3 py-2.5 rounded-lg text-sm font-medium transition-all {{ request()->is('reservations') ? 'bg-primary text-white font-semibold shadow-md shadow-primary/30' : 'text-outline-variant hover:bg-primary/10 hover:text-white' }}">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-current" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>Reservations</span>
                </div>
                <span class="px-2 py-0.5 text-[11px] font-bold rounded-full bg-secondary-container text-on-secondary-container">24</span>
            </a>

            <a href="/rooms" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all {{ request()->is('rooms') ? 'bg-primary text-white font-semibold shadow-md shadow-primary/30' : 'text-outline-variant hover:bg-primary/10 hover:text-white' }}">
                <svg class="w-5 h-5 text-current" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                <span>Rooms & Suites</span>
            </a>

            <a href="/housekeeping" class="flex items-center justify-between px-3 py-2.5 rounded-lg text-sm font-medium transition-all {{ request()->is('housekeeping') ? 'bg-primary text-white font-semibold shadow-md shadow-primary/30' : 'text-outline-variant hover:bg-primary/10 hover:text-white' }}">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-current" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>Housekeeping</span>
                </div>
                <span class="px-2 py-0.5 text-[11px] font-bold rounded-full bg-warning text-navy-dark">8 Due</span>
            </a>

            <a href="/maintenance" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all {{ request()->is('maintenance') ? 'bg-primary text-white font-semibold shadow-md shadow-primary/30' : 'text-outline-variant hover:bg-primary/10 hover:text-white' }}">
                <svg class="w-5 h-5 text-current" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/></svg>
                <span>Maintenance</span>
            </a>

            <p class="px-3 text-[10px] font-bold text-outline-variant uppercase tracking-wider pt-4 mb-2">Finance & CRM</p>

            <a href="/accounting" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all {{ request()->is('accounting') ? 'bg-primary text-white font-semibold shadow-md shadow-primary/30' : 'text-outline-variant hover:bg-primary/10 hover:text-white' }}">
                <svg class="w-5 h-5 text-current" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>Accounting & Finance</span>
            </a>

            <a href="/reports" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all {{ request()->is('reports') ? 'bg-primary text-white font-semibold shadow-md shadow-primary/30' : 'text-outline-variant hover:bg-primary/10 hover:text-white' }}">
                <svg class="w-5 h-5 text-current" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                <span>Reports & Analytics</span>
            </a>

            <a href="/guests" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all {{ request()->is('guests') ? 'bg-primary text-white font-semibold shadow-md shadow-primary/30' : 'text-outline-variant hover:bg-primary/10 hover:text-white' }}">
                <svg class="w-5 h-5 text-current" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                <span>Guest Directory</span>
            </a>

            <a href="/staff" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all {{ request()->is('staff') ? 'bg-primary text-white font-semibold shadow-md shadow-primary/30' : 'text-outline-variant hover:bg-primary/10 hover:text-white' }}">
                <svg class="w-5 h-5 text-current" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                <span>Staff Roster</span>
            </a>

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
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-primary text-white flex items-center justify-center font-bold text-sm">
                    MB
                </div>
                <div>
                    <span class="text-sm font-semibold text-white block leading-tight">Mahmud B.</span>
                    <span class="text-[11px] text-outline-variant">General Manager</span>
                </div>
            </div>
            <a href="/login" class="text-outline-variant hover:text-white p-1 rounded-lg hover:bg-primary/20" title="Sign Out">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
            </a>
        </div>
    </div>
</aside>
