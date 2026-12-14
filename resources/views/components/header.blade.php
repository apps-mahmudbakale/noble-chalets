<header class="h-20 bg-surface-container-lowest border-b border-outline-variant/30 px-4 sm:px-6 lg:px-8 flex items-center justify-between sticky top-0 z-20 shadow-xs">
    <div>
        <h1 class="font-['Geist'] text-xl sm:text-2xl font-bold text-on-surface tracking-tight">
            {{ $title }}
        </h1>
        @if(!empty($subtitle))
            <p class="text-xs sm:text-sm text-secondary font-medium">
                {{ $subtitle }}
            </p>
        @endif
    </div>

    <div class="flex items-center gap-3 sm:gap-4">
        <!-- Search bar -->
        <div class="relative hidden md:block w-64 lg:w-80">
            <svg class="w-4 h-4 text-secondary absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="text" placeholder="Search reservation, room or guest..." class="w-full pl-9 pr-4 py-2 bg-surface-container border border-outline-variant/30 rounded-lg text-xs focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
        </div>

        <!-- System Quick Status -->
        <div class="hidden xl:flex items-center gap-2 px-3 py-1.5 bg-primary/10 text-primary border border-primary/30 rounded-lg text-xs font-semibold">
            <span class="w-2 h-2 rounded-full bg-success"></span>
            <span>PMS Sync: Online</span>
        </div>

        <!-- Quick Action Trigger Button -->
        <a href="{{ route('reservations.create') }}" class="px-3.5 py-2 bg-primary hover:brightness-110 text-white rounded-lg font-['Geist'] text-xs font-semibold shadow-sm transition-all flex items-center gap-1.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span class="hidden sm:inline">New Booking</span>
        </a>

        <!-- Notification Bell -->
        <button class="relative p-2 text-secondary hover:text-on-surface hover:bg-surface-container rounded-lg border border-transparent hover:border-outline-variant/30 transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
            <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-danger"></span>
        </button>
    </div>
</header>
