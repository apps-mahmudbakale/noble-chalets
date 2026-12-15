<x-guest title="Noble Chalets | Experience the Art of Refined Living">
<!-- TopNavBar -->
<nav class="fixed top-0 w-full z-50 bg-surface/90 backdrop-blur-md border-b border-outline-variant/30 shadow-sm">
<div class="flex justify-between items-center px-margin-desktop py-4 max-w-container-max mx-auto">
<div class="flex items-center gap-3">
<a href="/" class="flex items-center gap-3">
<img alt="Noble Chalets Logo" class="h-12 w-auto object-contain" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBH7NDOTme1Epp5pBvQE36PmuRiZsaJC-kAOTOuS0ZRfggA-1Scrl1fH3WUEvMVhU8aRsVhV5iftp3QRCi4TDqsSYII13PAl8K0UaYe8et9RyxsNLzobrFkloLYGuvkLS5_rk8YcByxKj26eSguzzvXchy37UtqQE_RqbmHZWBPVcdWCeMen4r3aA_mvw5UXPX2Qyo5hDeCJTYgzYJ1kLreCkVCTUgorPRh1OnKvx3Zlh7IttOt4Ju8UigOvCdcFjzfeaSRHAYwHVLN"/>
</a>
</div>
<div class="hidden md:flex gap-8 items-center">
<a class="font-label-md text-label-md uppercase tracking-widest text-primary font-bold hover:text-primary transition-colors border-b-2 border-primary pb-1" href="#suites">Suites</a>
<a class="font-label-md text-label-md uppercase tracking-widest text-on-surface/70 hover:text-primary transition-colors" href="#amenities">Amenities</a>
<a class="font-label-md text-label-md uppercase tracking-widest text-on-surface/70 hover:text-primary transition-colors" href="#gallery">Gallery</a>
<a class="font-label-md text-label-md uppercase tracking-widest text-on-surface/70 hover:text-primary transition-colors" href="#reviews">Reviews</a>
<a class="font-label-md text-label-md uppercase tracking-widest text-on-surface/70 hover:text-primary transition-colors" href="{{ route('contact') }}">Contact</a>
</div>
<div class="flex items-center gap-3">
<a href="#suites" class="bg-primary text-on-primary px-8 py-2.5 rounded font-label-md text-label-md uppercase tracking-widest hover:brightness-110 active:scale-95 transition-all shadow-md inline-block">
    Book Now
</a>
</div>
</div>
</nav>

<main class="pt-0">
<!-- Hero Section -->
<section class="relative min-h-[90vh] flex items-center justify-center overflow-hidden">
<div class="absolute inset-0 z-0">
<div class="absolute inset-0 bg-black/30 z-10"></div>
<img class="w-full h-full object-cover" data-alt="A luxurious high-end apartment interior with elegant warm wood accents, designer lighting, and plush neutral furnishings. The space exudes sophistication and warmth, perfectly representing the Noble Chalets brand." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAhOMbHjovR8-T6ZjP7SVaTlsKyrBJcNJkSWsrStw--7Z8B3pzql2xljTqMPcbsbbGaEcfJIznomVVs1JDEvHJEsJJ1yVXNXlAZ7Bep6iXEINEr0Blu6V-ayuIKOP2cUtxPNUJrjWZT1xFilpQXJEHD5wTh24YGI-q7Vzycu9SGEqTAVbw3VBT5LDNVAUWylAj63s0S7ow6h62nTT1XOcifRPbUaqpKodFMkxW0RHSUTMnFbNizEN64h2gxJBwu4-005mADNW9ICqio"/>
</div>
<div class="relative z-20 max-w-container-max mx-auto px-margin-desktop text-center text-white">
<h1 class="font-display text-display-lg md:text-7xl mb-stack-md animate-fade-in max-w-4xl mx-auto drop-shadow-xl leading-tight">
                Experience the Art of Refined Living
            </h1>
<p class="font-body-lg text-body-lg md:text-2xl opacity-95 max-w-2xl mx-auto mb-stack-lg drop-shadow-lg font-light tracking-wide">
                Luxury serviced apartments designed for the discerning traveler, where comfort meets heritage.
            </p>

