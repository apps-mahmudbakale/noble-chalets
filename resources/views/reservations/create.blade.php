<x-layout title="New Booking" subtitle="Create a reservation directly from the admin portal">
    @php
        $suiteOptions = $suites->mapWithKeys(fn ($suite) => [
            $suite->id => $suite->name.' — '.\App\Models\Suite::money($suite->price_per_night, $suite->currency).' / night',
        ])->all();
        $statusOptions = collect(\App\Models\Booking::STATUSES)
            ->mapWithKeys(fn ($status) => [
                $status => \Illuminate\Support\Str::headline(str_replace('_', ' ', $status)),
            ])
            ->all();
    @endphp

    <div class="max-w-4xl">
        @if($suites->isEmpty())
            <div class="mb-5 px-4 py-3 rounded-lg bg-amber-50 border border-amber-200 text-sm text-amber-800">
                No available suites yet.
                <a href="{{ route('rooms.create') }}" class="font-semibold underline">Add a room first</a>
                before creating a booking.
            </div>
        @endif

        <form method="POST" action="{{ route('reservations.store') }}" class="bg-white rounded-xl border border-[#E2E8F0] subtle-shadow p-6 space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="md:col-span-2">
                    <x-select-field
                        name="suite_id"
                        label="Suite"
                        :options="$suiteOptions"
                        required
                        help="Only available suites are listed."
                    />
                </div>

                <x-field name="guest_name" label="Guest Name" required />
                <x-field name="guest_email" label="Guest Email" type="email" required />
                <x-field name="guest_phone" label="Phone" />
                <x-select-field name="status" label="Booking Status" :options="$statusOptions" :value="old('status', 'confirmed')" required />

                <x-field
                    name="check_in"
                    label="Check-in"
                    type="date"
                    :value="old('check_in', date('Y-m-d'))"
                    :min="date('Y-m-d')"
                    required
                />
                <x-field
                    name="check_out"
                    label="Check-out"
                    type="date"
                    :value="old('check_out', date('Y-m-d', strtotime('+1 day')))"
                    :min="date('Y-m-d', strtotime('+1 day'))"
                    required
                />

                <x-field name="guests" label="Number of Guests" type="number" :value="old('guests', 1)" required min="1" />

                <div class="md:col-span-2">
                    <x-textarea-field name="special_requests" label="Special Requests" :rows="3" />
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-[#E2E8F0]">
                <a href="{{ route('reservations') }}" class="px-4 py-2.5 text-sm font-semibold text-slate-600 rounded-lg border border-[#E2E8F0] hover:bg-slate-50">Cancel</a>
                <button type="submit" class="px-5 py-2.5 bg-[#004ac6] text-white text-sm font-semibold rounded-lg hover:bg-[#2563eb] transition-colors">Create Booking</button>
            </div>
        </form>
    </div>
</x-layout>
