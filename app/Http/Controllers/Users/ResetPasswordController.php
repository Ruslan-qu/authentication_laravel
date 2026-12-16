<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\ValidPasswordResetRequest;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class ResetPasswordController extends Controller
{
    /**
     * Display password reset request form.
     */
    public function passwordRequest(): View
    {

        return view('user.forgot-password');
    }

    /**
     * Send password reset link.
     */
    public function passwordEmail(Request $request): RedirectResponse
    {

        $request->validate(['email' => 'required|string|email']);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        return $status === Password::ResetLinkSent
            ? back()->with(['status' => __($status)])
            : back()->withErrors(['email' => __($status)]);
    }

    /**
     * Display password reset form.
     */
    public function passwordReset(string $token): View
    {

        return view('user.reset-password', ['token' => $token]);
    }


    /**
     * Update password.
     */
    public function passwordUpdate(
        ValidPasswordResetRequest $validPasswordResetRequest
    ): RedirectResponse {

        $status = Password::reset(
            $validPasswordResetRequest->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => $password
                ])->setRememberToken(Str::random(60));

                $user->save();

                event(new PasswordReset($user));
            }
        );

        return $status === Password::PasswordReset
            ? redirect()->route('login')->with('status', __($status))
            : back()->withErrors(['email' => [__($status)]]);
    }
}
