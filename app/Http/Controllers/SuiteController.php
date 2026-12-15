<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Suite;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SuiteController extends Controller
{
    // Booking and reservation actions are defined below.

    public function index(): View
    {
        $suites = Suite::orderBy('sort_order')->orderBy('name')->get();

        return view('rooms.index', compact('suites'));
    }

    public function create(): View
    {
        return view('rooms.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['features'] = $this->featuresFromInput($request->input('features'));
        $data['is_available'] = $request->boolean('is_available');
        $data['sort_order'] = (int) $request->input('sort_order', 0);

        if ($request->hasFile('image')) {
            $data['image_url'] = $request->file('image')->store('suites', 'public');
        }

        unset($data['image']);

        Suite::create($data);

        return redirect()->route('rooms.index')->with('status', 'Room created successfully.');
    }

    public function edit(Suite $suite): View
    {
        $featuresText = $this->featuresToText($suite);

        return view('rooms.edit', compact('suite', 'featuresText'));
    }

    public function update(Request $request, Suite $suite): RedirectResponse
    {
        $data = $this->validatedData($request, $suite);
        $data['features'] = $this->featuresFromInput($request->input('features'));
        $data['is_available'] = $request->boolean('is_available');
        $data['sort_order'] = (int) $request->input('sort_order', 0);

        if ($request->hasFile('image')) {
            // Delete the old uploaded image if it lives on the public disk (not a legacy/static URL).
            $oldImage = $suite->getRawOriginal('image_url');
            if ($oldImage && !str_starts_with($oldImage, 'http') && !str_starts_with($oldImage, '/')) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($oldImage);
            }
            $data['image_url'] = $request->file('image')->store('suites', 'public');
        }

        unset($data['image']);

        if (! $request->hasFile('image') && array_key_exists('image_url', $data) && trim((string) $data['image_url']) === '') {
            unset($data['image_url']);
        }

        $suite->update($data);

        return redirect()->route('rooms.index')->with('status', 'Room updated successfully.');
    }

    public function destroy(Suite $suite): RedirectResponse
    {
        $suite->delete();

        return redirect()->route('rooms.index')->with('status', 'Room deleted successfully.');
    }

    public function bookingStore(Request $request, Suite $suite): RedirectResponse
    {
        $data = $this->validatedBookingData($request, $suite);

        if ($error = $this->bookingDateConflict($suite, $data)) {
            $alternatives = $this->availableDateSuggestions($suite, $data);

            return back()->withErrors($error)->withInput()->with('booking_alternatives', $alternatives);
        }

        $booking = $this->createBooking($suite, $data, 'pending');

        return redirect()->route('booking.confirmation', $booking);
    }

    public function bookingConfirmation(Booking $booking): View
    {
        $booking->load('suite');

        return view('booking.confirmation', compact('booking'));
    }

    public function reservationCreate(): View
    {
        $suites = Suite::where('is_available', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('reservations.create', compact('suites'));
    }

    public function reservationStore(Request $request): RedirectResponse
    {
        $meta = $request->validate([
            'suite_id' => ['required', 'exists:suites,id'],
            'status' => ['required', 'in:'.implode(',', Booking::STATUSES)],
        ]);

        $suite = Suite::findOrFail($meta['suite_id']);
        $data = $this->validatedBookingData($request, $suite);

        if ($error = $this->bookingDateConflict($suite, $data)) {
            return back()->withErrors($error)->withInput();
        }

        $booking = $this->createBooking($suite, $data, $meta['status']);

        if (in_array($meta['status'], ['checked_in', 'checked_out'], true)) {
            $booking->forceFill(['checked_in_at' => now()])->save();
        }

        if ($meta['status'] === 'checked_out') {
            $booking->forceFill(['checked_out_at' => now()])->save();
        }

        return redirect()->route('reservations')->with('status', 'Booking created successfully.');
    }

    public function reservationsIndex(): View
    {
        $bookings = Booking::with('suite')
            ->orderByDesc('check_in')
            ->get();
        $today = today()->toDateString();
        $stats = [
            'total' => $bookings->count(),
            'pending' => $bookings->where('status', 'pending')->count(),
            'confirmed' => $bookings->where('status', 'confirmed')->count(),
            'checked_in' => $bookings->where('status', 'checked_in')->count(),
            'due_check_out' => $bookings->where('status', 'checked_in')
                ->filter(fn (Booking $booking) => $booking->check_out->toDateString() <= $today)
                ->count(),
            'revenue' => $bookings->whereIn('status', Booking::COMPLETED_STATUSES)->sum('total_amount'),
        ];

        return view('reservations.index', compact('bookings', 'stats'));
    }

    public function frontDesk(): View
    {
        $today = today();

        $arrivals = Booking::with('suite')
            ->where('status', 'confirmed')
            ->where('check_in', '<=', $today)
            ->where('check_out', '>', $today)
            ->orderBy('check_in')
            ->get();

        $upcomingArrivals = Booking::with('suite')
            ->where('status', 'confirmed')
            ->where('check_in', '>', $today)
            ->orderBy('check_in')
            ->limit(10)
            ->get();

        $dueCheckOuts = Booking::with('suite')
            ->where('status', 'checked_in')
            ->where('check_out', '<=', $today)
            ->orderBy('check_out')
            ->get();

        $inHouse = Booking::with('suite')
            ->where('status', 'checked_in')
            ->where('check_out', '>', $today)
            ->orderBy('check_out')
            ->get();

        $stats = [
            'arrivals' => $arrivals->count(),
            'in_house' => $inHouse->count() + $dueCheckOuts->count(),
            'due_check_out' => $dueCheckOuts->count(),
            'upcoming_arrivals' => $upcomingArrivals->count(),
        ];

        return view('front-desk.index', compact(
            'arrivals',
            'upcomingArrivals',
            'dueCheckOuts',
            'inHouse',
            'stats'
        ));
    }

    public function reservationCheckIn(Booking $booking): RedirectResponse
    {
        if ($booking->status !== 'confirmed') {
            return back()->with('error', 'Only confirmed bookings can be checked in.');
        }

        $booking->forceFill([
            'status' => 'checked_in',
            'checked_in_at' => now(),
        ])->save();

        return back()->with('status', $booking->guest_name.' has been checked in.');
    }

    public function reservationCheckOut(Booking $booking): RedirectResponse
    {
        if ($booking->status !== 'checked_in') {
            return back()->with('error', 'Only checked-in guests can be checked out.');
        }

        $booking->forceFill([
            'status' => 'checked_out',
            'checked_out_at' => now(),
        ])->save();

        return back()->with('status', $booking->guest_name.' has been checked out.');
    }

    public function reservationUpdate(Request $request, Booking $booking): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:'.implode(',', Booking::STATUSES)],
        ]);

        $attributes = ['status' => $data['status']];

        if (in_array($data['status'], ['pending', 'confirmed', 'cancelled'], true)) {
            $attributes['checked_in_at'] = null;
            $attributes['checked_out_at'] = null;
        } elseif ($data['status'] === 'checked_in' && ! $booking->checked_in_at) {
            $attributes['checked_in_at'] = now();
            $attributes['checked_out_at'] = null;
        } elseif ($data['status'] === 'checked_out') {
            $attributes['checked_in_at'] = $booking->checked_in_at ?? now();
            $attributes['checked_out_at'] = $booking->checked_out_at ?? now();
        }

        $booking->update($attributes);

        return back()->with('status', 'Booking updated.');
    }

    public function reservationDestroy(Booking $booking): RedirectResponse
    {
        $booking->delete();

        return back()->with('status', 'Booking deleted.');
    }

    private function validatedBookingData(Request $request, Suite $suite): array
    {
        return $request->validate([
            'guest_name' => ['required', 'string', 'max:255'],
            'guest_email' => ['required', 'email', 'max:255'],
            'guest_phone' => ['nullable', 'string', 'max:50'],
            'check_in' => ['required', 'date', 'after_or_equal:today'],
            'check_out' => ['required', 'date', 'after:check_in'],
            'guests' => ['required', 'integer', 'min:1', 'max:'.$suite->max_guests],
            'special_requests' => ['nullable', 'string', 'max:1000'],
        ], [
            'guests.max' => 'Max '.$suite->max_guests.' guests.',
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, string>|null
     */
    private function bookingDateConflict(Suite $suite, array $data): ?array
    {
        $conflict = Booking::query()
            ->where('suite_id', $suite->id)
            ->whereIn('status', Booking::BLOCKING_STATUSES)
            ->where('check_in', '<', $data['check_out'])
            ->where('check_out', '>', $data['check_in'])
            ->exists();

        return $conflict ? ['check_in' => 'Those dates are not available. Here are the next available options.'] : null;
    }

    /**
     * Find the next open windows with the same stay length as the requested dates.
     *
     * @param  array<string, mixed>  $data
     * @return array<int, array{check_in: string, check_out: string, nights: int}>
     */
    private function availableDateSuggestions(Suite $suite, array $data): array
    {
        $nights = max(1, CarbonImmutable::parse($data['check_in'])
            ->diffInDays(CarbonImmutable::parse($data['check_out'])));

        $booked = Booking::query()
            ->where('suite_id', $suite->id)
            ->whereIn('status', Booking::BLOCKING_STATUSES)
            ->where('check_out', '>', today()->toDateString())
            ->orderBy('check_in')
            ->get(['check_in', 'check_out']);

        $candidate = max(today()->toDateString(), CarbonImmutable::parse($data['check_in'])->toDateString());
        $suggestions = [];

        // Look up to a year ahead, but stop once we have a few choices.
        for ($attempt = 0; $attempt < 365 && count($suggestions) < 3; $attempt++) {
            $checkIn = CarbonImmutable::parse($candidate);
            $checkOut = $checkIn->addDays($nights);

            $conflict = $booked->first(
                fn (Booking $booking) => $booking->check_in < $checkOut && $booking->check_out > $checkIn
            );

            if (! $conflict) {
                $suggestions[] = [
                    'check_in' => $checkIn->toDateString(),
                    'check_out' => $checkOut->toDateString(),
                    'nights' => $nights,
                ];
                $candidate = $checkOut->addDay()->toDateString();

                continue;
            }

            $candidate = $conflict->check_out->toDateString();
            if ($candidate < today()->toDateString()) {
                $candidate = today()->toDateString();
            }
        }

        return $suggestions;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function createBooking(Suite $suite, array $data, string $status): Booking
    {
        $nights = CarbonImmutable::parse($data['check_in'])
            ->diffInDays(CarbonImmutable::parse($data['check_out']));

        return Booking::create([
            'reference' => $this->newReference(),
            'suite_id' => $suite->id,
            'guest_name' => $data['guest_name'],
            'guest_email' => $data['guest_email'],
            'guest_phone' => $data['guest_phone'] ?? null,
            'check_in' => $data['check_in'],
            'check_out' => $data['check_out'],
            'guests' => $data['guests'],
            'special_requests' => $data['special_requests'] ?? null,
            'total_amount' => $nights * (float) $suite->price_per_night,
            'currency' => $suite->currency ?: 'NGN',
            'status' => $status,
        ]);
    }

    private function newReference(): string
    {
        do {
            $reference = 'NC-'.strtoupper(Str::random(8));
        } while (Booking::where('reference', $reference)->exists());

        return $reference;
    }

    private function validatedData(Request $request, ?Suite $suite = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                'unique:suites,slug'.($suite ? ','.$suite->id : ''),
            ],
            'tagline' => ['nullable', 'string', 'max:255'],
            'image' => [
                'nullable',
                'image',
                'mimes:jpeg,jpg,png,webp',
                'max:4096',
            ],
            'image_url' => [
                $suite ? 'nullable' : 'required_without:image',
                'string',
                'max:2048',
            ],
            'price_per_night' => ['required', 'numeric', 'min:0'],
            'currency' => ['required', 'string', 'max:10'],
            'description' => ['nullable', 'string'],
            'features' => ['nullable', 'string', 'max:1000'],
            'bedrooms' => ['required', 'integer', 'min:0'],
            'max_guests' => ['required', 'integer', 'min:1'],
        ]);
    }

    private function featuresFromInput(?string $features): array
    {
        return collect(explode(',', $features ?? ''))
            ->map(fn (string $feature) => trim($feature))
            ->filter()
            ->map(fn (string $feature) => ['icon' => 'check_circle', 'text' => $feature])
            ->values()
            ->all();
    }

    private function featuresToText(Suite $suite): string
    {
        return collect($suite->features ?? [])
            ->map(fn ($feature) => is_array($feature) ? ($feature['text'] ?? '') : (string) $feature)
            ->filter()
            ->implode(', ');
    }
}
