<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UsersController extends Controller
{
    // fetch and display
    public function index(): View
    {
        $users = User::query()
            ->where('role', User::ROLE_USER)
            ->latest()
            ->paginate(10);

        return view('users.index', compact('users'));
    }

    public function destroy(User $user): RedirectResponse
    {
        abort_unless($user->role === User::ROLE_USER, 403);

        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', $user->name.' User deleted successfully!');
    }
}
