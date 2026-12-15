<!DOCTYPE html>
<html class="scroll-smooth" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>{{ $suite->name }} | Noble Chalets</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Libre+Caslon+Text:wght@400;700&family=Geist:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-display { font-family: 'Libre Caslon Text', serif; }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .glass-card {
            background: rgba(255, 248, 245, 0.9);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(74, 55, 40, 0.1);
        }
    </style>
    <script id="tailwind-config">
        tailwind.config = {
          darkMode: "class",
          theme: {
            extend: {
              "colors": {
                      "primary": "#4a3728",
                      "primary-container": "#4a3728",
                      "on-primary": "#ffffff",
                      "on-primary-container": "#ffffff",
                      "secondary": "#705d4e",
                      "secondary-container": "#e8d7ca",
                      "on-secondary-container": "#4a3728",
                      "surface": "#fff8f5",
                      "surface-dim": "#e8d7ca",
                      "surface-bright": "#fff8f5",
                      "surface-container": "#f5e6da",
                      "surface-container-low": "#fff1e8",
                      "surface-container-lowest": "#ffffff",
                      "surface-container-high": "#f0ded0",
                      "surface-container-highest": "#e8d7ca",
                      "on-surface": "#241a12",
                      "on-surface-variant": "#4a3728",
                      "background": "#fff8f5",
                      "on-background": "#241a12",
                      "outline": "#857366",
                      "outline-variant": "#d3c2b5",
                      "border-low": "#e8d7ca",
                      "navy-dark": "#241a12",
                      "success": "#4b6b4e",
                      "warning": "#a67c00",
                      "danger": "#a63a3a",
                      "error": "#a63a3a"
              },
              "borderRadius": {
                      "DEFAULT": "0.25rem",
                      "lg": "0.5rem",
                      "xl": "0.75rem",
                      "full": "9999px"
              },
              "spacing": {
                      "unit": "4px",
                      "margin-mobile": "16px",
                      "stack-md": "16px",
                      "stack-lg": "32px",
                      "stack-sm": "8px",
                      "gutter": "24px",
                      "container-max": "1440px",
                      "margin-desktop": "40px"
              }
            },
          },
        }
    </script>
</head>
<body class="bg-background text-on-surface selection:bg-secondary-container selection:text-on-secondary-container" x-data="{
        bookingModalOpen: {{ ((isset($errors) && $errors->any()) || request()->filled('check_in') || request()->filled('check_out')) ? 'true' : 'false' }},
        checkIn: '{{ old('check_in', request('check_in')) }}',
        checkOut: '{{ old('check_out', request('check_out')) }}',
        selectedAlternative: null
    }">

<!-- TopNavBar -->
<nav class="fixed top-0 w-full z-50 bg-surface/90 backdrop-blur-md border-b border-outline-variant/30 shadow-sm" x-data="{ mobileMenuOpen: false }">
    <div class="flex justify-between items-center px-margin-desktop py-3 max-w-container-max mx-auto">
        <div class="flex items-center gap-3">
            <a href="/" class="hover:opacity-80 transition-opacity">
                <img alt="Noble Chalets Logo" class="h-16 w-auto object-contain" src="{{ asset('chalets.png') }}"/>
            </a>
        </div>
        <div class="hidden md:flex gap-8 items-center">
            <a class="font-label-md text-label-md uppercase tracking-widest text-on-surface/70 hover:text-primary transition-colors" href="/#suites">Back to Suites</a>
        </div>
        <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden p-2 text-primary hover:bg-surface-container rounded transition-all">
            <span class="material-symbols-outlined text-2xl" x-text="mobileMenuOpen ? 'close' : 'menu'"></span>
        </button>
        <button @click="bookingModalOpen = true" class="hidden md:block bg-primary text-on-primary px-8 py-2.5 rounded font-label-md text-label-md uppercase tracking-widest hover:brightness-110 active:scale-95 transition-all shadow-md">
            Reserve Now
        </button>
    </div>
    <!-- Mobile Menu -->
    <div x-show="mobileMenuOpen" @click.outside="mobileMenuOpen = false" x-transition class="md:hidden bg-surface border-b border-outline-variant/30 shadow-lg">
        <div class="flex flex-col gap-4 px-margin-desktop py-6">
            <a @click="mobileMenuOpen = false" class="font-label-md text-label-md uppercase tracking-widest text-primary font-bold py-2" href="/#suites">Back to Suites</a>
            <button @click="mobileMenuOpen = false; bookingModalOpen = true" class="w-full bg-primary text-on-primary px-8 py-2.5 rounded font-label-md text-label-md uppercase tracking-widest hover:brightness-110 active:scale-95 transition-all shadow-md">
                Reserve Now
            </button>
        </div>
    </div>
