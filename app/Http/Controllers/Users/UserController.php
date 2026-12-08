<?php

namespace App\Http\Controllers\Users;

use App\Actions\User\CreateUserAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Requests\ValidStoreUserRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class UserController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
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
    public function show()
    {
        return view('user.dashboard', ['user' => Auth::user()]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, User $user)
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

        if ($user->role_id == 2) {
            $role_id_сount = User::where('role_id', $request->role_id)
            ->where('registration_index', $user->registration_index)
            ->count();
            
            if ($role_id_сount == 1) {
                return back()->withErrors(['role_id' => 'Невозможно изменить роль: в группе должен быть хотя бы еще один администратор.']);
            }
        }
       

        $request->user()->save();

        return $user->wasChanged('email')
            ? to_route('verification.notice')
            : back()->with('status', 'Данные обновлены успешно.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user, Request $request)
    {
        $user->delete();

        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('register')->with('status', 'Аккаунт успешно удален');
    }
}
