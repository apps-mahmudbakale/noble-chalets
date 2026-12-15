@props([
    'number' => config('services.whatsapp.number', '2348000000000'),
    'message' => 'Hello Noble Chalets, I would like to make an enquiry.',
])

@php
    $waNumber = preg_replace('/\D+/', '', $number);
    $waUrl = 'https://wa.me/' . $waNumber . '?text=' . urlencode($message);
@endphp

<a
    href="{{ $waUrl }}"
    target="_blank"
    rel="noopener noreferrer"
    aria-label="Chat with us on WhatsApp"
    class="fixed bottom-6 right-6 z-40 group flex items-center gap-3"
>
    <span class="hidden md:inline-flex items-center px-4 py-2 rounded-full bg-white text-primary text-sm font-semibold shadow-lg border border-outline-variant/40 opacity-0 translate-x-2 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-300 whitespace-nowrap">
        Chat with us
    </span>
    <span class="relative flex items-center justify-center w-14 h-14 rounded-full bg-[#25D366] text-white shadow-xl shadow-black/20 hover:scale-105 active:scale-95 transition-transform duration-200">
        <span class="absolute inset-0 rounded-full bg-[#25D366] animate-ping opacity-20"></span>
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="w-7 h-7 fill-current relative" aria-hidden="true">
            <path d="M16.02 5.32c-5.87 0-10.64 4.77-10.64 10.64 0 1.87.49 3.7 1.42 5.31l-1.51 5.52 5.65-1.48a10.58 10.58 0 0 0 5.08 1.29h.01c5.86 0 10.63-4.77 10.63-10.64 0-2.84-1.1-5.52-3.12-7.53a10.56 10.56 0 0 0-7.52-3.11Zm0 19.49h-.01a8.83 8.83 0 0 1-4.5-1.23l-.32-.19-3.35.88.89-3.27-.21-.34a8.82 8.82 0 0 1-1.35-4.7c0-4.88 3.97-8.85 8.86-8.85 2.36 0 4.58.92 6.25 2.6a8.78 8.78 0 0 1 2.59 6.26c0 4.88-3.97 8.84-8.85 8.84Zm4.86-6.62c-.27-.13-1.58-.78-1.83-.87-.25-.09-.43-.13-.61.13-.18.27-.7.87-.86 1.05-.16.18-.32.2-.59.07-.27-.13-1.13-.42-2.15-1.33-.79-.71-1.33-1.58-1.49-1.85-.16-.27-.02-.41.12-.55.12-.12.27-.32.4-.47.13-.16.18-.27.27-.45.09-.18.04-.34-.02-.47-.07-.13-.61-1.47-.84-2.01-.22-.53-.44-.46-.61-.47h-.52c-.18 0-.47.07-.72.34-.25.27-.95.93-.95 2.26 0 1.33.97 2.62 1.11 2.8.13.18 1.91 2.92 4.63 4.09.65.28 1.15.45 1.54.57.65.21 1.24.18 1.71.11.52-.08 1.58-.65 1.8-1.27.22-.62.22-1.16.16-1.27-.07-.11-.25-.18-.52-.31Z"/>
        </svg>
    </span>
</a>
