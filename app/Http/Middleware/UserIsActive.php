<?php

namespace App\Http\Middleware;

use App\Actions\User\LogoutUserAction;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class UserIsActive
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(
        Request $request,
        Closure $next,
        LogoutUserAction $logoutUserAction
    ): Response {
        if (! Auth::user()->is_active) {

            $logoutUserAction->execute($request);

            return redirect()->route('login')->withErrors([
                'error' => 'Доступ закрыт. Свяжитесь с админом для разблокировки.',
            ]);
        }

        return $next($request);
    }
}
