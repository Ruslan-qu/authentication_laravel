<?php

namespace App\Http\Controllers\Users;

use App\Actions\User\CreateUserAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\UpdateUserRequest;
use App\Http\Requests\User\ValidStoreUserRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Contracts\View\View;

class UserController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $user = Auth::user();

        //$users = null;
        if (Gate::allows('one-admin-panel')) {
            $users = User::where('registration_index', $user->registration_index)
                ->where('role_id', 1)
                ->get();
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
    public function destroy(User $user, Request $request): RedirectResponse
    {
        if (! Gate::allows('admin-panel')) {
            abort_if($request->user()->isNot($user), 403);
        }

        $user->delete();

        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('register')->with('status', 'Аккаунт успешно удален');
    }
}
