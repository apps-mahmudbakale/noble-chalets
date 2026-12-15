<x-guest title="Contact Us | Noble Chalets">
<!-- TopNavBar -->
<nav class="fixed top-0 w-full z-50 bg-surface/90 backdrop-blur-md border-b border-outline-variant/30 shadow-sm">
    <div class="flex justify-between items-center px-margin-desktop py-4 max-w-container-max mx-auto">
        <div class="flex items-center gap-3">
            <a href="/" class="flex items-center gap-3">
                <img alt="Noble Chalets Logo" class="h-12 w-auto object-contain" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBH7NDOTme1Epp5pBvQE36PmuRiZsaJC-kAOTOuS0ZRfggA-1Scrl1fH3WUEvMVhU8aRsVhV5iftp3QRCi4TDqsSYII13PAl8K0UaYe8et9RyxsNLzobrFkloLYGuvkLS5_rk8YcByxKj26eSguzzvXchy37UtqQE_RqbmHZWBPVcdWCeMen4r3aA_mvw5UXPX2Qyo5hDeCJTYgzYJ1kLreCkVCTUgorPRh1OnKvx3Zlh7IttOt4Ju8UigOvCdcFjzfeaSRHAYwHVLN"/>
            </a>
        </div>
        <div class="hidden md:flex gap-8 items-center">
            <a class="font-label-md text-label-md uppercase tracking-widest text-on-surface/70 hover:text-primary transition-colors" href="/#suites">Suites</a>
            <a class="font-label-md text-label-md uppercase tracking-widest text-on-surface/70 hover:text-primary transition-colors" href="/#amenities">Amenities</a>
            <a class="font-label-md text-label-md uppercase tracking-widest text-on-surface/70 hover:text-primary transition-colors" href="/#gallery">Gallery</a>
            <a class="font-label-md text-label-md uppercase tracking-widest text-on-surface/70 hover:text-primary transition-colors" href="/#reviews">Reviews</a>
            <a class="font-label-md text-label-md uppercase tracking-widest text-primary font-bold hover:text-primary transition-colors border-b-2 border-primary pb-1" href="{{ route('contact') }}">Contact</a>
        </div>
        <div class="flex items-center gap-3">
            <a href="/#suites" class="bg-primary text-on-primary px-8 py-2.5 rounded font-label-md text-label-md uppercase tracking-widest hover:brightness-110 active:scale-95 transition-all shadow-md inline-block">
                Book Now
            </a>
        </div>
    </div>
</nav>

