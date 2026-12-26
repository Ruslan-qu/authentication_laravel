<?php

namespace App\Http\Controllers\Users;

use App\Actions\User\LogoutUserAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\ValidAuthorizationUserRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AuthorizationController extends Controller
{

    /**
     * Display login form.
     */
    public function login()
    {
        return view('user.login');
    }

    /**
     * Authorization user.
     */
    public function authorizationUser(ValidAuthorizationUserRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        return redirect()->route('user.dashboard');
    }

    /**
     * Log user out.
     */
    public function logout(
        Request $request,
        LogoutUserAction $logoutUserAction
    ): RedirectResponse {

        $logoutUserAction->execute($request);

        return redirect()->route('login');
    }
}