<!-- Booking Widget -->
<form action="{{ url('/') }}#suites" method="GET" class="glass-card rounded-lg p-6 md:p-10 max-w-5xl mx-auto shadow-2xl translate-y-12 animate-slide-up flex flex-col md:flex-row gap-6 items-end text-on-surface border border-outline-variant/50">
<div class="w-full text-left">
<label class="block font-label-sm text-label-sm text-primary uppercase tracking-wider mb-2">Check-in</label>
<div class="relative">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-primary" data-icon="calendar_today">calendar_today</span>
<input name="check_in" value="{{ request('check_in') }}" min="{{ date('Y-m-d') }}" class="w-full pl-10 pr-4 py-3 bg-white border border-outline-variant rounded focus:ring-1 focus:ring-primary focus:border-primary transition-all text-sm" type="date" required/>
</div>
</div>
<div class="w-full text-left">
<label class="block font-label-sm text-label-sm text-primary uppercase tracking-wider mb-2">Check-out</label>
<div class="relative">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-primary" data-icon="event">event</span>
<input name="check_out" value="{{ request('check_out') }}" min="{{ date('Y-m-d', strtotime('+1 day')) }}" class="w-full pl-10 pr-4 py-3 bg-white border border-outline-variant rounded focus:ring-1 focus:ring-primary focus:border-primary transition-all text-sm" type="date" required/>
</div>
</div>
<div class="w-full text-left">
<label class="block font-label-sm text-label-sm text-primary uppercase tracking-wider mb-2">Guests</label>
<div class="relative">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-primary" data-icon="group">group</span>
<select name="guests" class="w-full pl-10 pr-4 py-3 bg-white border border-outline-variant rounded focus:ring-1 focus:ring-primary focus:border-primary appearance-none transition-all text-sm">
<option value="1" @selected(request('guests', 1) == 1)>1 Guest</option>
<option value="2" @selected(request('guests') == 2)>2 Guests</option>
<option value="3" @selected(request('guests') == 3)>3 Guests</option>
<option value="4" @selected(request('guests') == 4)>4+ Guests</option>
</select>
</div>
</div>
<button type="submit" class="w-full bg-primary text-white py-3.5 px-10 rounded font-headline-md text-body-md font-bold hover:brightness-110 transition-all shadow-lg active:scale-95 whitespace-nowrap uppercase tracking-widest text-center">
    Search Availability
</button>
</form>
</div>
</section>

<!-- Suite Showcase (Dynamic from Database) -->
<section class="py-32 bg-surface px-margin-desktop" id="suites">
<div class="max-w-container-max mx-auto mt-12">
<div class="flex flex-col md:flex-row justify-between items-center md:items-end mb-16 gap-4">
<div class="text-center md:text-left">
<h2 class="font-display text-headline-lg md:text-5xl text-primary mb-4">Our Signature Suites</h2>
<div class="h-0.5 w-32 bg-primary mx-auto md:mx-0"></div>
@if(request()->filled('check_in') || request()->filled('check_out') || request()->filled('guests'))
<p class="mt-4 text-secondary font-body-sm">
    Showing suites
    @if(request()->filled('guests')) for {{ request('guests') }} {{ \Illuminate\Support\Str::plural('guest', (int) request('guests')) }} @endif
    @if(request()->filled('check_in')) from {{ \Carbon\Carbon::parse(request('check_in'))->format('d M Y') }} @endif
    @if(request()->filled('check_out')) to {{ \Carbon\Carbon::parse(request('check_out'))->format('d M Y') }} @endif
    <a href="{{ url('/') }}#suites" class="text-primary underline ml-2">Clear</a>
</p>
@endif
</div>
<a class="text-primary font-label-md flex items-center gap-2 hover:gap-3 transition-all uppercase tracking-widest font-bold" href="#suites">
    Browse All {{ count($suites ?? []) }} Residences <span class="material-symbols-outlined" data-icon="arrow_forward">arrow_forward</span>
