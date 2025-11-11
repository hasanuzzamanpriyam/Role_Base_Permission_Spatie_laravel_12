<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $permissions = Permission::all();
        return view('dashboard.permission.index', compact('permissions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.permission.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name',
        ]);

        Permission::create($request->all());

        return redirect()->route('permissions')->with('success', 'Permission created successfully.');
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
    public function edit(string $id)
    {
        $permission = Permission::find($id);
        return view('dashboard.permission.edit', compact('permission'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:255' . $id,
        ]);

        $permission = Permission::find($id);
        $permission->update($request->all());

        return redirect()->route('permissions')->with('success', 'Permission updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $permission = Permission::find($id);
        $permission->roles()->detach();
        $permission->delete();
        return redirect()->route('permissions')->with('success', 'Permission deleted successfully.');
    }

    public function rolePermissions()
    {
        $permissions = Permission::all();
        $roles = Role::all();
        return view('dashboard.permission.role-permission', compact('permissions', 'roles'));
    }

    public function syncRolePermissions(Request $request)
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $roles = Role::all();

        foreach ($roles as $role) {
            if ($request->has('roles') && isset($request->roles[$role->name])) {
                $role->syncPermissions($request->roles[$role->name]['permissions']);
            } else {
                $role->syncPermissions([]);
            }
        }

        return redirect()->route('role.permissions')->with('success', 'Role permissions synced successfully.');
    }
}
