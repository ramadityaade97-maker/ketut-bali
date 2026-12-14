<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $search = trim((string) $request->query('q', ''));

        $query = Booking::query()->orderByDesc('created_at');

        if (in_array($status, ['pending', 'confirmed', 'cancelled'], true)) {
            $query->where('status', $status);
        } else {
            $status = null;
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('whatsapp', 'like', "%{$search}%")
                    ->orWhere('country', 'like', "%{$search}%")
                    ->orWhere('tour_plan', 'like', "%{$search}%");
            });
        }

        $bookings = $query->paginate(12)->withQueryString();
        $stats = [
            'total' => Booking::count(),
            'pending' => Booking::where('status', 'pending')->count(),
            'confirmed' => Booking::where('status', 'confirmed')->count(),
            'cancelled' => Booking::where('status', 'cancelled')->count(),
        ];

        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json($bookings);
        }

        return view('admin.bookings', compact('bookings', 'stats', 'status', 'search'));
    }

    public function create()
    {
        return view('admin.booking-create');
    }

    public function adminStore(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'whatsapp' => 'required|string|max:30|min:8',
            'country' => 'required|string|max:60',
            'guests' => ['required', 'string', 'max:30', Rule::in(['1 Guest', '2 Guests', '3 Guests', '4 Guests', '5 Guests', '6+ Guests'])],
            'vehicle' => ['required', 'string', 'max:60', Rule::in(['Mini Van', 'Van', 'Need recommendation'])],
            'tour_date' => ['required', 'date'],
            'duration' => ['required', 'string', 'max:60', Rule::in(['Half Day Tour (5–6 hrs)', 'Full Day Tour (10–12 hrs)', 'Multi-Day Tour', 'Airport Transfer'])],
            'tour_type' => ['nullable', 'string', 'max:60', Rule::in(['Half Day Tour', 'Full Day Tour', 'Custom Tour', 'Airport Transfer'])],
            'tour_plan' => 'required|string|max:2000',
            'special_request' => 'nullable|string|max:2000',
            'status' => ['required', Rule::in(['pending', 'confirmed', 'cancelled'])],
        ]);

        $booking = Booking::create($validated);

        if ($request->expectsJson() || $request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Booking baru berhasil dibuat.',
                'data' => $booking,
            ], 201);
        }

        return redirect()
            ->route('bookings.index')
            ->with('success', "Booking baru #{$booking->id} untuk {$booking->full_name} berhasil ditambahkan.");
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'whatsapp' => 'required|string|max:30|min:8',
            'country' => 'required|string|max:60',
            'guests' => ['required', 'string', 'max:30', Rule::in(['1 Guest', '2 Guests', '3 Guests', '4 Guests', '5 Guests', '6+ Guests'])],
            'vehicle' => ['required', 'string', 'max:60', Rule::in(['Mini Van', 'Van', 'Need recommendation'])],
            'tour_date' => ['required', 'date', 'after_or_equal:' . now(config('app.timezone'))->toDateString()],
            'duration' => ['required', 'string', 'max:60', Rule::in(['Half Day Tour (5–6 hrs)', 'Full Day Tour (10–12 hrs)', 'Multi-Day Tour', 'Airport Transfer'])],
            'tour_type' => ['nullable', 'string', 'max:60', Rule::in(['Half Day Tour', 'Full Day Tour', 'Custom Tour', 'Airport Transfer'])],
            'tour_plan' => 'required|string|max:2000',
            'special_request' => 'nullable|string|max:2000',
        ]);

        $booking = Booking::create($validated + ['status' => 'pending']);

        if ($request->expectsJson() || $request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Booking berhasil disimpan! Kami akan menghubungi Anda segera.',
                'data' => $booking,
                'whatsapp_url' => 'https://wa.me/' . config('business.contact.whatsapp') . '?text=' . urlencode(
                    "Halo Ketut Bali! Saya {$booking->full_name} ingin booking tour pada {$booking->tour_date->format('d M Y')} untuk {$booking->guests} dengan {$booking->vehicle}. Plan: {$booking->tour_plan}"
                )
            ], 201);
        }

        return redirect()->back()->with('success', 'Thank you! Your booking request has been sent. We’ll contact you soon.');
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $request->validate(['status' => 'required|in:pending,confirmed,cancelled']);
        $booking->update(['status' => $request->status]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'status' => $booking->status]);
        }
        return back()->with('success', 'Status updated');
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();
        if (request()->expectsJson() || request()->ajax()) {
            return response()->json(['success' => true]);
        }
        return back()->with('success', 'Booking deleted');
    }
}