</a>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-10">
@forelse($suites ?? [] as $suite)
<div class="group bg-surface-container-lowest rounded-lg overflow-hidden border border-outline-variant/30 hover:shadow-2xl transition-all duration-500 flex flex-col justify-between">
<div>
    <div class="relative h-72 overflow-hidden">
        <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-1000" alt="{{ $suite->name }}" src="{{ $suite->image_url }}"/>
        <div class="absolute top-4 right-4 bg-primary text-white px-4 py-1.5 rounded text-label-sm font-bold shadow-md tracking-wider">
            {{ $suite->tagline ?? (\App\Models\Suite::money($suite->price_per_night, $suite->currency) . '/NT') }}
        </div>
        @if($suite->bedrooms)
        <div class="absolute bottom-4 left-4 bg-navy-dark/80 backdrop-blur-md text-white px-3 py-1 rounded text-xs font-medium">
            {{ $suite->bedrooms }} Bedrooms • Up to {{ $suite->max_guests }} Guests
        </div>
        @endif
    </div>
    <div class="p-8">
        <h3 class="font-display text-headline-md mb-3 text-primary">{{ $suite->name }}</h3>
        <p class="font-body-sm text-secondary text-sm mb-6 line-clamp-2">{{ $suite->description }}</p>
        
        <div class="flex flex-col gap-3 mb-8">
            @if(is_array($suite->features))
                @foreach($suite->features as $feature)
                <div class="flex items-center gap-3 text-secondary font-body-sm">
                    <span class="material-symbols-outlined text-primary text-lg" data-icon="{{ $feature['icon'] ?? 'star' }}">{{ $feature['icon'] ?? 'star' }}</span>
                    <span>{{ $feature['text'] ?? $feature }}</span>
                </div>
                @endforeach
            @else
                <div class="flex items-center gap-3 text-secondary font-body-sm">
                    <span class="material-symbols-outlined text-primary" data-icon="wifi">wifi</span>
                    Fiber-Optic connectivity
                </div>
                <div class="flex items-center gap-3 text-secondary font-body-sm">
                    <span class="material-symbols-outlined text-primary" data-icon="countertops">countertops</span>
                    Gourmet Kitchenette
                </div>
            @endif
        </div>
    </div>
</div>
<div class="p-8 pt-0">
    <a href="{{ route('suite.show', array_filter(['suite' => $suite->id, 'check_in' => request('check_in'), 'check_out' => request('check_out'), 'guests' => request('guests')])) }}" class="w-full block text-center py-3.5 rounded border border-primary text-primary font-label-md font-bold uppercase tracking-widest hover:bg-primary hover:text-white transition-all">
        Details &amp; Reserve
    </a>
</div>
</div>
@empty
<p class="text-center text-secondary col-span-3 py-12">
    @if(request()->filled('check_in') || request()->filled('check_out') || request()->filled('guests'))
        No suites match your search. <a href="{{ url('/') }}#suites" class="text-primary underline">Clear search</a>
    @else
        No suites available at this moment.
    @endif
</p>
@endforelse
</div>
</div>
</section>

