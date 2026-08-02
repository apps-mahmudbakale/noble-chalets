<x-layout title="Room & Suite Management" subtitle="Real-time inventory and status control for Noble Chalets">
    <div class="space-y-6">
        <!-- Room Status Summary Pills -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div class="p-4 bg-white rounded-xl border border-[#E2E8F0] subtle-shadow">
                <span class="text-xs font-semibold text-slate-500 uppercase block font-['Geist'] mb-1">Total Inventory</span>
                <span class="font-['Geist'] text-2xl font-bold text-[#0b1c30]">18 Chalets</span>
            </div>
            <div class="p-4 bg-white rounded-xl border border-[#E2E8F0] subtle-shadow">
                <span class="text-xs font-semibold text-[#10B981] uppercase block font-['Geist'] mb-1">Occupied (17)</span>
                <span class="font-['Geist'] text-2xl font-bold text-[#10B981]">94.4%</span>
            </div>
            <div class="p-4 bg-white rounded-xl border border-[#E2E8F0] subtle-shadow">
                <span class="text-xs font-semibold text-[#F59E0B] uppercase block font-['Geist'] mb-1">Cleaning Due (4)</span>
                <span class="font-['Geist'] text-2xl font-bold text-[#F59E0B]">4 Units</span>
            </div>
            <div class="p-4 bg-white rounded-xl border border-[#E2E8F0] subtle-shadow">
                <span class="text-xs font-semibold text-[#EF4444] uppercase block font-['Geist'] mb-1">Out of Order (1)</span>
                <span class="font-['Geist'] text-2xl font-bold text-[#EF4444]">1 Unit</span>
            </div>
        </div>

        <!-- Room Inventory Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Room Card 1 -->
            <div class="bg-white rounded-xl border border-[#E2E8F0] overflow-hidden subtle-shadow hover:border-[#2563eb] transition-all">
                <div class="relative h-48">
                    <img src="https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=600&q=80" class="w-full h-full object-cover">
                    <span class="absolute top-3 right-3">
                        <x-badge type="success">Occupied</x-badge>
                    </span>
                </div>
                <div class="p-5">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="font-['Geist'] text-base font-bold text-[#0b1c30]">Grand Matterhorn Suite (101)</h3>
                        <span class="text-xs font-bold text-[#004ac6] font-['Geist']">CHF 4,200/n</span>
                    </div>
                    <p class="text-xs text-slate-500 mb-4">6 Bedrooms • Private Spa • Butler Service Included</p>
                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="text-slate-600 font-medium">Guest: Lord Sterling</span>
                        <button class="px-2.5 py-1 bg-[#eff4ff] text-[#004ac6] font-semibold rounded hover:bg-[#dbe1ff]">Details</button>
                    </div>
                </div>
            </div>

            <!-- Room Card 2 -->
            <div class="bg-white rounded-xl border border-[#E2E8F0] overflow-hidden subtle-shadow hover:border-[#2563eb] transition-all">
                <div class="relative h-48">
                    <img src="https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=600&q=80" class="w-full h-full object-cover">
                    <span class="absolute top-3 right-3">
                        <x-badge type="warning">Cleaning Due</x-badge>
                    </span>
                </div>
                <div class="p-5">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="font-['Geist'] text-base font-bold text-[#0b1c30]">Verbier Alpine Lodge (102)</h3>
                        <span class="text-xs font-bold text-[#004ac6] font-['Geist']">CHF 3,500/n</span>
                    </div>
                    <p class="text-xs text-slate-500 mb-4">4 Bedrooms • Ski-in Ski-out • Cinema Room</p>
                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="text-slate-600 font-medium">Checkout at 11:00</span>
                        <button class="px-2.5 py-1 bg-[#eff4ff] text-[#004ac6] font-semibold rounded hover:bg-[#dbe1ff]">Details</button>
                    </div>
                </div>
            </div>

            <!-- Room Card 3 -->
            <div class="bg-white rounded-xl border border-[#E2E8F0] overflow-hidden subtle-shadow hover:border-[#2563eb] transition-all">
                <div class="relative h-48">
                    <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=600&q=80" class="w-full h-full object-cover">
                    <span class="absolute top-3 right-3">
                        <x-badge type="danger">Maintenance</x-badge>
                    </span>
                </div>
                <div class="p-5">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="font-['Geist'] text-base font-bold text-[#0b1c30]">St. Moritz Penthouse (201)</h3>
                        <span class="text-xs font-bold text-[#004ac6] font-['Geist']">CHF 5,800/n</span>
                    </div>
                    <p class="text-xs text-slate-500 mb-4">5 Bedrooms • Heated Infinity Pool • Helipad Access</p>
                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="text-red-500 font-medium">HVAC Maintenance</span>
                        <button class="px-2.5 py-1 bg-[#eff4ff] text-[#004ac6] font-semibold rounded hover:bg-[#dbe1ff]">Details</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>
