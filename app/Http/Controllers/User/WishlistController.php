<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Wishlist;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WishlistController extends Controller
{
    public function index(Request $request): View
    {
        $products = $request->user()
            ->wishlistProducts()
            ->with(['primaryImage', 'category:id,name,slug'])
            ->orderByDesc('wishlists.created_at')
            ->paginate(12);

        $wishlistIds = $products->pluck('id')->all();

        return view('wishlist', compact('products', 'wishlistIds'));
    }

    public function toggle(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
        ]);

        $userId = $request->user()->id;
        $productId = (int) $validated['product_id'];

        $existing = Wishlist::where('user_id', $userId)
            ->where('product_id', $productId)
            ->first();

        if ($existing) {
            $existing->delete();
            $wishlisted = false;
            $message = 'Đã xoá khỏi danh sách yêu thích.';
        } else {
            Wishlist::create([
                'user_id' => $userId,
                'product_id' => $productId,
            ]);
            $wishlisted = true;
            $message = 'Đã thêm vào danh sách yêu thích.';
        }

        return response()->json([
            'success' => true,
            'wishlisted' => $wishlisted,
            'message' => $message,
        ]);
    }
}