<!-- Amenities Section -->
<section class="py-32 bg-primary text-white px-margin-desktop relative overflow-hidden" id="amenities">
<div class="absolute top-0 right-0 w-1/3 h-full opacity-5 pointer-events-none">
<span class="material-symbols-outlined text-[500px]" data-icon="hotel_class">hotel_class</span>
</div>
<div class="max-w-container-max mx-auto relative z-10">
<div class="text-center mb-20">
<h2 class="font-display text-headline-lg md:text-5xl mb-6">Noble Standards of Service</h2>
<p class="font-body-md text-surface-container-low max-w-2xl mx-auto text-lg opacity-80">Refining the art of hospitality through attention to detail and personalized care.</p>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-10">
<div class="flex flex-col items-center text-center p-10 rounded-lg bg-white/5 hover:bg-white/10 transition-all border border-white/10 group backdrop-blur-sm">
<div class="w-20 h-20 rounded-full bg-secondary-container/20 flex items-center justify-center mb-8 group-hover:scale-110 transition-transform border border-white/20">
<span class="material-symbols-outlined text-4xl text-surface-container-low" data-icon="support_agent">support_agent</span>
</div>
<h4 class="font-display text-2xl mb-4">Elite Concierge</h4>
<p class="font-body-sm text-surface-container-low/80 leading-relaxed">Dedicated personnel available to curate your perfect stay experience.</p>
</div>
<div class="flex flex-col items-center text-center p-10 rounded-lg bg-white/5 hover:bg-white/10 transition-all border border-white/10 group backdrop-blur-sm">
<div class="w-20 h-20 rounded-full bg-secondary-container/20 flex items-center justify-center mb-8 group-hover:scale-110 transition-transform border border-white/20">
<span class="material-symbols-outlined text-4xl text-surface-container-low" data-icon="security">security</span>
</div>
<h4 class="font-display text-2xl mb-4">Private Valet</h4>
<p class="font-body-sm text-surface-container-low/80 leading-relaxed">Highly secure underground facilities with optional valet assistance.</p>
</div>
<div class="flex flex-col items-center text-center p-10 rounded-lg bg-white/5 hover:bg-white/10 transition-all border border-white/10 group backdrop-blur-sm">
<div class="w-20 h-20 rounded-full bg-secondary-container/20 flex items-center justify-center mb-8 group-hover:scale-110 transition-transform border border-white/20">
<span class="material-symbols-outlined text-4xl text-surface-container-low" data-icon="cleaning_services">cleaning_services</span>
</div>
<h4 class="font-display text-2xl mb-4">Artisan Cleaning</h4>
<p class="font-body-sm text-surface-container-low/80 leading-relaxed">Meticulous housekeeping services using premium, eco-conscious products.</p>
</div>
<div class="flex flex-col items-center text-center p-10 rounded-lg bg-white/5 hover:bg-white/10 transition-all border border-white/10 group backdrop-blur-sm">
<div class="w-20 h-20 rounded-full bg-secondary-container/20 flex items-center justify-center mb-8 group-hover:scale-110 transition-transform border border-white/20">
<span class="material-symbols-outlined text-4xl text-surface-container-low" data-icon="smartphone">smartphone</span>
</div>
<h4 class="font-display text-2xl mb-4">Smart Heritage</h4>
<p class="font-body-sm text-surface-container-low/80 leading-relaxed">Modern technology seamlessly integrated into timeless architectural design.</p>
</div>
</div>
</div>
</section>

<!-- Gallery Section (NEW) -->
<section class="py-32 bg-surface px-margin-desktop" id="gallery">
<div class="max-w-container-max mx-auto">
<div class="text-center mb-16">
<span class="font-label-md text-label-md uppercase tracking-[0.2em] text-secondary font-bold mb-3 block">Visual Heritage</span>
<h2 class="font-display text-headline-lg md:text-5xl text-primary mb-4">Atmosphere &amp; Gallery</h2>
<div class="h-0.5 w-32 bg-primary mx-auto mb-6"></div>
<p class="font-body-md text-secondary max-w-2xl mx-auto text-lg">Step inside the world of Noble Chalets — where pristine Alpine views meet uncompromised luxury.</p>

<!-- Gallery Filter Tabs -->
<div class="flex flex-wrap justify-center gap-3 mt-10" id="gallery-tabs">
    <button class="px-6 py-2.5 rounded-full text-xs font-label-md uppercase tracking-widest font-bold bg-primary text-white shadow-md hover:brightness-110 transition-all active-gallery-tab" onclick="filterGallery('all', this)">All Views</button>
    <button class="px-6 py-2.5 rounded-full text-xs font-label-md uppercase tracking-widest font-bold bg-surface-container-high text-primary hover:bg-primary hover:text-white transition-all" onclick="filterGallery('exterior', this)">Exteriors</button>
    <button class="px-6 py-2.5 rounded-full text-xs font-label-md uppercase tracking-widest font-bold bg-surface-container-high text-primary hover:bg-primary hover:text-white transition-all" onclick="filterGallery('interior', this)">Interiors &amp; Living</button>
    <button class="px-6 py-2.5 rounded-full text-xs font-label-md uppercase tracking-widest font-bold bg-surface-container-high text-primary hover:bg-primary hover:text-white transition-all" onclick="filterGallery('wellness', this)">Spa &amp; Wellness</button>
    <button class="px-6 py-2.5 rounded-full text-xs font-label-md uppercase tracking-widest font-bold bg-surface-container-high text-primary hover:bg-primary hover:text-white transition-all" onclick="filterGallery('dining', this)">Culinary</button>
</div>
</div>

