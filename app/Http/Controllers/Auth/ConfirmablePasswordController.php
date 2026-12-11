<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ConfirmPasswordRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ConfirmablePasswordController extends Controller
{
    /**
     * Show the confirm password view.
     */
    public function show(): View
    {
        return view('auth.confirm-password');
    }

    /**
     * Confirm the user's password.
     */
    public function store(ConfirmPasswordRequest $request): RedirectResponse|JsonResponse
    {
        $request->authenticate();

        $request->session()->put('auth.password_confirmed_at', time());

        $redirect = redirect()->intended(route('dashboard', absolute: false))->getTargetUrl();

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Password confirmed.',
                'redirect' => $redirect,
            ]);
        }

        return redirect()->to($redirect);
    }
}
