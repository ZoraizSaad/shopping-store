<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EmailVerificationNotificationController extends Controller
{
    /**
     * Send a new email verification notification.
     */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            $redirect = redirect()->intended(route('dashboard', absolute: false))->getTargetUrl();

            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Email already verified.',
                    'redirect' => $redirect,
                ]);
            }

            return redirect()->to($redirect);
        }

        $request->user()->sendEmailVerificationNotification();

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Verification link sent.',
                'status' => 'verification-link-sent',
            ]);
        }

        return back()->with('status', 'verification-link-sent');
    }
}