<!-- Gallery Grid -->
@php
    $galleryImages = [
        ['file' => 'chalet-bedroom.jpeg', 'alt' => 'Chalet bedroom', 'categories' => 'interior', 'label' => 'Interior', 'title' => 'Restful Bedroom Retreat', 'span' => 'md:col-span-2'],
        ['file' => 'kitchenette.jpeg', 'alt' => 'Suite kitchenette', 'categories' => 'interior dining', 'label' => 'Interior &amp; Dining', 'title' => 'Private Kitchenette', 'span' => ''],
        ['file' => 'terrace-railings.jpeg', 'alt' => 'Chalet terrace', 'categories' => 'exterior', 'label' => 'Exterior', 'title' => 'Terrace &amp; Views', 'span' => ''],
        ['file' => 'spa-bathroom.jpeg', 'alt' => 'Spa bathroom', 'categories' => 'wellness', 'label' => 'Wellness', 'title' => 'Spa Bathroom', 'span' => ''],
        ['file' => 'patio-doors.jpeg', 'alt' => 'Patio doors', 'categories' => 'interior', 'label' => 'Interior', 'title' => 'Light-Filled Living', 'span' => ''],
        ['file' => 'patio-view.jpeg', 'alt' => 'Patio view', 'categories' => 'exterior', 'label' => 'Exterior', 'title' => 'Mountain Patio', 'span' => 'md:col-span-2'],
        ['file' => 'lounge-patio.jpeg', 'alt' => 'Lounge with patio access', 'categories' => 'interior', 'label' => 'Interior', 'title' => 'Lounge &amp; Patio', 'span' => ''],
        ['file' => 'wardrobe-detail.jpeg', 'alt' => 'Wardrobe detail', 'categories' => 'interior', 'label' => 'Interior', 'title' => 'Thoughtful Details', 'span' => ''],
    ];
@endphp
<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
    @foreach($galleryImages as $image)
    <div class="gallery-item {{ $image['categories'] }} relative h-80 rounded-lg overflow-hidden group border border-outline-variant/30 shadow-md {{ $image['span'] }}">
        <img src="{{ asset('images/gallery/'.$image['file']) }}" alt="{{ $image['alt'] }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
        <div class="absolute inset-0 bg-gradient-to-t from-navy-dark/90 via-navy-dark/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex flex-col justify-end p-6">
            <span class="text-xs uppercase font-label-md tracking-widest text-secondary-container font-bold">{!! $image['label'] !!}</span>
            <h4 class="font-display text-white text-xl font-bold">{!! $image['title'] !!}</h4>
        </div>
    </div>
    @endforeach
</div>
</div>
</section>

