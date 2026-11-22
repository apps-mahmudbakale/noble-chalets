<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <x-field name="name" label="Room / Suite Name" :value="$suite->name ?? null" required />

    <x-field name="slug" label="URL Slug" :value="$suite->slug ?? null" required help="Used on the public site, e.g. noble-executive-suite" />

    <x-field name="tagline" label="Tagline" :value="$suite->tagline ?? null" help="Short label such as 'FROM ₦450,000/NT'" />

    <x-field name="image_url" label="Image URL" :value="$suite->image_url ?? null" required />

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
