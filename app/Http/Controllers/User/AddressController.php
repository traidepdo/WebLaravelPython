<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UserAddress;
use Illuminate\Support\Facades\DB;

class AddressController extends Controller
{
    public function index(Request $request)
    {
        $addresses = $request->user()->addresses()->get();

        if ($request->expectsJson()) {
            return response()->json([
                'addresses' => $addresses,
            ]);
        }

        return view('addresses', compact('addresses'));
    }

    // Thêm địa chỉ mới (dùng cho cả trang /addresses và modal thêm nhanh ở /cart)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'recipient_name'  => ['required', 'string', 'max:255'],
            'recipient_phone' => ['required', 'string', 'max:20'],
            'province'        => ['required', 'string', 'max:255'],
            'district'        => ['required', 'string', 'max:255'],
            'ward'            => ['required', 'string', 'max:255'],
            'street_address'  => ['required', 'string', 'max:255'],
            'is_default'      => ['nullable', 'boolean'],
        ]);

        $user = $request->user();
        $isDefault = $request->boolean('is_default');

        // Nếu user chưa có địa chỉ nào thì địa chỉ đầu tiên tự động làm mặc định
        if (!$user->addresses()->exists()) {
            $isDefault = true;
        }

        $address = DB::transaction(function () use ($user, $validated, $isDefault) {
            if ($isDefault) {
                $user->addresses()->update(['is_default' => false]);
            }

            return $user->addresses()->create([
                ...$validated,
                'is_default' => $isDefault,
            ]);
        });

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Đã thêm địa chỉ giao hàng mới.',
                'address' => $address,
            ], 201);
        }

        return back()->with('success', 'Đã thêm địa chỉ giao hàng mới.');
    }

    // Cập nhật địa chỉ
    public function update(Request $request, UserAddress $address)
    {
        abort_if($address->user_id !== $request->user()->id, 403);

        $validated = $request->validate([
            'recipient_name'  => ['required', 'string', 'max:255'],
            'recipient_phone' => ['required', 'string', 'max:20'],
            'province'        => ['required', 'string', 'max:255'],
            'district'        => ['required', 'string', 'max:255'],
            'ward'            => ['required', 'string', 'max:255'],
            'street_address'  => ['required', 'string', 'max:255'],
            'is_default'      => ['nullable', 'boolean'],
        ]);

        $isDefault = $request->boolean('is_default');

        DB::transaction(function () use ($request, $address, $validated, $isDefault) {
            if ($isDefault) {
                $request->user()->addresses()
                    ->where('id', '!=', $address->id)
                    ->update(['is_default' => false]);
            }

            $address->update([
                ...$validated,
                'is_default' => $isDefault || $address->is_default,
            ]);
        });

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Đã cập nhật địa chỉ.',
                'address' => $address->fresh(),
            ]);
        }

        return back()->with('success', 'Đã cập nhật địa chỉ.');
    }

    // Đặt làm địa chỉ mặc định
    public function setDefault(Request $request, UserAddress $address)
    {
        abort_if($address->user_id !== $request->user()->id, 403);

        DB::transaction(function () use ($request, $address) {
            $request->user()->addresses()->update(['is_default' => false]);
            $address->update(['is_default' => true]);
        });

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Đã đặt làm địa chỉ mặc định.',
            ]);
        }

        return back()->with('success', 'Đã đặt làm địa chỉ mặc định.');
    }

    // Xóa địa chỉ
    public function destroy(Request $request, UserAddress $address)
    {
        abort_if($address->user_id !== $request->user()->id, 403);

        $wasDefault = $address->is_default;
        $address->delete();

        // Nếu xóa trúng địa chỉ mặc định thì chọn địa chỉ mới nhất còn lại làm mặc định
        if ($wasDefault) {
            $latest = $request->user()->addresses()->latest()->first();
            if ($latest) {
                $latest->update(['is_default' => true]);
            }
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Đã xóa địa chỉ.',
            ]);
        }

        return back()->with('success', 'Đã xóa địa chỉ.');
    }
}
