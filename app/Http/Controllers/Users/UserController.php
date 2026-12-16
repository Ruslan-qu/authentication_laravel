<?php

namespace App\Http\Controllers\Users;

use App\Actions\User\CreateUserAction;
use App\Actions\User\LogoutUserAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\UpdateUserRequest;
use App\Http\Requests\User\ValidStoreUserRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class UserController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $user = Auth::user();

        $users = null;
        if (Gate::allows('one-admin-panel')) {
            $users = User::where('registration_index', $user->registration_index)
                ->get();
        }

        if (Gate::allows('boss-panel')) {
            $users = User::whereNot('role_id', 3)->orderBy('registration_index')->get();
        }

        //dd($users);

        return view('user.index', ['users' => $users]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('user.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(
        ValidStoreUserRequest $request,
        CreateUserAction $createUserAction
    ): RedirectResponse {

        $user = $createUserAction->execute($request->validated());

        event(new Registered($user));

        Auth::login($user);

        return redirect()->route('verification.notice');
    }

    /**
     * Display the specified resource.
     */
    public function show(): View
    {
        return view('user.dashboard', ['user' => Auth::user()]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, User $user): View
    {
        if (! Gate::allows('admin-panel')) {
            abort_if($request->user()->isNot($user), 403);
        }

        return view('user.edit', [
            'user' => $user,
            'roles' => Role::all() // При изменение количества роллей измените edit.blade и AppServiceProvider.
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        UpdateUserRequest $request,
        User $user,
    ): RedirectResponse {

        $request->user()->save();

        return $user->wasChanged('email')
            ? to_route('verification.notice')
            : back()->with('status', 'Данные обновлены успешно.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(
        User $user,
        Request $request,
        LogoutUserAction $logoutUserAction
    ): RedirectResponse {
        if (! Gate::allows('admin-panel')) {
            abort_if($request->user()->isNot($user), 403);
        }

        $user->delete();

        $logoutUserAction->execute($request);

        return redirect()->route('register')->with('status', 'Аккаунт успешно удален');
    }
}
