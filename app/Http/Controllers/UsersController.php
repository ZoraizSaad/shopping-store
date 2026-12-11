<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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

    public function destroy(Request $request, User $user): RedirectResponse|JsonResponse
    {
        abort_unless($user->role === User::ROLE_USER, 403);

        $name = $user->name;
        $user->delete();

        $message = $name.' User deleted successfully!';

        if ($request->wantsJson()) {
            return response()->json(['message' => $message]);
        }

        return redirect()
            ->route('users.index')
            ->with('success', $message);
    }
}
