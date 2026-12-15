<x-guest :title="'Booking Confirmed | Noble Chalets'">
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: #fff !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .print-shell { box-shadow: none !important; border: 1px solid #d3c2b5 !important; margin: 0 !important; }
            .print-hero { padding: 0 0 16px 0 !important; }
            .print-main { padding-top: 0 !important; padding-bottom: 0 !important; }
            a[href]:after { content: ""; }
        }
        @page { margin: 16mm; }
    </style>

    <nav class="no-print fixed top-0 w-full z-50 bg-surface/90 backdrop-blur-md border-b border-outline-variant/30 shadow-sm">
        <div class="flex justify-between items-center px-margin-desktop py-4 max-w-container-max mx-auto">
            <a href="/" class="flex items-center gap-3">
                <img alt="Noble Chalets Logo" class="h-12 w-auto object-contain" src="{{ asset('chalets.png') }}"/>
            </a>
            <div class="flex items-center gap-3">
                <a href="/" class="font-label-md text-label-md uppercase tracking-widest text-on-surface/70 hover:text-primary transition-colors">Home</a>
            </div>
        </div>
    </nav>

    <main class="print-main pt-28 pb-16 px-margin-desktop">
        <div class="max-w-4xl mx-auto">
            <!-- Success hero -->
            <div class="print-hero text-center mb-10">
                <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-success/10 border border-success/20 mb-6">
                    <span class="material-symbols-outlined text-5xl text-success" style="font-variation-settings: 'FILL' 1, 'wght' 400, 'GRAD' 0, 'opsz' 24;">check_circle</span>
                </div>
                <p class="font-label-md text-label-md uppercase tracking-[0.25em] text-secondary font-bold mb-3">Reservation Request Received</p>
                <h1 class="font-display text-display-lg md:text-5xl text-primary mb-4">Thank you, {{ $booking->guest_name }}</h1>
                <p class="font-body-lg text-secondary max-w-2xl mx-auto">
                    Your booking request has been received. Our concierge team will contact you at
                    <span class="text-primary font-semibold">{{ $booking->guest_email }}</span>
                    @if($booking->guest_phone) or <span class="text-primary font-semibold">{{ $booking->guest_phone }}</span>@endif
                    to confirm your stay.
                </p>
            </div>

            <!-- Confirmation card -->
            <div class="print-shell bg-surface-container-lowest rounded-xl border border-outline-variant/40 shadow-2xl overflow-hidden">
                <!-- Card header -->
                <div class="bg-primary text-white px-8 md:px-10 py-8 flex flex-col md:flex-row md:items-end md:justify-between gap-6">
                    <div>
                        <p class="font-label-sm text-label-sm uppercase tracking-[0.2em] text-white/70 mb-2">Booking Reference</p>
                        <p class="font-display text-3xl md:text-4xl font-bold tracking-wide">{{ $booking->reference }}</p>
                    </div>
                    <div class="md:text-right">
                        <p class="font-label-sm text-label-sm uppercase tracking-[0.2em] text-white/70 mb-2">Status</p>
                        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm font-bold uppercase tracking-wider {{ $booking->statusBadgeClass() }}">
                            <span class="w-2 h-2 rounded-full bg-current"></span>
                            {{ $booking->statusLabel() }}
                        </span>
                    </div>
                </div>

                <div class="p-8 md:p-10">
                    <!-- Suite summary -->
                    <div class="flex flex-col md:flex-row gap-6 pb-8 mb-8 border-b border-outline-variant/40">
                        <div class="w-full md:w-44 h-32 rounded-lg overflow-hidden bg-surface-container-high flex-shrink-0">
                            <img src="{{ $booking->suite->image_url }}" alt="{{ $booking->suite->name }}" class="w-full h-full object-cover"/>
                        </div>
                        <div class="flex-1">
                            <p class="font-label-sm text-label-sm uppercase tracking-widest text-secondary mb-1">Suite</p>
                            <h2 class="font-display text-headline-lg text-primary mb-2">{{ $booking->suite->name }}</h2>
                            <p class="font-body-sm text-secondary">{{ $booking->suite->tagline ?? 'Luxury serviced apartment' }}</p>
                            <div class="mt-4 flex flex-wrap gap-4 text-sm text-secondary">
                                <span class="inline-flex items-center gap-2"><span class="material-symbols-outlined text-primary text-base">hotel</span>{{ $booking->suite->bedrooms ?? '—' }} {{ \Illuminate\Support\Str::plural('Bedroom', $booking->suite->bedrooms ?? 0) }}</span>
                                <span class="inline-flex items-center gap-2"><span class="material-symbols-outlined text-primary text-base">group</span>Up to {{ $booking->suite->max_guests }} guests</span>
                            </div>
                        </div>
                    </div>

                    <!-- Details grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-10 gap-y-6 mb-8">
                        <div>
                            <p class="font-label-sm text-label-sm uppercase tracking-widest text-secondary mb-1">Guest Name</p>
                            <p class="font-body-md text-on-surface font-semibold">{{ $booking->guest_name }}</p>
                        </div>
                        <div>
                            <p class="font-label-sm text-label-sm uppercase tracking-widest text-secondary mb-1">Email</p>
                            <p class="font-body-md text-on-surface font-semibold break-all">{{ $booking->guest_email }}</p>
                        </div>
                        <div>
                            <p class="font-label-sm text-label-sm uppercase tracking-widest text-secondary mb-1">Phone</p>
                            <p class="font-body-md text-on-surface font-semibold">{{ $booking->guest_phone ?: '—' }}</p>
                        </div>
                        <div>
                            <p class="font-label-sm text-label-sm uppercase tracking-widest text-secondary mb-1">Guests</p>
                            <p class="font-body-md text-on-surface font-semibold">{{ $booking->guests }} {{ \Illuminate\Support\Str::plural('Guest', $booking->guests) }}</p>
                        </div>
                        <div>
                            <p class="font-label-sm text-label-sm uppercase tracking-widest text-secondary mb-1">Check-in</p>
                            <p class="font-body-md text-on-surface font-semibold">{{ $booking->check_in->format('l, d M Y') }}</p>
                            <p class="text-sm text-secondary">From 2:00 PM</p>
                        </div>
                        <div>
                            <p class="font-label-sm text-label-sm uppercase tracking-widest text-secondary mb-1">Check-out</p>
                            <p class="font-body-md text-on-surface font-semibold">{{ $booking->check_out->format('l, d M Y') }}</p>
                            <p class="text-sm text-secondary">Until 12:00 PM</p>
                        </div>
                    </div>

                    @if($booking->special_requests)
                    <div class="mb-8 p-5 bg-surface-container-low rounded-lg border border-outline-variant/30">
                        <p class="font-label-sm text-label-sm uppercase tracking-widest text-secondary mb-2">Special Requests</p>
                        <p class="font-body-md text-on-surface">{{ $booking->special_requests }}</p>
                    </div>
                    @endif

                    <!-- Total -->
                    <div class="border-t border-outline-variant/40 pt-6">
                        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
                            <div class="text-secondary font-body-sm">
                                <p><span class="font-semibold text-on-surface">{{ $booking->nights }}</span> {{ \Illuminate\Support\Str::plural('night', $booking->nights) }}
                                    × {{ \App\Models\Suite::money($booking->suite->price_per_night, $booking->currency) }}</p>
                                <p class="mt-1">Estimated total (subject to confirmation)</p>
                            </div>
                            <div class="sm:text-right">
                                <p class="font-label-sm text-label-sm uppercase tracking-widest text-secondary mb-1">Estimated Total</p>
                                <p class="font-display text-3xl font-bold text-primary">{{ $booking->formattedTotal() }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Details -->
                    <div class="mt-8 rounded-xl border border-primary/15 bg-surface-container-low p-6 md:p-7">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center flex-shrink-0">
                                <span class="material-symbols-outlined text-primary">account_balance</span>
                            </div>
                            <div class="flex-1">
                                <p class="font-label-sm text-label-sm uppercase tracking-[0.2em] text-secondary font-bold mb-2">Payment Details</p>
                                <h3 class="font-display text-xl text-primary mb-4">Make payment to this account</h3>

                                <div class="bg-white rounded-lg border border-outline-variant/40 p-5 mb-5">
                                    <dl class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                        <div>
                                            <dt class="font-label-sm text-label-sm uppercase tracking-widest text-secondary mb-1">Account Number</dt>
                                            <dd class="font-body-md text-on-surface font-bold text-lg tracking-wide">0029915468</dd>
                                        </div>
                                        <div>
                                            <dt class="font-label-sm text-label-sm uppercase tracking-widest text-secondary mb-1">Account Name</dt>
                                            <dd class="font-body-md text-on-surface font-semibold">Noble Chalet Services</dd>
                                        </div>
                                        <div>
                                            <dt class="font-label-sm text-label-sm uppercase tracking-widest text-secondary mb-1">Bank</dt>
                                            <dd class="font-body-md text-on-surface font-semibold">Jaiz Bank</dd>
                                        </div>
                                    </dl>
                                </div>

                                <p class="font-body-sm text-secondary mb-4">
                                    After payment, please send your evidence of payment to our WhatsApp or call us so we can confirm your reservation quickly.
                                </p>

                                <div class="flex flex-col sm:flex-row flex-wrap gap-3">
                                    <a
                                        href="https://wa.me/2348130692233?text={{ urlencode('Hello Noble Chalets, I have made payment for booking reference ' . $booking->reference . '. Here is my evidence of payment.') }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center justify-center gap-2 bg-[#25D366] text-white px-5 py-3 rounded font-label-md font-bold uppercase tracking-widest hover:brightness-110 transition-all shadow-sm active:scale-95"
                                    >
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="w-5 h-5 fill-current" aria-hidden="true">
                                            <path d="M16.02 5.32c-5.87 0-10.64 4.77-10.64 10.64 0 1.87.49 3.7 1.42 5.31l-1.51 5.52 5.65-1.48a10.58 10.58 0 0 0 5.08 1.29h.01c5.86 0 10.63-4.77 10.63-10.64 0-2.84-1.1-5.52-3.12-7.53a10.56 10.56 0 0 0-7.52-3.11Zm0 19.49h-.01a8.83 8.83 0 0 1-4.5-1.23l-.32-.19-3.35.88.89-3.27-.21-.34a8.82 8.82 0 0 1-1.35-4.7c0-4.88 3.97-8.85 8.86-8.85 2.36 0 4.58.92 6.25 2.6a8.78 8.78 0 0 1 2.59 6.26c0 4.88-3.97 8.84-8.85 8.84Zm4.86-6.62c-.27-.13-1.58-.78-1.83-.87-.25-.09-.43-.13-.61.13-.18.27-.7.87-.86 1.05-.16.18-.32.2-.59.07-.27-.13-1.13-.42-2.15-1.33-.79-.71-1.33-1.58-1.49-1.85-.16-.27-.02-.41.12-.55.12-.12.27-.32.4-.47.13-.16.18-.27.27-.45.09-.18.04-.34-.02-.47-.07-.13-.61-1.47-.84-2.01-.22-.53-.44-.46-.61-.47h-.52c-.18 0-.47.07-.72.34-.25.27-.95.93-.95 2.26 0 1.33.97 2.62 1.11 2.8.13.18 1.91 2.92 4.63 4.09.65.28 1.15.45 1.54.57.65.21 1.24.18 1.71.11.52-.08 1.58-.65 1.8-1.27.22-.62.22-1.16.16-1.27-.07-.11-.25-.18-.52-.31Z"/>
                                        </svg>
                                        Send Payment Evidence
                                    </a>
                                    <a href="tel:+234803464007" class="inline-flex items-center justify-center gap-2 border border-primary text-primary px-5 py-3 rounded font-label-md font-bold uppercase tracking-widest hover:bg-primary hover:text-white transition-all">
                                        <span class="material-symbols-outlined text-lg">call</span>
                                        Call Us
                                    </a>
                                </div>

                                <div class="mt-4 flex flex-col sm:flex-row gap-2 sm:gap-6 text-sm text-secondary">
                                    <a href="tel:+234803464007" class="inline-flex items-center gap-2 hover:text-primary transition-colors">
                                        <span class="material-symbols-outlined text-base text-primary">phone</span>
                                        +234 803 464 007
                                    </a>
                                    <a href="tel:+2348130692233" class="inline-flex items-center gap-2 hover:text-primary transition-colors">
                                        <span class="material-symbols-outlined text-base text-primary">phone</span>
                                        +234 813 069 2233
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card footer -->
                <div class="px-8 md:px-10 py-5 bg-surface-container-low border-t border-outline-variant/30 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-sm text-secondary">
                    <p>Issued on {{ $booking->created_at->format('d M Y, g:i A') }}</p>
                    <p class="font-semibold text-primary">Noble Chalets</p>
                </div>
            </div>

            <!-- Actions -->
            <div class="no-print mt-8 flex flex-col sm:flex-row gap-4 justify-center">
                <button onclick="window.print()" class="inline-flex items-center justify-center gap-2 bg-primary text-white px-8 py-3.5 rounded font-label-md font-bold uppercase tracking-widest hover:brightness-110 transition-all shadow-lg active:scale-95">
                    <span class="material-symbols-outlined text-xl">print</span>
                    Print / Save as PDF
                </button>
                <a href="{{ route('suite.show', $booking->suite) }}" class="inline-flex items-center justify-center gap-2 border border-primary text-primary px-8 py-3.5 rounded font-label-md font-bold uppercase tracking-widest hover:bg-primary hover:text-white transition-all">
                    View Suite
                </a>
                <a href="/" class="inline-flex items-center justify-center gap-2 border border-outline-variant text-secondary px-8 py-3.5 rounded font-label-md font-bold uppercase tracking-widest hover:bg-surface-container-low transition-all">
                    Back to Home
                </a>
            </div>

            <p class="no-print text-center text-sm text-secondary mt-8 max-w-2xl mx-auto">
                Need to make changes? Reply to the confirmation email from our concierge or contact us and quote your reference <span class="font-semibold text-primary">{{ $booking->reference }}</span>.
            </p>
        </div>
    </main>
</x-guest>
