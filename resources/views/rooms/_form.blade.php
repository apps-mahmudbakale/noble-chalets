<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <x-field name="name" label="Room / Suite Name" :value="$suite->name ?? null" required />

    <x-field name="slug" label="URL Slug" :value="$suite->slug ?? null" required help="Used on the public site, e.g. noble-executive-suite" />

    <x-field name="tagline" label="Tagline" :value="$suite->tagline ?? null" help="Short label such as 'FROM ₦450,000/NT'" />

    {{-- Room image upload --}}
    <div class="md:col-span-2">
        <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1">
            Room Image @if(!isset($suite) || !$suite->exists)<span class="text-danger">*</span>@endif
        </label>

        @php $currentImage = $suite->image_url ?? null; @endphp

        {{-- Drop zone --}}
        <label for="image_upload"
               id="drop_zone"
               class="relative flex flex-col items-center justify-center w-full rounded-xl border-2 border-dashed border-[#E2E8F0] bg-slate-50 cursor-pointer transition-all hover:border-[#004ac6] hover:bg-blue-50/40 overflow-hidden"
               style="min-height: 180px">

            {{-- Current / preview image --}}
            <img id="image_preview"
                 src="{{ $currentImage ?? '' }}"
                 alt="Room preview"
                 class="{{ $currentImage ? '' : 'hidden' }} absolute inset-0 w-full h-full object-cover rounded-xl opacity-80">

            {{-- Overlay prompt --}}
            <div id="upload_prompt" class="relative z-10 flex flex-col items-center gap-2 py-8 px-4 text-center {{ $currentImage ? 'bg-black/30 w-full h-full absolute inset-0 flex items-center justify-center rounded-xl' : '' }}">
                <svg class="w-8 h-8 {{ $currentImage ? 'text-white' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                </svg>
                <span class="text-sm font-semibold {{ $currentImage ? 'text-white' : 'text-slate-600' }}">
                    {{ $currentImage ? 'Click to replace image' : 'Click to upload image' }}
                </span>
                <span class="text-xs {{ $currentImage ? 'text-slate-200' : 'text-slate-400' }}">
                    JPG, PNG or WebP — max 4 MB
                </span>
            </div>

            <input id="image_upload"
                   type="file"
                   name="image"
                   accept="image/jpeg,image/jpg,image/png,image/webp"
                   class="sr-only"
                   onchange="previewRoomImage(this)">
        </label>

        @error('image')
            <p class="mt-1.5 text-xs text-danger">{{ $message }}</p>
        @enderror

        <script>
        function previewRoomImage(input) {
            if (!input.files || !input.files[0]) return;
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('image_preview');
                const prompt  = document.getElementById('upload_prompt');
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                prompt.classList.add('bg-black/30', 'w-full', 'h-full', 'absolute', 'inset-0', 'flex', 'items-center', 'justify-center', 'rounded-xl');
                prompt.querySelectorAll('svg, span').forEach(el => {
                    el.classList.remove('text-slate-400', 'text-slate-600');
                    el.classList.add('text-white');
                });
                prompt.querySelector('span').textContent = 'Click to replace image';
            };
            reader.readAsDataURL(input.files[0]);
        }
        </script>
    </div>

    <x-field name="price_per_night" label="Price per Night" type="number" :value="$suite->price_per_night ?? null" required step="0.01" min="0" />

    <x-field name="currency" label="Currency" :value="$suite->currency ?? 'NGN'" required />

    <x-field name="bedrooms" label="Bedrooms" type="number" :value="$suite->bedrooms ?? 1" required min="0" />

    <x-field name="max_guests" label="Max Guests" type="number" :value="$suite->max_guests ?? 2" required min="1" />

    <x-field name="sort_order" label="Sort Order" type="number" :value="$suite->sort_order ?? 0" min="0" />

    <div class="flex items-end pb-2">
        <label class="flex items-center gap-2.5 text-sm text-slate-700">
            <input type="checkbox" name="is_available" value="1" @checked(old('is_available', $suite->is_available ?? true)) class="w-4 h-4 rounded border-[#E2E8F0] text-[#004ac6] focus:ring-[#004ac6]">
            <span>Available for booking</span>
        </label>
    </div>

    <div class="md:col-span-2">
        <x-field name="features" label="Features" :value="$featuresText ?? ($suite->features_text ?? '')" help="Comma-separated, e.g. Private Spa, Fireplace, WiFi" />
    </div>

    <div class="md:col-span-2">
        <x-textarea-field name="description" label="Description" :value="$suite->description ?? null" :rows="4" />
    </div>
</div>
