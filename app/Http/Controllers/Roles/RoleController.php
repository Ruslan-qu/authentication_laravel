<?php

namespace App\Http\Controllers\Roles;

use App\Http\Controllers\Controller;
use App\Http\Requests\Role\DestroyRoleRequest;
use App\Http\Requests\Role\StoreRoleRequest;
use App\Http\Requests\Role\UpdateRoleRequest;
use App\Models\Role;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $role = Role::whereNot('id', 3)->get();

        return view('role.index', ['roles' => $role]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('role.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRoleRequest $request): RedirectResponse
    {

        Role::create([
            'name' => $request->name,
        ]);

        return redirect()->route('roles')->with('status', 'Роль создана.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Role $role): View
    {

        abort_if($role->id === 3, 404);

        return view('role.edit', [
            'role' => $role // При изменение количества роллей измените edit.blade и AppServiceProvider.    
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRoleRequest $request, Role $role): RedirectResponse
    {

        $role->save();

        return back()->with('status', 'Данные обновлены успешно.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DestroyRoleRequest $request, Role $role): RedirectResponse
    {

        $role->delete();

        return redirect()->route('roles')->with('status', 'Роль успешно удален');
    }
}