<!-- Testimonials -->
<section class="py-32 bg-surface-container-low px-margin-desktop overflow-hidden" id="reviews">
<div class="max-w-container-max mx-auto">
<div class="flex flex-col md:flex-row items-center gap-20">
<div class="w-full md:w-1/3">
<h2 class="font-display text-headline-lg md:text-5xl text-primary mb-8 leading-tight">Voices of Noble Living</h2>
<div class="flex gap-1 text-warning mb-6">
<span class="material-symbols-outlined" data-icon="star" style="font-variation-settings: 'FILL' 1">star</span>
<span class="material-symbols-outlined" data-icon="star" style="font-variation-settings: 'FILL' 1">star</span>
<span class="material-symbols-outlined" data-icon="star" style="font-variation-settings: 'FILL' 1">star</span>
<span class="material-symbols-outlined" data-icon="star" style="font-variation-settings: 'FILL' 1">star</span>
<span class="material-symbols-outlined" data-icon="star" style="font-variation-settings: 'FILL' 1">star</span>
</div>
<p class="font-body-md text-secondary text-lg">Rated 4.9/5 by over 2,000 corporate partners and discerning global travelers.</p>
</div>
<div class="w-full md:w-2/3 grid grid-cols-1 md:grid-cols-2 gap-8">
<div class="p-10 rounded-lg bg-white border border-outline-variant shadow-lg hover:shadow-xl transition-all">
<span class="material-symbols-outlined text-primary/40 text-5xl mb-6 block" data-icon="format_quote">format_quote</span>
<p class="font-body-md italic text-on-surface mb-10 text-lg leading-relaxed">"Noble Chalets provided an unparalleled sanctuary for my high-stakes project. The attention to detail in the workspace design made all the difference."</p>
<div class="flex items-center gap-4">
<div class="w-14 h-14 rounded-full bg-surface-container-highest overflow-hidden border-2 border-primary/10">
<img class="w-full h-full object-cover" data-alt="Noble Chalets Guest Sarah" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDmSHbKmehif5sVBp_mLfVfDp8jPsq0xeTy5GY1A9e0mUB0QdrkFsV5eteWUzZ6YYmhDV2qN82Wo6ECnLGMV4vHeuHN0NvPTTXnLglXlO3NEeeeXxqgp3eWSFizbnM3vZVMn0lMAIFZJDomQvc1dpnckWr6o4WdIu7OexYnMJSxYv-BXLyUzRQWcRT6FvUKKoz_TouPOwJN6kMAviroR5AJuw0Kd6t1-CZ0B1vkZ6ww9J-jR9-9wVdJ4hoqe4XVGQ8zvWc3QmyUiq4l"/>
</div>
<div>
<h5 class="font-display text-primary text-lg">Sarah Jenkins</h5>
<p class="text-xs text-secondary uppercase tracking-widest font-bold">Principal Tech Strategist</p>
</div>
</div>
</div>
<div class="p-10 rounded-lg bg-white border border-outline-variant shadow-lg hover:shadow-xl transition-all">
<span class="material-symbols-outlined text-primary/40 text-5xl mb-6 block" data-icon="format_quote">format_quote</span>
<p class="font-body-md italic text-on-surface mb-10 text-lg leading-relaxed">"The concierge team redefined what personal service means. Every request was met with poise and efficiency. A truly five-star residential experience."</p>
<div class="flex items-center gap-4">
<div class="w-14 h-14 rounded-full bg-surface-container-highest overflow-hidden border-2 border-primary/10">
<img class="w-full h-full object-cover" data-alt="Noble Chalets Guest Marcus" src="https://lh3.googleusercontent.com/aida-public/AB6AXuD4dZ76SNcwn8FfUSNYauESSVum_WpAFR6CK3_lCvfsSG5YvAPNo1dAzALvEZcZVMnlgrJwVZkHfhteJO4KlA1krUt4uU1vofM2OONVimFA4e8aXYXW-SClOUoZoyGOX-Qa5Ajo8iEi0JcLC6WOIyyoVzYPGJ5Wg6hdF7QiudD23AH4Fo8mc88lW5kRC4qy-g5a2oxTobObbEOOt8BwdK1O63gMA_fAT_AZQ43gHY6-ecsjDGvzrk-gHqDB5d3zuI_fut3_VvKXduK1"/>
</div>
<div>
<h5 class="font-display text-primary text-lg">Marcus Sterling</h5>
<p class="text-xs text-secondary uppercase tracking-widest font-bold">International Director</p>
</div>
</div>
</div>
</div>
</div>
</div>
</section>

<!-- Call to Action -->
<section class="py-32 px-margin-desktop bg-surface">
<div class="max-w-5xl mx-auto rounded-lg bg-primary p-12 md:p-24 text-center text-white relative overflow-hidden shadow-2xl">
<div class="absolute inset-0 opacity-5 pointer-events-none">
<div class="w-full h-full border-[80px] border-white rounded-full scale-150 translate-x-1/2 translate-y-1/2"></div>
</div>
<h2 class="font-display text-headline-lg md:text-6xl mb-8 relative z-10">Reserve Your Sanctuary</h2>
<p class="font-body-lg text-xl opacity-90 mb-12 max-w-2xl mx-auto relative z-10 leading-relaxed font-light">Join the community of discerning travelers who define excellence through their choice of residence at Noble Chalets.</p>
<div class="flex flex-col sm:flex-row gap-6 justify-center relative z-10">
<a href="#suites" class="bg-white text-primary px-12 py-4 rounded font-display text-lg font-bold hover:bg-surface-container-low transition-all shadow-xl active:scale-95 uppercase tracking-widest inline-block">
    Explore All Suites
</a>
<a href="{{ route('contact') }}" class="bg-transparent border-2 border-white/50 text-white px-12 py-4 rounded font-display text-lg font-bold hover:bg-white/10 transition-all active:scale-95 uppercase tracking-widest inline-block">
    Contact Liaison
</a>
</div>
</div>
</section>
</main>

