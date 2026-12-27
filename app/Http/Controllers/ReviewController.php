<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status', 'all');
        if (!in_array($status, ['all', 'approved', 'pending'], true)) {
            $status = 'all';
        }

        $rating = $request->query('rating', 'all');
        if (!in_array((string) $rating, ['all', '1', '2', '3', '4', '5'], true)) {
            $rating = 'all';
        }

        $search = trim((string) $request->query('search', ''));

        $counts = [
            'all' => Review::count(),
            'approved' => Review::where('is_approved', true)->count(),
            'pending' => Review::where('is_approved', false)->count(),
        ];

        $avgRating = round((float) (Review::where('is_approved', true)->avg('rating') ?? 0), 1);

        $query = Review::query()
            ->with([
                'user:id,name,email',
                'product:id,name,slug',
                'product.primaryImage',
            ]);

        if ($status === 'approved') {
            $query->where('is_approved', true);
        } elseif ($status === 'pending') {
            $query->where('is_approved', false);
        }

        if ($rating !== 'all') {
            $query->where('rating', (int) $rating);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('comment', 'ilike', '%' . $search . '%')
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'ilike', '%' . $search . '%')
                            ->orWhere('email', 'ilike', '%' . $search . '%');
                    })
                    ->orWhereHas('product', function ($pq) use ($search) {
                        $pq->where('name', 'ilike', '%' . $search . '%');
                    });
            });
        }

        $reviews = $query->latest()->paginate(15)->withQueryString();

        return view('admin.reviews.index', compact(
            'reviews',
            'counts',
            'avgRating',
            'status',
            'rating',
            'search'
        ));
    }

    public function toggleApproval(Review $review): RedirectResponse
    {
        $review->update([
            'is_approved' => !$review->is_approved,
        ]);

        $message = $review->is_approved
            ? 'Đã duyệt và hiển thị đánh giá.'
            : 'Đã ẩn đánh giá.';

        return back()->with('success', $message);
    }

    public function destroy(Review $review): RedirectResponse
    {
        $review->delete();

        return back()->with('success', 'Đã xoá đánh giá.');
    }
}
