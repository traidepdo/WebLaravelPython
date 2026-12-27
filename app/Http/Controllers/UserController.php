<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $roleFilter = trim((string) $request->query('role', 'all'));

        $roles = Role::orderBy('name')->get(['id', 'name']);

        $query = User::query()
            ->with('roles:id,name')
            ->withCount('orders');

        if ($roleFilter !== 'all' && $roleFilter !== '') {
            $query->whereHas('roles', function ($q) use ($roleFilter) {
                $q->where('name', $roleFilter);
            });
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'ilike', '%' . $search . '%')
                    ->orWhere('email', 'ilike', '%' . $search . '%')
                    ->orWhere('phone', 'ilike', '%' . $search . '%');
            });
        }

        $users = $query->latest()->paginate(15)->withQueryString();

        $totalUsers = User::count();
        $totalAdmins = User::whereHas('roles', fn ($q) => $q->where('name', 'admin'))->count();

        return view('admin.users.index', compact(
            'users',
            'roles',
            'search',
            'roleFilter',
            'totalUsers',
            'totalAdmins'
        ));
    }

    public function updateRoles(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'roles' => ['nullable', 'array'],
            'roles.*' => ['integer', 'exists:roles,id'],
        ]);

        $roleIds = array_map('intval', $validated['roles'] ?? []);

        // Tránh admin tự gỡ quyền admin của chính mình
        if ($user->id === $request->user()->id) {
            $adminRoleId = Role::where('name', 'admin')->value('id');
            if ($adminRoleId && !in_array((int) $adminRoleId, $roleIds, true)) {
                return back()->with('error', 'Bạn không thể tự gỡ quyền admin của chính mình.');
            }
        }

        $user->roles()->sync($roleIds);

        return back()->with('success', "Đã cập nhật quyền cho tài khoản {$user->name}.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Bạn không thể tự xoá tài khoản của chính mình.');
        }

        if ($user->orders()->exists()) {
            return back()->with('error', 'Không thể xoá tài khoản đã có đơn hàng.');
        }

        $user->roles()->detach();
        $user->delete();

        return back()->with('success', 'Đã xoá tài khoản người dùng.');
    }
}