<!-- Footer -->
<footer class="w-full py-20 bg-navy-dark text-surface-bright border-t border-white/5">
<div class="grid grid-cols-1 md:grid-cols-3 gap-16 px-margin-desktop max-w-container-max mx-auto">
<div class="flex flex-col gap-6">
<div class="flex items-center gap-3">
<img alt="Noble Chalets" class="h-14 w-auto brightness-200" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBH7NDOTme1Epp5pBvQE36PmuRiZsaJC-kAOTOuS0ZRfggA-1Scrl1fH3WUEvMVhU8aRsVhV5iftp3QRCi4TDqsSYII13PAl8K0UaYe8et9RyxsNLzobrFkloLYGuvkLS5_rk8YcByxKj26eSguzzvXchy37UtqQE_RqbmHZWBPVcdWCeMen4r3aA_mvw5UXPX2Qyo5hDeCJTYgzYJ1kLreCkVCTUgorPRh1OnKvx3Zlh7IttOt4Ju8UigOvCdcFjzfeaSRHAYwHVLN"/>
</div>
<p class="font-body-sm text-outline-variant max-w-xs leading-relaxed">Redefining luxury living for the modern professional. Premium spaces, unparalleled heritage, and personalized service.</p>
<div class="flex items-center gap-3 pt-2">
<a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="w-10 h-10 rounded-full border border-white/15 flex items-center justify-center text-outline-variant hover:text-white hover:border-white/40 transition-all">
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-4 h-4 fill-current" aria-hidden="true"><path d="M7 2C4.24 2 2 4.24 2 7v10c0 2.76 2.24 5 5 5h10c2.76 0 5-2.24 5-5V7c0-2.76-2.24-5-5-5H7zm0 2h10c1.66 0 3 1.34 3 3v10c0 1.66-1.34 3-3 3H7c-1.66 0-3-1.34-3-3V7c0-1.66 1.34-3 3-3zm11 1.5a1 1 0 100 2 1 1 0 000-2zM12 7a5 5 0 100 10 5 5 0 000-10zm0 2a3 3 0 110 6 3 3 0 010-6z"/></svg>
</a>
<a href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="w-10 h-10 rounded-full border border-white/15 flex items-center justify-center text-outline-variant hover:text-white hover:border-white/40 transition-all">
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-4 h-4 fill-current" aria-hidden="true"><path d="M22 12a10 10 0 10-11.56 9.88v-6.99H7.9V12h2.54V9.8c0-2.5 1.49-3.89 3.77-3.89 1.09 0 2.24.2 2.24.2v2.46H15.2c-1.24 0-1.63.77-1.63 1.56V12h2.78l-.44 2.89h-2.34v6.99A10 10 0 0022 12z"/></svg>
</a>
<a href="https://x.com/" target="_blank" rel="noopener noreferrer" aria-label="X" class="w-10 h-10 rounded-full border border-white/15 flex items-center justify-center text-outline-variant hover:text-white hover:border-white/40 transition-all">
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-4 h-4 fill-current" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
</a>
<a href="https://wa.me/{{ preg_replace('/\D+/', '', config('services.whatsapp.number', '2348000000000')) }}?text={{ urlencode('Hello Noble Chalets, I would like to make an enquiry.') }}" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp" class="w-10 h-10 rounded-full border border-white/15 flex items-center justify-center text-outline-variant hover:text-white hover:border-white/40 transition-all">
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="w-4 h-4 fill-current" aria-hidden="true"><path d="M16.02 5.32c-5.87 0-10.64 4.77-10.64 10.64 0 1.87.49 3.7 1.42 5.31l-1.51 5.52 5.65-1.48a10.58 10.58 0 0 0 5.08 1.29h.01c5.86 0 10.63-4.77 10.63-10.64 0-2.84-1.1-5.52-3.12-7.53a10.56 10.56 0 0 0-7.52-3.11Zm0 19.49h-.01a8.83 8.83 0 0 1-4.5-1.23l-.32-.19-3.35.88.89-3.27-.21-.34a8.82 8.82 0 0 1-1.35-4.7c0-4.88 3.97-8.85 8.86-8.85 2.36 0 4.58.92 6.25 2.6a8.78 8.78 0 0 1 2.59 6.26c0 4.88-3.97 8.84-8.85 8.84Zm4.86-6.62c-.27-.13-1.58-.78-1.83-.87-.25-.09-.43-.13-.61.13-.18.27-.7.87-.86 1.05-.16.18-.32.2-.59.07-.27-.13-1.13-.42-2.15-1.33-.79-.71-1.33-1.58-1.49-1.85-.16-.27-.02-.41.12-.55.12-.12.27-.32.4-.47.13-.16.18-.27.27-.45.09-.18.04-.34-.02-.47-.07-.13-.61-1.47-.84-2.01-.22-.53-.44-.46-.61-.47h-.52c-.18 0-.47.07-.72.34-.25.27-.95.93-.95 2.26 0 1.33.97 2.62 1.11 2.8.13.18 1.91 2.92 4.63 4.09.65.28 1.15.45 1.54.57.65.21 1.24.18 1.71.11.52-.08 1.58-.65 1.8-1.27.22-.62.22-1.16.16-1.27-.07-.11-.25-.18-.52-.31Z"/></svg>
</a>
</div>
<p class="font-body-sm text-outline-variant mt-2 opacity-50">© {{ date('Y') }} Noble Chalets SA. All rights reserved.</p>
</div>
<div class="grid grid-cols-2 gap-8">
<div class="flex flex-col gap-4">
<h5 class="font-label-md uppercase tracking-[0.2em] text-secondary-container mb-2">Explore</h5>
<a class="font-body-sm text-outline-variant hover:text-white transition-colors" href="#suites">Residences &amp; Suites</a>
<a class="font-body-sm text-outline-variant hover:text-white transition-colors" href="#gallery">Gallery</a>
<a class="font-body-sm text-outline-variant hover:text-white transition-colors" href="#reviews">Reviews</a>
<a class="font-body-sm text-outline-variant hover:text-white transition-colors" href="{{ route('contact') }}">Contact</a>
</div>
<div class="flex flex-col gap-4">
<h5 class="font-label-md uppercase tracking-[0.2em] text-secondary-container mb-2">Legal</h5>
<a class="font-body-sm text-outline-variant hover:text-white transition-colors" href="#">Privacy Policy</a>
<a class="font-body-sm text-outline-variant hover:text-white transition-colors" href="#">Terms of Service</a>
<a class="font-body-sm text-outline-variant hover:text-white transition-colors" href="#">Guest Policy</a>
<a class="font-body-sm text-outline-variant hover:text-white transition-colors" href="#">FAQ</a>
</div>
</div>
<div class="flex flex-col gap-6">
<h5 class="font-label-md uppercase tracking-[0.2em] text-secondary-container mb-2">Journal</h5>
<p class="font-body-sm text-outline-variant">Receive exclusive invitations and city guides curated by our concierge.</p>
<div class="flex gap-2">
<input class="bg-white/5 border border-white/10 rounded px-4 py-2.5 text-white text-sm focus:ring-1 focus:ring-secondary-container w-full outline-none" placeholder="Email address" type="email"/>
<button class="bg-secondary-container text-primary p-2.5 rounded hover:brightness-110 transition-all" aria-label="Subscribe">
<span class="material-symbols-outlined" data-icon="send">send</span>
</button>
</div>
</div>
</div>
</footer>

