<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * API publik — selalu JSON, tidak pernah menampilkan halaman admin.
     */
    public function index(Request $request)
    {
        $reviews = Review::where('is_visible', true)
            ->orderByDesc('created_at')
            ->limit(20)
            ->get(['id', 'name', 'from_location', 'rating', 'comment', 'created_at']);

        return response()->json($reviews);
    }

    /**
     * Halaman admin — hanya bisa diakses lewat middleware admin.auth.
     */
    public function adminIndex(Request $request)
    {
        $all = Review::orderByDesc('created_at')->paginate(20);
        $stats = [
            'total'   => Review::count(),
            'visible' => Review::where('is_visible', true)->count(),
            'avg'     => round(Review::where('is_visible', true)->avg('rating') ?? 0, 1),
        ];

        return view('admin.reviews', compact('all', 'stats'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:80',
            'from_location' => 'nullable|string|max:80',
            'rating'        => 'required|integer|min:1|max:5',
            'comment'       => 'required|string|max:1000',
        ]);

        $review = Review::create($validated + ['is_visible' => false]);

        if ($request->expectsJson() || $request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Comment posted!',
                'data'    => $review,
            ], 201);
        }

        return back()->with('success', 'Comment posted!');
    }

    public function toggleVisibility(Review $review)
    {
        $review->update(['is_visible' => ! $review->is_visible]);

        if (request()->expectsJson() || request()->ajax()) {
            return response()->json(['success' => true, 'is_visible' => $review->is_visible]);
        }

        return back()->with('success', 'Visibility updated');
    }

    public function destroy(Review $review)
    {
        $review->delete();

        if (request()->expectsJson() || request()->ajax()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Review deleted');
    }
}
