<?php

namespace App\Http\Controllers\Roles;

use App\Http\Controllers\Controller;
use App\Http\Requests\Role\StoreRoleRequest;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (! Gate::allows('admin-panel')) {
            abort(403);
        }
        $role = Role::whereNot('id', 3)->get();

        return view('role.index', ['roles' => $role]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('role.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRoleRequest $request)
    {
        if (! Gate::allows('admin-panel')) {
            abort(403);
        } 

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
    public function edit(Role $role, Request $request)
    {
        $role = Role::where('id', $role->id)->whereNot('id', 3)->first();
        if ($role == null) {
           abort(404);
        }
       
        if (! Gate::allows('admin-panel')) {
            abort(403);
        }

        return view('role.edit', [
            'role' => $role // При изменение количества роллей измените edit.blade и AppServiceProvider.    
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
