<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\Product;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminReviewController extends Controller
{
   public function index(Request $request)
{
    $query = Review::with(['user', 'product']);

    // Search
    if ($request->has('search') && $request->search != '') {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('review_text', 'like', "%{$search}%")
              ->orWhereHas('user', function($q) use ($search) {
                  $q->where('name', 'like', "%{$search}%");
              })
              ->orWhereHas('product', function($q) use ($search) {
                  $q->where('nama_produk', 'like', "%{$search}%");
              });
        });
    }

    // Filter rating
    if ($request->has('rating') && $request->rating != '') {
        $query->where('rating', $request->rating);
    }

    // Ganti paginate(20) dengan paginate(10) untuk menampilkan pagination jika data > 10
    $reviews = $query->latest()->paginate(10); // Ubah dari 20 ke 10

    // Hitung statistik rating
    $ratingStats = [
        'total' => Review::count(),
        '5_star' => Review::where('rating', 5)->count(),
        '4_star' => Review::where('rating', 4)->count(),
        '3_star' => Review::where('rating', 3)->count(),
        '2_star' => Review::where('rating', 2)->count(),
        '1_star' => Review::where('rating', 1)->count(),
    ];

    // Hitung stats untuk tampilan awal (fallback jika JavaScript tidak bekerja)
    $initialStats = [
        'total_reviews' => Review::count(),
        'avg_rating' => round(Review::avg('rating') ?? 0, 1),
        'today_reviews' => Review::whereDate('created_at', Carbon::today())->count(),
    ];

    return view('admin.rating_ulasan.index', compact('reviews', 'ratingStats', 'initialStats'));
}

    public function show(Review $review)
    {
        $review->load(['user', 'product']);

        return view('admin.rating_ulasan.show', compact('review'));
    }

    public function destroy(Review $review)
    {
        $review->delete();

        return redirect()->route('admin.reviews.index')->with('success', 'Ulasan berhasil dihapus.');
    }

    public function bulkAction(Request $request)
    {
        $action = $request->action;
        $ids = $request->selected_ids;

        if (!$ids) {
            return redirect()->back()->with('error', 'Tidak ada ulasan yang dipilih.');
        }

        if ($action === 'delete') {
            Review::whereIn('id', $ids)->delete();
            $message = 'Ulasan berhasil dihapus.';
        } else {
            return redirect()->back()->with('error', 'Aksi tidak valid.');
        }

        return redirect()->back()->with('success', $message);
    }

    public function getReviewStats()
    {
        try {
            $stats = [
                'total_reviews' => Review::count(),
                'avg_rating' => round(Review::avg('rating') ?? 0, 1),
                'today_reviews' => Review::whereDate('created_at', Carbon::today())->count(),
            ];

            return response()->json($stats);
        } catch (\Exception $e) {
            return response()->json([
                'total_reviews' => 0,
                'avg_rating' => 0,
                'today_reviews' => 0
            ], 500);
        }
    }
}