</nav>

<main class="pt-32 pb-20">
    <!-- Suite Hero Section -->
    <section class="relative min-h-[60vh] flex items-center justify-center overflow-hidden px-margin-desktop">
        <div class="absolute inset-0 z-0">
            <div class="absolute inset-0 bg-black/30 z-10"></div>
            <img class="w-full h-full object-cover" src="{{ $suite->image_url }}" alt="{{ $suite->name }}"/>
        </div>
        <div class="relative z-20 max-w-container-max mx-auto text-center text-white w-full">
            <h1 class="font-display text-5xl md:text-7xl mb-4 drop-shadow-xl font-bold">{{ $suite->name }}</h1>
            <p class="font-body-lg text-xl md:text-2xl opacity-95 max-w-2xl mx-auto drop-shadow-lg">{{ $suite->description }}</p>
        </div>
    </section>

    <!-- Suite Details Section -->
    <section class="py-20 bg-surface px-margin-desktop">
        <div class="max-w-container-max mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                <!-- Main Content -->
                <div class="lg:col-span-2">
                    <!-- Key Features -->
                    <div class="mb-16">
                        <h2 class="font-display text-headline-lg text-primary mb-8">Suite Features</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="flex gap-4">
                                <span class="material-symbols-outlined text-primary text-3xl flex-shrink-0">hotel</span>
                                <div>
                                    <h3 class="font-label-md text-primary uppercase tracking-wider mb-2">Bedrooms</h3>
                                    <p class="font-body-md text-secondary">{{ $suite->bedrooms ?? 'Luxury bedding' }} bedroom(s) with premium furnishings</p>
                                </div>
                            </div>
                            <div class="flex gap-4">
                                <span class="material-symbols-outlined text-primary text-3xl flex-shrink-0">group</span>
                                <div>
                                    <h3 class="font-label-md text-primary uppercase tracking-wider mb-2">Capacity</h3>
                                    <p class="font-body-md text-secondary">Up to {{ $suite->max_guests ?? 4 }} guests maximum occupancy</p>
                                </div>
                            </div>
                            <div class="flex gap-4">
                                <span class="material-symbols-outlined text-primary text-3xl flex-shrink-0">wifi</span>
                                <div>
                                    <h3 class="font-label-md text-primary uppercase tracking-wider mb-2">Connectivity</h3>
                                    <p class="font-body-md text-secondary">Fiber-optic internet and smart home technology</p>
                                </div>
                            </div>
                            <div class="flex gap-4">
                                <span class="material-symbols-outlined text-primary text-3xl flex-shrink-0">kitchen</span>
                                <div>
                                    <h3 class="font-label-md text-primary uppercase tracking-wider mb-2">Kitchen</h3>
                                    <p class="font-body-md text-secondary">Gourmet kitchenette with premium appliances</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Amenities -->
                    @if(is_array($suite->features))
                    <div class="mb-16">
                        <h2 class="font-display text-headline-lg text-primary mb-8">Amenities</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($suite->features as $feature)
                            <div class="flex items-center gap-3 p-4 bg-surface-container rounded-lg">
                                <span class="material-symbols-outlined text-primary">{{ $feature['icon'] ?? 'check_circle' }}</span>
                                <span class="font-body-md text-on-surface">{{ $feature['text'] ?? $feature }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Description -->
                    <div>
                        <h2 class="font-display text-headline-lg text-primary mb-4">About This Suite</h2>
                        <p class="font-body-md text-secondary leading-relaxed mb-4">
                            {{ $suite->description }}
                        </p>
                        <p class="font-body-md text-secondary leading-relaxed">
                            Experience luxury living at Noble Chalets. Our signature suites are designed for the discerning traveler who appreciates refined elegance, premium comfort, and impeccable service. Each suite is meticulously crafted to provide the perfect balance of sophistication and warmth.
                        </p>
                    </div>
                </div>

                <!-- Sidebar - Booking Widget -->
                <div class="lg:col-span-1">
                    <div class="sticky top-32 space-y-6">
                        <!-- Price Card -->
                        <div class="bg-primary text-white rounded-xl p-8 shadow-lg">
                            <div class="mb-6">
                                <p class="font-body-sm opacity-90 mb-2">Starting from</p>
                                <p class="font-display text-4xl font-bold">{{ \App\Models\Suite::money($suite->price_per_night, $suite->currency) }}</p>
                                <p class="font-body-sm opacity-80">per night</p>
                            </div>
                            <button @click="bookingModalOpen = true" class="w-full bg-white text-primary py-3.5 px-6 rounded-lg font-label-md font-bold uppercase tracking-widest hover:bg-surface-container-low transition-all shadow-lg active:scale-95">
                                Reserve This Suite
                            </button>
                        </div>

                        <!-- Quick Info -->
                        <div class="bg-surface-container rounded-xl p-6 space-y-4">
                            <h3 class="font-label-md text-primary uppercase tracking-wider">Quick Info</h3>
                            <div class="space-y-3">
                                <div class="flex justify-between items-center">
                                    <span class="font-body-sm text-secondary">Bedrooms</span>
                                    <span class="font-label-md font-bold text-primary">{{ $suite->bedrooms ?? 2 }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="font-body-sm text-secondary">Max Guests</span>
                                    <span class="font-label-md font-bold text-primary">{{ $suite->max_guests ?? 4 }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="font-body-sm text-secondary">Booking Status</span>
                                    <span class="font-label-md font-bold text-success">Available</span>
                                </div>
                            </div>
                        </div>

                        <!-- Contact -->
                        <div class="bg-surface-container rounded-xl p-6">
                            <h3 class="font-label-md text-primary uppercase tracking-wider mb-4">Have Questions?</h3>
                            <p class="font-body-sm text-secondary mb-4">Contact our concierge team for more information or special requests.</p>
                            <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 text-primary font-label-md font-bold uppercase tracking-wider hover:gap-3 transition-all">
                                Contact Us
                                <span class="material-symbols-outlined text-sm">arrow_forward</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Section for This Suite -->
    <section class="py-20 bg-surface-container-low px-margin-desktop">
        <div class="max-w-container-max mx-auto">
            <h2 class="font-display text-headline-lg md:text-5xl text-primary mb-12 text-center">Gallery</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($suite->galleryImages() as $image)
                <div class="rounded-xl overflow-hidden shadow-lg hover:shadow-2xl transition-all group cursor-pointer">
                    <div class="relative h-64 overflow-hidden">
                        <img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" src="{{ $image['url'] }}" alt="{{ $image['alt'] }}"/>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 px-margin-desktop bg-surface">
        <div class="max-w-5xl mx-auto rounded-lg bg-primary p-12 md:p-20 text-center text-white shadow-2xl">
            <h2 class="font-display text-headline-lg md:text-5xl mb-6 font-bold">Ready to Experience Luxury?</h2>
            <p class="font-body-lg text-xl opacity-90 mb-10">Book your stay at {{ $suite->name }} today and discover the art of refined living.</p>
            <button @click="bookingModalOpen = true" class="bg-white text-primary px-12 py-4 rounded-lg font-display text-lg font-bold hover:bg-surface-container-low transition-all shadow-xl active:scale-95 uppercase tracking-widest">
                Reserve Now
            </button>
        </div>
    </section>
</main>

<!-- Footer -->
<footer class="w-full py-12 bg-navy-dark text-surface-bright border-t border-white/5">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-12 px-margin-desktop max-w-container-max mx-auto text-center md:text-left">
        <div class="flex flex-col gap-4 items-center md:items-start">
            <a href="/" class="hover:opacity-80 transition-opacity">
                <img alt="Noble Chalets" class="h-16 w-auto brightness-200 hover:brightness-100 transition-all" src="{{ asset('chalets.png') }}"/>
            </a>
            <p class="font-body-sm text-outline-variant max-w-xs">Luxury serviced apartments for the discerning traveler.</p>
        </div>
        <div class="flex flex-col gap-4 items-center">
            <a href="/" class="font-body-sm text-outline-variant hover:text-white transition-colors">Back to Home</a>
            <a href="/#suites" class="font-body-sm text-outline-variant hover:text-white transition-colors">All Suites</a>
            <a href="{{ route('contact') }}" class="font-body-sm text-outline-variant hover:text-white transition-colors">Contact</a>
        </div>
        <div class="flex flex-col gap-4 items-center md:items-end">
            <p class="font-body-sm text-outline-variant">© 2024 Noble Chalets.</p>
            <p class="font-body-sm text-outline-variant/50">All rights reserved.</p>
        </div>
    </div>
</footer>

<!-- Booking Modal -->
<div x-show="bookingModalOpen" @click.self="bookingModalOpen = false" x-transition class="fixed inset-0 z-[999] flex items-center justify-center p-4 transition-opacity duration-300" :class="bookingModalOpen ? 'opacity-100 pointer-events-auto' : 'opacity-0 pointer-events-none'">
    <div class="absolute inset-0 bg-black/50 backdrop-blur-sm"></div>
    <div x-show="bookingModalOpen" x-transition class="relative bg-white rounded-lg shadow-2xl max-w-2xl w-full p-8 md:p-12 transform transition-all duration-300" :class="bookingModalOpen ? 'scale-100' : 'scale-95'">
        <button @click="bookingModalOpen = false" class="absolute top-4 right-4 text-on-surface/60 hover:text-on-surface transition-colors">
            <span class="material-symbols-outlined text-2xl">close</span>
        </button>
        <h2 class="font-display text-headline-lg md:text-4xl text-primary mb-2">Reserve {{ $suite->name }}</h2>
        <p class="text-secondary mb-8">Complete your booking details. Our concierge will confirm availability shortly.</p>
        <form method="POST" action="{{ route('booking.store', $suite) }}" class="space-y-6">
            @csrf
            @if (isset($errors) && $errors->any())
                <div class="mb-4 p-4 rounded-lg bg-red-50 border border-red-200 text-red-800 text-sm">
                    <p class="font-semibold mb-2">{{ $errors->first() }}</p>
                    @if(session('booking_alternatives'))
                        <p class="mb-2">Select an available stay to fill the dates below:</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach(session('booking_alternatives') as $index => $alternative)
                                <button type="button"
                                    @click="checkIn = '{{ $alternative['check_in'] }}'; checkOut = '{{ $alternative['check_out'] }}'; selectedAlternative = {{ $index }}"
                                    :class="selectedAlternative === {{ $index }} ? 'bg-primary text-white border-primary' : 'bg-white border-red-200 hover:border-primary hover:text-primary'"
                                    class="px-3 py-2 rounded border transition-colors font-semibold text-left">
                                    {{ \Carbon\Carbon::parse($alternative['check_in'])->format('d M Y') }} &rarr; {{ \Carbon\Carbon::parse($alternative['check_out'])->format('d M Y') }}
                                    <span :class="selectedAlternative === {{ $index }} ? 'text-white/80' : 'text-secondary'" class="font-normal">({{ $alternative['nights'] }} {{ \Illuminate\Support\Str::plural('night', $alternative['nights']) }})</span>
                                </button>
                            @endforeach
                        </div>
                        <p class="mt-2 text-xs text-red-700/80" x-show="selectedAlternative !== null">Dates selected. You can now complete the form again.</p>
                    @endif
                </div>
            @endif
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block font-label-sm text-label-sm text-primary uppercase tracking-wider mb-2">Full Name</label>
                    <input type="text" name="guest_name" value="{{ old('guest_name') }}" required class="w-full px-4 py-3 bg-surface-container-low border border-outline-variant rounded focus:ring-1 focus:ring-primary focus:border-primary transition-all outline-none" placeholder="Your name"/>
                </div>
                <div>
                    <label class="block font-label-sm text-label-sm text-primary uppercase tracking-wider mb-2">Email</label>
                    <input type="email" name="guest_email" value="{{ old('guest_email') }}" required class="w-full px-4 py-3 bg-surface-container-low border border-outline-variant rounded focus:ring-1 focus:ring-primary focus:border-primary transition-all outline-none" placeholder="your@email.com"/>
                </div>
                <div>
                    <label class="block font-label-sm text-label-sm text-primary uppercase tracking-wider mb-2">Phone (Optional)</label>
                    <input type="text" name="guest_phone" value="{{ old('guest_phone') }}" class="w-full px-4 py-3 bg-surface-container-low border border-outline-variant rounded focus:ring-1 focus:ring-primary focus:border-primary transition-all outline-none" placeholder="+234 800 000 0000"/>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block font-label-sm text-label-sm text-primary uppercase tracking-wider mb-2">Check-in</label>
                    <input type="date" name="check_in" x-model="checkIn" value="{{ old('check_in', request('check_in')) }}" min="{{ date('Y-m-d') }}" required class="w-full px-4 py-3 bg-surface-container-low border border-outline-variant rounded focus:ring-1 focus:ring-primary focus:border-primary transition-all outline-none"/>
                </div>
                <div>
                    <label class="block font-label-sm text-label-sm text-primary uppercase tracking-wider mb-2">Check-out</label>
                    <input type="date" name="check_out" x-model="checkOut" value="{{ old('check_out', request('check_out')) }}" min="{{ date('Y-m-d', strtotime('+1 day')) }}" required class="w-full px-4 py-3 bg-surface-container-low border border-outline-variant rounded focus:ring-1 focus:ring-primary focus:border-primary transition-all outline-none"/>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block font-label-sm text-label-sm text-primary uppercase tracking-wider mb-2">Number of Guests</label>
                    <select name="guests" required class="w-full px-4 py-3 bg-surface-container-low border border-outline-variant rounded focus:ring-1 focus:ring-primary focus:border-primary appearance-none transition-all outline-none">
                        @for ($i = 1; $i <= ($suite->max_guests ?? 4); $i++)
                            <option value="{{ $i }}" @selected((int) old('guests', request('guests', 1)) === $i)>{{ $i }} {{ \Illuminate\Support\Str::plural('Guest', $i) }}</option>
                        @endfor
                    </select>
                </div>
                <div>
                    <label class="block font-label-sm text-label-sm text-primary uppercase tracking-wider mb-2">Special Requests</label>
                    <input type="text" name="special_requests" value="{{ old('special_requests') }}" class="w-full px-4 py-3 bg-surface-container-low border border-outline-variant rounded focus:ring-1 focus:ring-primary focus:border-primary transition-all outline-none" placeholder="Any special requests..."/>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row gap-4 pt-4">
                <button @click="bookingModalOpen = false" type="button" class="flex-1 px-6 py-3 border border-outline-variant text-primary rounded font-label-md font-bold uppercase tracking-widest hover:bg-surface-container-low transition-all">
                    Cancel
                </button>
                <button type="submit" class="flex-1 px-6 py-3 bg-primary text-white rounded font-label-md font-bold uppercase tracking-widest hover:brightness-110 transition-all shadow-lg active:scale-95">
                    Complete Booking
                </button>
            </div>
        </form>
    </div>
</div>

<x-whatsapp-float />

</body>
</html>
