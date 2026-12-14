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
        $data['image_url'] = $request->file('image')->store('suites', 'public');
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
            return back()->withErrors($error)->withInput();
        }

        $booking = $this->createBooking($suite, $data, 'pending');

        return redirect()->route('booking.confirmation', $booking);
    }

    public function bookingConfirmation(Booking $booking)
    {
        $booking->load('suite');
        $html = '<!DOCTYPE html><html><head><meta charset="utf-8"><title>Booking Confirmed | Noble Chalets</title></head><body style="font-family:sans-serif;background:#fff8f5;color:#241a12;padding:48px">';
        $html .= '<h1>Reservation Request Received</h1>';
        $html .= '<p>Thank you, '.e($booking->guest_name).'. Our concierge will contact you at '.e($booking->guest_email).'</p>';
        $html .= '<table cellpadding="8"><tr><td><strong>Reference</strong></td><td>'.e($booking->reference).'</td></tr>';
        $html .= '<tr><td><strong>Suite</strong></td><td>'.e($booking->suite->name).'</td></tr>';
        $html .= '<tr><td><strong>Check-in</strong></td><td>'.$booking->check_in->format('d M Y').'</td></tr>';
        $html .= '<tr><td><strong>Check-out</strong></td><td>'.$booking->check_out->format('d M Y').'</td></tr>';
        $html .= '<tr><td><strong>Guests</strong></td><td>'.$booking->guests.'</td></tr>';
        $html .= '<tr><td><strong>Estimated total</strong></td><td>'.e($booking->formattedTotal()).'</td></tr></table>';
        $html .= '<p>Status: '.e(ucfirst($booking->status)).'</p><p><a href="/">Back to Home</a></p>';

        return response($html.'</body></html>');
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

        $this->createBooking($suite, $data, $meta['status']);

        return redirect()->route('reservations')->with('status', 'Booking created successfully.');
    }

    public function reservationsIndex(): View
    {
        $bookings = Booking::with('suite')
            ->orderByDesc('check_in')
            ->get();
        $stats = [
            'total' => $bookings->count(),
            'pending' => $bookings->where('status', 'pending')->count(),
            'confirmed' => $bookings->where('status', 'confirmed')->count(),
            'revenue' => $bookings->where('status', 'confirmed')->sum('total_amount'),
        ];

        return view('reservations.index', compact('bookings', 'stats'));
    }

    public function reservationUpdate(Request $request, Booking $booking): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:'.implode(',', Booking::STATUSES)],
        ]);
        $booking->update(['status' => $data['status']]);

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
            ->whereIn('status', ['pending', 'confirmed'])
            ->where('check_in', '<', $data['check_out'])
            ->where('check_out', '>', $data['check_in'])
            ->exists();

        return $conflict ? ['check_in' => 'Those dates are not available.'] : null;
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
                $suite ? 'nullable' : 'required',
                'image',
                'mimes:jpeg,jpg,png,webp',
                'max:4096',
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
