<x-layout title="Noble Chalets | Ultra-Luxury Alpine Retreats" :fullWidth="true">
    <div class="min-h-screen bg-[#0A2540] text-white selection:bg-[#2563eb] selection:text-white">
        <!-- Navigation Bar -->
        <header class="max-w-[1440px] mx-auto px-6 py-6 flex items-center justify-between relative z-20">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-[#004ac6] to-[#39b8fd] flex items-center justify-center font-['Geist'] font-extrabold text-xl text-white shadow-lg shadow-[#004ac6]/50">
                    NC
                </div>
                <div>
                    <span class="font-['Geist'] text-xl font-bold tracking-tight text-white block">NOBLE CHALETS</span>
                    <span class="text-[10px] tracking-widest text-[#89ceff] uppercase font-semibold block">Swiss Alps Exclusive</span>
                </div>
            </div>

            <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-300">
                <a href="#chalets" class="hover:text-white transition-colors">Our Chalets</a>
                <a href="#amenities" class="hover:text-white transition-colors">Amenities & Spa</a>
                <a href="#experience" class="hover:text-white transition-colors">Concierge</a>
                <a href="#booking" class="hover:text-white transition-colors">Check Availability</a>
            </nav>

            <div class="flex items-center gap-4">
                <a href="/login" class="text-xs font-semibold text-slate-300 hover:text-white px-3 py-2 rounded-lg hover:bg-white/5 transition-all">
                    Staff Portal
                </a>
                <a href="/dashboard" class="px-4 py-2.5 bg-[#004ac6] hover:bg-[#2563eb] text-white rounded-xl text-xs font-bold font-['Geist'] shadow-lg shadow-[#004ac6]/40 transition-all flex items-center gap-2">
                    <span>PMS Dashboard</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>
        </header>

        <!-- Hero Section -->
        <section class="relative pt-12 pb-24 lg:pt-20 lg:pb-36 max-w-[1440px] mx-auto px-6 overflow-hidden">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-7 z-10 space-y-6">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#113154] border border-[#1e426d] text-xs font-semibold text-[#39b8fd]">
                        <span class="w-2 h-2 rounded-full bg-[#10B981] animate-ping"></span>
                        Winter Season Booking Open • 2026/2027
                    </span>

                    <h1 class="font-['Geist'] text-4xl sm:text-6xl font-bold tracking-tight text-white leading-tight">
                        Sanctuary of Luxury in the <span class="bg-gradient-to-r from-[#39b8fd] to-[#84b3ff] bg-clip-text text-transparent">Swiss Alps</span>
                    </h1>

                    <p class="text-base sm:text-lg text-slate-300 max-w-2xl font-light leading-relaxed">
                        Experience bespoke luxury chalets featuring panoramic Matterhorn views, private Michelin-trained chefs, ski-in/ski-out access, and world-class spa facilities managed by StaySuite Enterprise PMS.
                    </p>

                    <!-- Availability Search Box -->
                    <div class="p-4 sm:p-5 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 shadow-2xl max-w-xl">
                        <form action="/dashboard" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-300 uppercase mb-1">Check In</label>
                                <input type="date" value="2026-08-01" class="w-full bg-[#081e35] border border-slate-700 text-white rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-[#39b8fd]">
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-300 uppercase mb-1">Check Out</label>
                                <input type="date" value="2026-08-08" class="w-full bg-[#081e35] border border-slate-700 text-white rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-[#39b8fd]">
                            </div>
                            <div class="sm:col-span-1 flex items-end">
                                <button type="submit" class="w-full py-2.5 bg-[#2563eb] hover:bg-[#004ac6] text-white font-['Geist'] font-bold text-xs rounded-lg transition-all shadow-md">
                                    Search Chalets
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Trust Stats -->
                    <div class="grid grid-cols-3 gap-6 pt-6 border-t border-slate-800/80 max-w-lg">
                        <div>
                            <span class="font-['Geist'] text-2xl font-bold text-white block">18</span>
                            <span class="text-xs text-slate-400">Exclusive Chalets</span>
                        </div>
                        <div>
                            <span class="font-['Geist'] text-2xl font-bold text-white block">99.4%</span>
                            <span class="text-xs text-slate-400">Guest Rating</span>
                        </div>
                        <div>
                            <span class="font-['Geist'] text-2xl font-bold text-white block">24/7</span>
                            <span class="text-xs text-slate-400">Butler Service</span>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-5 relative">
                    <div class="relative mx-auto rounded-3xl overflow-hidden shadow-2xl border border-white/10 group">
                        <img src="https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=1200&q=80" alt="Noble Chalets Alpine Retreat" class="w-full h-[480px] object-cover group-hover:scale-105 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#0A2540] via-transparent to-transparent"></div>
                        <div class="absolute bottom-6 left-6 right-6 p-4 rounded-2xl bg-[#081e35]/80 backdrop-blur-md border border-white/10">
                            <span class="text-xs font-bold text-[#39b8fd] block">Featured Chalet</span>
                            <h3 class="font-['Geist'] font-bold text-lg text-white">Chalet Zermatt Peak Premium</h3>
                            <p class="text-xs text-slate-300">5 Bedrooms • Heated Infinity Pool • Private Chef</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Chalet Showcase Section -->
        <section id="chalets" class="py-20 bg-[#081e35] border-t border-slate-800">
            <div class="max-w-[1440px] mx-auto px-6">
                <div class="flex flex-col md:flex-row md:items-end justify-between mb-12">
                    <div>
                        <span class="text-xs font-bold text-[#39b8fd] uppercase tracking-wider block mb-2">Curated Accommodation</span>
                        <h2 class="font-['Geist'] text-3xl sm:text-4xl font-bold text-white">Our Signature Residences</h2>
                    </div>
                    <a href="/rooms" class="mt-4 md:mt-0 inline-flex items-center gap-2 text-sm font-semibold text-[#89ceff] hover:text-white">
                        <span>View PMS Room Grid</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- Card 1 -->
                    <div class="bg-[#0e2a4a] rounded-2xl overflow-hidden border border-slate-700/60 hover:border-[#2563eb] transition-all group">
                        <div class="h-60 overflow-hidden relative">
                            <img src="https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=800&q=80" alt="Chalet Matterhorn" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <span class="absolute top-4 right-4 px-3 py-1 bg-[#10B981] text-white font-['Geist'] font-bold text-xs rounded-full">Available</span>
                        </div>
                        <div class="p-6">
                            <h3 class="font-['Geist'] text-xl font-bold text-white mb-2">Grand Matterhorn Suite</h3>
                            <p class="text-xs text-slate-300 mb-4">Ultra-exclusive 6-bedroom residence with sauna, wine cellar, and outdoor hot tub.</p>
                            <div class="flex items-center justify-between pt-4 border-t border-slate-800">
                                <span class="font-['Geist'] text-lg font-bold text-[#39b8fd]">CHF 4,200 <span class="text-xs font-normal text-slate-400">/ night</span></span>
                                <a href="/reservations" class="px-3.5 py-1.5 bg-[#2563eb] hover:bg-[#004ac6] text-white rounded-lg text-xs font-bold font-['Geist']">Book Now</a>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="bg-[#0e2a4a] rounded-2xl overflow-hidden border border-slate-700/60 hover:border-[#2563eb] transition-all group">
                        <div class="h-60 overflow-hidden relative">
                            <img src="https://images.unsplash.com/photo-1613977257363-707ba9348227?auto=format&fit=crop&w=800&q=80" alt="Chalet Verbier" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <span class="absolute top-4 right-4 px-3 py-1 bg-[#F59E0B] text-slate-900 font-['Geist'] font-bold text-xs rounded-full">Limited</span>
                        </div>
                        <div class="p-6">
                            <h3 class="font-['Geist'] text-xl font-bold text-white mb-2">Verbier Alpine Sanctuary</h3>
                            <p class="text-xs text-slate-300 mb-4">Ski-in ski-out 4-bedroom chalet with floor-to-ceiling fireplace and private Cinema room.</p>
                            <div class="flex items-center justify-between pt-4 border-t border-slate-800">
                                <span class="font-['Geist'] text-lg font-bold text-[#39b8fd]">CHF 3,500 <span class="text-xs font-normal text-slate-400">/ night</span></span>
                                <a href="/reservations" class="px-3.5 py-1.5 bg-[#2563eb] hover:bg-[#004ac6] text-white rounded-lg text-xs font-bold font-['Geist']">Book Now</a>
                            </div>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div class="bg-[#0e2a4a] rounded-2xl overflow-hidden border border-slate-700/60 hover:border-[#2563eb] transition-all group">
                        <div class="h-60 overflow-hidden relative">
                            <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=800&q=80" alt="Chalet St Moritz" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <span class="absolute top-4 right-4 px-3 py-1 bg-[#10B981] text-white font-['Geist'] font-bold text-xs rounded-full">Available</span>
                        </div>
                        <div class="p-6">
                            <h3 class="font-['Geist'] text-xl font-bold text-white mb-2">St. Moritz Royal Penthouse</h3>
                            <p class="text-xs text-slate-300 mb-4">Contemporary penthouse with 360-degree lake view, private spa, and helicopter pad transfers.</p>
                            <div class="flex items-center justify-between pt-4 border-t border-slate-800">
                                <span class="font-['Geist'] text-lg font-bold text-[#39b8fd]">CHF 5,800 <span class="text-xs font-normal text-slate-400">/ night</span></span>
                                <a href="/reservations" class="px-3.5 py-1.5 bg-[#2563eb] hover:bg-[#004ac6] text-white rounded-lg text-xs font-bold font-['Geist']">Book Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-[#051525] border-t border-slate-800 py-12">
            <div class="max-w-[1440px] mx-auto px-6 flex flex-col md:flex-row items-center justify-between text-xs text-slate-400 gap-4">
                <p>© 2026 Noble Chalets SA. Managed by StaySuite PMS Enterprise Dashboard.</p>
                <div class="flex items-center gap-6">
                    <a href="/dashboard" class="hover:text-white">Admin Dashboard</a>
                    <a href="/rooms" class="hover:text-white">Rooms</a>
                    <a href="/reports" class="hover:text-white">Analytics</a>
                    <a href="/login" class="hover:text-white">Staff Login</a>
                </div>
            </div>
        </footer>
    </div>
</x-layout>