<main class="pt-0">
    <!-- Hero -->
    <section class="relative min-h-[52vh] flex items-center justify-center overflow-hidden">
        <div class="absolute inset-0 z-0">
            <div class="absolute inset-0 bg-black/45 z-10"></div>
            <img class="w-full h-full object-cover" alt="Noble Chalets interior" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAhOMbHjovR8-T6ZjP7SVaTlsKyrBJcNJkSWsrStw--7Z8B3pzql2xljTqMPcbsbbGaEcfJIznomVVs1JDEvHJEsJJ1yVXNXlAZ7Bep6iXEINEr0Blu6V-ayuIKOP2cUtxPNUJrjWZT1xFilpQXJEHD5wTh24YGI-q7Vzycu9SGEqTAVbw3VBT5LDNVAUWylAj63s0S7ow6h62nTT1XOcifRPbUaqpKodFMkxW0RHSUTMnFbNizEN64h2gxJBwu4-005mADNW9ICqio"/>
        </div>
        <div class="relative z-20 max-w-container-max mx-auto px-margin-desktop text-center text-white pt-24">
            <p class="font-label-md text-label-md uppercase tracking-[0.25em] text-secondary-container font-bold mb-4">We'd Love to Hear From You</p>
            <h1 class="font-display text-display-lg md:text-6xl mb-6 drop-shadow-xl leading-tight">Get in Touch</h1>
            <p class="font-body-lg text-body-lg md:text-xl opacity-95 max-w-2xl mx-auto drop-shadow-lg font-light">
                Our concierge team is ready to assist with reservations, enquiries, and bespoke requests.
            </p>
        </div>
    </section>

    <!-- Contact content -->
    <section class="py-24 bg-surface px-margin-desktop">
        <div class="max-w-container-max mx-auto grid grid-cols-1 lg:grid-cols-5 gap-12">
            <!-- Contact details -->
            <div class="lg:col-span-2 space-y-8">
                <div>
                    <span class="font-label-md text-label-md uppercase tracking-[0.2em] text-secondary font-bold mb-3 block">Contact Information</span>
                    <h2 class="font-display text-headline-lg md:text-4xl text-primary mb-4">Let's start a conversation</h2>
                    <div class="h-0.5 w-24 bg-primary mb-6"></div>
                    <p class="font-body-md text-secondary leading-relaxed">
                        Whether you're planning a stay, have a special request, or simply want to learn more about Noble Chalets, we're here to help.
                    </p>
                </div>

                <div class="space-y-5">
                    <div class="flex items-start gap-4 p-5 rounded-lg bg-surface-container-low border border-outline-variant/30">
                        <div class="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center flex-shrink-0">
                            <span class="material-symbols-outlined text-primary">call</span>
                        </div>
                        <div>
                            <p class="font-label-sm text-label-sm uppercase tracking-widest text-secondary mb-1">Phone</p>
                            <a href="tel:+234803464007" class="font-body-md text-on-surface font-semibold hover:text-primary transition-colors">+234 803 464 007</a>
                            <p class="text-sm text-secondary mt-1">Available daily, 8:00 AM – 10:00 PM</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 p-5 rounded-lg bg-surface-container-low border border-outline-variant/30">
                        <div class="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center flex-shrink-0">
                            <span class="material-symbols-outlined text-primary">mail</span>
                        </div>
                        <div>
                            <p class="font-label-sm text-label-sm uppercase tracking-widest text-secondary mb-1">Email</p>
                            <a href="mailto:info@noblechalets.com" class="font-body-md text-on-surface font-semibold hover:text-primary transition-colors break-all">info@noblechalets.com</a>
                            <p class="text-sm text-secondary mt-1">We reply within 24 hours</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 p-5 rounded-lg bg-surface-container-low border border-outline-variant/30">
                        <div class="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center flex-shrink-0">
                            <span class="material-symbols-outlined text-primary">location_on</span>
                        </div>
                        <div>
                            <p class="font-label-sm text-label-sm uppercase tracking-widest text-secondary mb-1">Location</p>
                            <p class="font-body-md text-on-surface font-semibold">Yola, Nigeria</p>
                            <p class="text-sm text-secondary mt-1">Visits by appointment</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 p-5 rounded-lg bg-surface-container-low border border-outline-variant/30">
                        <div class="w-12 h-12 rounded-full bg-[#25D366]/10 flex items-center justify-center flex-shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="w-6 h-6 fill-[#25D366]" aria-hidden="true">
                                <path d="M16.02 5.32c-5.87 0-10.64 4.77-10.64 10.64 0 1.87.49 3.7 1.42 5.31l-1.51 5.52 5.65-1.48a10.58 10.58 0 0 0 5.08 1.29h.01c5.86 0 10.63-4.77 10.63-10.64 0-2.84-1.1-5.52-3.12-7.53a10.56 10.56 0 0 0-7.52-3.11Zm0 19.49h-.01a8.83 8.83 0 0 1-4.5-1.23l-.32-.19-3.35.88.89-3.27-.21-.34a8.82 8.82 0 0 1-1.35-4.7c0-4.88 3.97-8.85 8.86-8.85 2.36 0 4.58.92 6.25 2.6a8.78 8.78 0 0 1 2.59 6.26c0 4.88-3.97 8.84-8.85 8.84Zm4.86-6.62c-.27-.13-1.58-.78-1.83-.87-.25-.09-.43-.13-.61.13-.18.27-.7.87-.86 1.05-.16.18-.32.2-.59.07-.27-.13-1.13-.42-2.15-1.33-.79-.71-1.33-1.58-1.49-1.85-.16-.27-.02-.41.12-.55.12-.12.27-.32.4-.47.13-.16.18-.27.27-.45.09-.18.04-.34-.02-.47-.07-.13-.61-1.47-.84-2.01-.22-.53-.44-.46-.61-.47h-.52c-.18 0-.47.07-.72.34-.25.27-.95.93-.95 2.26 0 1.33.97 2.62 1.11 2.8.13.18 1.91 2.92 4.63 4.09.65.28 1.15.45 1.54.57.65.21 1.24.18 1.71.11.52-.08 1.58-.65 1.8-1.27.22-.62.22-1.16.16-1.27-.07-.11-.25-.18-.52-.31Z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="font-label-sm text-label-sm uppercase tracking-widest text-secondary mb-1">WhatsApp</p>
                            <a href="https://wa.me/{{ preg_replace('/\D+/', '', config('services.whatsapp.number', '2348000000000')) }}?text={{ urlencode('Hello Noble Chalets, I would like to make an enquiry.') }}" target="_blank" rel="noopener noreferrer" class="font-body-md text-on-surface font-semibold hover:text-primary transition-colors">Chat with us on WhatsApp</a>
                            <p class="text-sm text-secondary mt-1">Fastest response for quick enquiries</p>
                        </div>
                    </div>
                </div>

                <!-- Social icons -->
                <div class="pt-4">
                    <p class="font-label-sm text-label-sm uppercase tracking-[0.2em] text-secondary font-bold mb-4">Follow Our Journey</p>
                    <div class="flex items-center gap-3">
                        <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="w-12 h-12 rounded-full border border-outline-variant/60 bg-white flex items-center justify-center text-primary hover:bg-primary hover:text-white hover:border-primary transition-all duration-300 shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-5 h-5 fill-current" aria-hidden="true">
                                <path d="M7 2C4.24 2 2 4.24 2 7v10c0 2.76 2.24 5 5 5h10c2.76 0 5-2.24 5-5V7c0-2.76-2.24-5-5-5H7zm0 2h10c1.66 0 3 1.34 3 3v10c0 1.66-1.34 3-3 3H7c-1.66 0-3-1.34-3-3V7c0-1.66 1.34-3 3-3zm11 1.5a1 1 0 100 2 1 1 0 000-2zM12 7a5 5 0 100 10 5 5 0 000-10zm0 2a3 3 0 110 6 3 3 0 010-6z"/>
                            </svg>
                        </a>
                        <a href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="w-12 h-12 rounded-full border border-outline-variant/60 bg-white flex items-center justify-center text-primary hover:bg-primary hover:text-white hover:border-primary transition-all duration-300 shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-5 h-5 fill-current" aria-hidden="true">
                                <path d="M22 12a10 10 0 10-11.56 9.88v-6.99H7.9V12h2.54V9.8c0-2.5 1.49-3.89 3.77-3.89 1.09 0 2.24.2 2.24.2v2.46H15.2c-1.24 0-1.63.77-1.63 1.56V12h2.78l-.44 2.89h-2.34v6.99A10 10 0 0022 12z"/>
                            </svg>
                        </a>
                        <a href="https://x.com/" target="_blank" rel="noopener noreferrer" aria-label="X" class="w-12 h-12 rounded-full border border-outline-variant/60 bg-white flex items-center justify-center text-primary hover:bg-primary hover:text-white hover:border-primary transition-all duration-300 shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-5 h-5 fill-current" aria-hidden="true">
                                <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                            </svg>
                        </a>
                        <a href="https://wa.me/{{ preg_replace('/\D+/', '', config('services.whatsapp.number', '2348000000000')) }}?text={{ urlencode('Hello Noble Chalets, I would like to make an enquiry.') }}" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp" class="w-12 h-12 rounded-full border border-outline-variant/60 bg-white flex items-center justify-center text-primary hover:bg-[#25D366] hover:text-white hover:border-[#25D366] transition-all duration-300 shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="w-5 h-5 fill-current" aria-hidden="true">
                                <path d="M16.02 5.32c-5.87 0-10.64 4.77-10.64 10.64 0 1.87.49 3.7 1.42 5.31l-1.51 5.52 5.65-1.48a10.58 10.58 0 0 0 5.08 1.29h.01c5.86 0 10.63-4.77 10.63-10.64 0-2.84-1.1-5.52-3.12-7.53a10.56 10.56 0 0 0-7.52-3.11Zm0 19.49h-.01a8.83 8.83 0 0 1-4.5-1.23l-.32-.19-3.35.88.89-3.27-.21-.34a8.82 8.82 0 0 1-1.35-4.7c0-4.88 3.97-8.85 8.86-8.85 2.36 0 4.58.92 6.25 2.6a8.78 8.78 0 0 1 2.59 6.26c0 4.88-3.97 8.84-8.85 8.84Zm4.86-6.62c-.27-.13-1.58-.78-1.83-.87-.25-.09-.43-.13-.61.13-.18.27-.7.87-.86 1.05-.16.18-.32.2-.59.07-.27-.13-1.13-.42-2.15-1.33-.79-.71-1.33-1.58-1.49-1.85-.16-.27-.02-.41.12-.55.12-.12.27-.32.4-.47.13-.16.18-.27.27-.45.09-.18.04-.34-.02-.47-.07-.13-.61-1.47-.84-2.01-.22-.53-.44-.46-.61-.47h-.52c-.18 0-.47.07-.72.34-.25.27-.95.93-.95 2.26 0 1.33.97 2.62 1.11 2.8.13.18 1.91 2.92 4.63 4.09.65.28 1.15.45 1.54.57.65.21 1.24.18 1.71.11.52-.08 1.58-.65 1.8-1.27.22-.62.22-1.16.16-1.27-.07-.11-.25-.18-.52-.31Z"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Message form -->
            <div class="lg:col-span-3">
                <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 shadow-xl p-8 md:p-10">
                    <h3 class="font-display text-headline-md md:text-3xl text-primary mb-2">Send us a message</h3>
                    <p class="font-body-md text-secondary mb-8">Share your details and enquiry, and our concierge will get back to you promptly.</p>

                    <form action="mailto:info@noblechalets.com" method="POST" enctype="text/plain" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block font-label-sm text-label-sm text-primary uppercase tracking-wider mb-2">Full Name</label>
                                <input id="name" name="name" type="text" required class="w-full px-4 py-3 bg-surface-container-low border border-outline-variant rounded focus:ring-1 focus:ring-primary focus:border-primary transition-all outline-none" placeholder="Your name"/>
                            </div>
                            <div>
                                <label for="email" class="block font-label-sm text-label-sm text-primary uppercase tracking-wider mb-2">Email Address</label>
                                <input id="email" name="email" type="email" required class="w-full px-4 py-3 bg-surface-container-low border border-outline-variant rounded focus:ring-1 focus:ring-primary focus:border-primary transition-all outline-none" placeholder="you@example.com"/>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="phone" class="block font-label-sm text-label-sm text-primary uppercase tracking-wider mb-2">Phone (Optional)</label>
                                <input id="phone" name="phone" type="text" class="w-full px-4 py-3 bg-surface-container-low border border-outline-variant rounded focus:ring-1 focus:ring-primary focus:border-primary transition-all outline-none" placeholder="+234 800 000 0000"/>
                            </div>
                            <div>
                                <label for="subject" class="block font-label-sm text-label-sm text-primary uppercase tracking-wider mb-2">Subject</label>
                                <select id="subject" name="subject" class="w-full px-4 py-3 bg-surface-container-low border border-outline-variant rounded focus:ring-1 focus:ring-primary focus:border-primary transition-all outline-none appearance-none">
                                    <option value="Reservation enquiry">Reservation enquiry</option>
                                    <option value="Suite availability">Suite availability</option>
                                    <option value="Special request">Special request</option>
                                    <option value="Corporate stay">Corporate stay</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label for="message" class="block font-label-sm text-label-sm text-primary uppercase tracking-wider mb-2">Message</label>
                            <textarea id="message" name="message" rows="6" required class="w-full px-4 py-3 bg-surface-container-low border border-outline-variant rounded focus:ring-1 focus:ring-primary focus:border-primary transition-all outline-none resize-y" placeholder="Tell us how we can help..."></textarea>
                        </div>
                        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 pt-2">
                            <p class="text-sm text-secondary">Prefer WhatsApp? <a href="https://wa.me/{{ preg_replace('/\D+/', '', config('services.whatsapp.number', '2348000000000')) }}?text={{ urlencode('Hello Noble Chalets, I would like to make an enquiry.') }}" target="_blank" rel="noopener noreferrer" class="text-primary font-semibold hover:underline">Start a chat</a>.</p>
                            <button type="submit" class="inline-flex items-center gap-2 bg-primary text-white px-10 py-3.5 rounded font-label-md font-bold uppercase tracking-widest hover:brightness-110 transition-all shadow-lg active:scale-95">
                                <span>Send Message</span>
                                <span class="material-symbols-outlined text-lg">send</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Map / CTA strip -->
    <section class="py-20 bg-primary text-white px-margin-desktop relative overflow-hidden">
        <div class="absolute top-0 right-0 w-1/3 h-full opacity-5 pointer-events-none">
            <span class="material-symbols-outlined text-[400px]" data-icon="location_on">location_on</span>
        </div>
        <div class="max-w-container-max mx-auto relative z-10 flex flex-col md:flex-row items-center justify-between gap-10">
            <div class="max-w-2xl">
                <h2 class="font-display text-headline-lg md:text-4xl mb-4">Ready to experience Noble living?</h2>
                <p class="font-body-lg text-surface-container-low/90 text-lg leading-relaxed">Browse our signature suites and find the perfect residence for your next stay.</p>
            </div>
            <a href="/#suites" class="bg-white text-primary px-10 py-4 rounded font-display text-lg font-bold hover:bg-surface-container-low transition-all shadow-xl active:scale-95 uppercase tracking-widest inline-flex items-center gap-2 whitespace-nowrap">
                Explore Suites
                <span class="material-symbols-outlined">arrow_forward</span>
            </a>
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
                <a class="font-body-sm text-outline-variant hover:text-white transition-colors" href="/#suites">Residences &amp; Suites</a>
                <a class="font-body-sm text-outline-variant hover:text-white transition-colors" href="/#gallery">Gallery</a>
                <a class="font-body-sm text-outline-variant hover:text-white transition-colors" href="/#reviews">Reviews</a>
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
</x-guest>