<script>
    // Intersection Observer for scroll animations
    const observerOptions = { threshold: 0.1 };
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('opacity-100', 'translate-y-0');
                entry.target.classList.remove('opacity-0', 'translate-y-10');
            }
        });
    }, observerOptions);

    document.querySelectorAll('section > div').forEach(section => {
        section.classList.add('transition-all', 'duration-1000', 'opacity-0', 'translate-y-10');
        observer.observe(section);
    });

    // Gallery Filter Functionality
    function filterGallery(category, btn) {
        // Update active tab buttons styling
        const buttons = document.querySelectorAll('#gallery-tabs button');
        buttons.forEach(b => {
            b.classList.remove('bg-primary', 'text-white', 'shadow-md');
            b.classList.add('bg-surface-container-high', 'text-primary');
        });
        btn.classList.remove('bg-surface-container-high', 'text-primary');
        btn.classList.add('bg-primary', 'text-white', 'shadow-md');

        // Filter items
        const items = document.querySelectorAll('.gallery-item');
        items.forEach(item => {
            if (category === 'all' || item.classList.contains(category)) {
                item.style.display = 'block';
                setTimeout(() => { item.style.opacity = '1'; item.style.transform = 'scale(1)'; }, 50);
            } else {
                item.style.opacity = '0';
                item.style.transform = 'scale(0.95)';
                setTimeout(() => { item.style.display = 'none'; }, 300);
            }
        });
    }
</script>
</x-guest>