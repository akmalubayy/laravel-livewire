<?php

namespace App\Repositories\User;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;


class UserRepository implements UserRepositoryInterface
{
    public function indexPage()
    {
        if(request()->ajax())
        {
            $data = User::all();

            return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function($data) {
                return '<div class="dropdown me-1">
                            <button type="button" class="btn btn-sm dropdown-toggle" id="dropdownMenuOffset" data-bs-toggle="dropdown" aria-expanded="false" data-bs-offset="10,20">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                            <ul class="dropdown-menu py-0" aria-labelledby="dropdownMenuOffset" style="">
                                <li><a class="dropdown-item rounded-top" href="'.route('users.edit', $data->id).'">Edit</a></li>
                                <li><a class="dropdown-item delete" data-id='.$data->id.' data-name='.$data->name.' href="javascript:void(0);">Delete</a></li>
                            </ul>
                        </div>';
            })
            ->addColumn('role', function($data) {
                return $data->roles->implode('name') ?? '-';
            })
            ->rawColumns(['action','role'])
            ->make(true);
        }

        $roles = Role::all();
        $users = User::paginate(10);

        $dataParse = [
            'roles',
            'users'
        ];

        return view('pages.user.index', compact($dataParse));
    }

    public function storeData($request, $data)
    {

        // dd($data);

        $input = array_merge($data, $request->except('roles','permissions'), [
            'password' => bcrypt($request->password),
        ]);


        DB::transaction(function () use ($request, $input) {
            if($user = User::create($input)) {
                $this->syncPermissions($request, $user);
            }
        });

        return redirect()->route('users.index')->with('sukses','Berhasil menambahkan User');
    }

    private function syncPermissions(Request $request, $user)
    {
        // Get the submitted roles
        $roles = $request->get('roles', []);
        $permissions = $request->get('permissions', []);

        // Get The roles
        $roles = Role::find($roles);

        // check for current role change
        if(!$user->hasAllRoles($roles)) {
            // reset all direct permissions for user
            $user->permissions()->sync([]);
        } else {
            // handle permissions
            $user->syncPermissions($permissions);
        }

        $user->syncRoles($roles);

        return $user;
    }

    public function editPage($id)
    {
        $user = User::find($id);
        $roles = Role::all();
        $permissions = Permission::all('name', 'id');

        return view('pages.user.edit', compact('user', 'roles', 'permissions'));
    }

    public function updateData($request, $id)
    {
        // Get the user
        $user = User::findOrFail($id);

        DB::transaction(function () use ($request, $user) {
            // update user
            $user->fill($request->except('roles','permissions','password'));


            // check for password change
            if($request->get('password')) {
                $user->password = bcrypt($request->get('password'));
            }

            $this->syncPermissions($request, $user);

            $user->save();
        });


        return redirect()->route('users.index')->with('sukses','User berhasil diupdate');
    }

    public function deleteData($id)
    {
        $user = User::find($id);

        if($user->hasRole('Admin')) {
            return redirect()->back()->with('error','Tidak bisa remove Admin User');
        }

        if($user->delete()) {
            return redirect()->back()->with('sukses','User berhasil dihapus');
        }
    }
}

?>
