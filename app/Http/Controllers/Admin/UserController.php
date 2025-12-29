<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UserController extends Controller
{

    /**
     * Display list of users with filters.
     */

    public function index(Request $request): View
    {
        $users = User::query()
            ->when($request->filled('search'), function ($query) use ($request) {

                $search = $request->input('search');
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%")
                      ->orWhere('username', 'LIKE', "%{$search}%")
                      ->orWhere('email', 'LIKE', "%{$search}%");
                });

            })
            ->when($request->filled('role'), function ($query) use ($request) {
                $query->where('role', $request->input('role'));
            })
            ->latest()
            ->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    /**
     * Update user role.
     */

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        if ($request->user()->cannot('manage-user', $user)) {
            abort(403, trans('messages.unauthorized-action'));
        }

        if ($request->user()->id === $user->id) {
            return back()->with('error', trans('messages.cannot-change-own-role'));
        }

        $validated = $request->validate([
            'role' => ['required', 'string', 'in:Admin,Student'],
        ]);

        $user->update(['role' => $validated['role']]);

        return back()->with('success', trans('messages.user-role-updated', [
            'name' => $user->name,
            'role' => $validated['role']
        ]));
    }

    /**
     * Toggle user ban status.
     */

    public function toggleBan(Request $request, User $user): RedirectResponse
    {
        if ($request->user()->cannot('manage-user', $user)) {
            abort(403, trans('messages.unauthorized-action'));
        }

        if ($request->user()->id === $user->id) {
            return back()->with('error', trans('messages.cannot-ban-yourself'));
        }

        $user->update([
            'banned_at' => $user->isBanned() ? null : now()
        ]);

        $message = $user->isBanned() 
            ? 'messages.user-banned' 
            : 'messages.user-unbanned';

        return back()->with('success', trans($message, ['name' => $user->name]));
    }

}