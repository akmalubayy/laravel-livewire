<?php

namespace App\Repositories\Client;

use App\Events\ClientWasCreated;
use Illuminate\Support\Str;

use App\Models\Client;
use App\Models\Organization;
use App\Models\Role;
use App\Models\User;

class ClientRepository implements ClientRepositoryInterface
{
    CONST CREATE_CLIENT = 'create';
    CONST EDIT_CLIENT = 'edit';
    CONST DELETE_CLIENT = 'delete';

    // Normal Controller
    public function indexPage()
    {
        return view('pages.client.index');
    }

    public function editPage($id)
    {
        $client = Client::with(['organization'])
        ->where('slug', $id)
        ->firstOrFail();

        $organizations = Organization::with(['client'])->get();

        return view('pages.client.edit', compact(['client','organizations']));
    }

    public function updateData($request, $data, $id)
    {
        $client = Client::with(['organization'])->findOrFail($id);

        $input = array_merge($data, [
            'organization_id' => $request->organization_id,
            'phone' => $request->phone,
        ]);

        $client->update($input);

        return redirect()->route('clients.index')->with('sukses','Data Berhasil Diupdate');
    }

    public function deleteData($id)
    {
        $client = Client::findOrFail($id);

        $client->delete();

        return redirect()->back()->with('sukses','Data Berhasil Dihapus');
    }

    // Create Slug function checked
    public function createSlug($title, $id = 0)
    {
        $slug = Str::slug($title);
        $allSlugs = $this->getRelatedSlugs($slug, $id);
        if (! $allSlugs->contains('slug', $slug)){
            return $slug;
        }

        $i = 2;
        $is_contain = true;
        do {
            $newSlug = $slug . '-' . $i;
            if (!$allSlugs->contains('slug', $newSlug)) {
                $is_contain = false;
                return $newSlug;
            }
            $i++;
        } while ($is_contain);
    }


    protected function getRelatedSlugs($slug, $id = 0)
    {
        return Client::select('slug')->where('slug', 'like', $slug.'%')
        ->where('id', '<>', $id)
        ->get();
    }


    // Livewire Controller
    public function storeRender()
    {
        $organizations = Organization::all();

        $users = User::with(['client'])->get();

        return view('livewire.client.client-store', compact([
            'organizations',
            'users'
        ]));
    }

    public function storeClient($name, $user_assigned_id, $organization_id, $email, $phone, $isCreateUser)
    {
        if($isCreateUser == true) {
            $user = User::create([
                'name' => $name,
                'email' => $email,
                'password' => bcrypt('password'),
            ]);

            $roles = Role::where('id', 2)->firstOrFail();

            $user->syncRoles($roles);

           $client = Client::create([
                'user_assigned_id' => $user->id,
                'organization_id' => $organization_id,
                'slug' => $this->createSlug($name),
                'phone' => $phone
            ]);

            event(new ClientWasCreated($client, self::CREATE_CLIENT));
        } else {
            $client = Client::create([
                'user_assigned_id' => $user_assigned_id,
                'organization_id' => $organization_id,
                'slug' => $this->createSlug($name),
                'phone' => $phone
            ]);

            event(new ClientWasCreated($client, self::CREATE_CLIENT));
        }

        session()->flash('sukses','Data Berhasil Dibuat');
        // redirect()->back()->with('sukses','Data berhasil dibuat');
    }

    public function clientTableRender($orderColumn, $sortOrder, $searchTerm)
    {
        $clients = Client::with(['organization'])
        ->orWhere('phone','LIKE', '%'.$searchTerm.'%')
        ->orWhereHas('organization', function($query) use ($searchTerm) {
            $query->where('name','LIKE', '%'.$searchTerm.'%');
        })
        ->orderBy($orderColumn, $sortOrder)
        ->paginate(5);

        return view('livewire.client.client-table', compact(['clients']));
    }

    public function deleteClient($id)
    {
        $client = Client::with(['organization','order'])
        ->findOrFail($id);

        $client->delete();

        session()->flash('sukses','Data Berhasil Dihapus');
        // redirect()->back()->with('sukses','Data berhasil dibuat');
    }
}

?>
