<?php

namespace App\Http\Controllers\Users;

use App\Actions\User\LogoutUserAction;
use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EmailVerificationController extends Controller
{
    /**
     * The Email Verification Notice.
     */
    public function notice(): View
    {
        return view('user.verify-email');
    }

    /**
     * Resending the Verification Email.
     */
    public function send(Request $request): RedirectResponse
    {
        $request->user()->sendEmailVerificationNotification();

        return back()->with('status', 'Ссылка для подтверждения отправлена!');
    }

    /**
     * The Email Verification Handler.
     */
    public function verify(
        EmailVerificationRequest $request,
        LogoutUserAction $logoutUserAction
    ): RedirectResponse {
        $request->fulfill();

        $logoutUserAction->execute($request);

        return redirect()
            ->route('login')
            ->with('status', 'Email подтвержден!');
    }
}
