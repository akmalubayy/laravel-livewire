<?php

namespace App\Repositories\Role;

use App\Models\Permission;
use App\Models\Role;

class RoleRepository implements RoleRepositoryInterface
{
    public function indexPage()
    {
        $roles = Role::all();
        $permissions = Permission::all();

        return view('pages.role.index', compact('roles', 'permissions'));
    }

    public function storeRole($request)
    {
        Role::create($request->only('name'));

        return redirect()->back()->with('sukses','Role Baru Berhasil Ditambah');
    }

    public function updateRolePermission($request, $role)
    {
        if($role->name == 'ADMIN') {
            $role->syncPermissions(Permission::all());

            return redirect()->back()->with('sukses','Permission Berhasil Ditambahkan');
        }

        $permission = $request->get('permissions', []);

        $role->syncPermissions($permission);

        return redirect()->back()->with('sukses','Permission Berhasil Ditambahkan');
    }

    public function deleteRole($request, $id)
    {
        $data = Role::findOrFail($id);

        $data->delete();

        return redirect()->back()->with('sukses','Role Berhasil Dihapus');
    }
}

?>
