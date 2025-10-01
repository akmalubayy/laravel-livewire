<?php

namespace App\Repositories\Organization;

use Illuminate\Support\Str;
use App\Models\Organization;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class OrganizationRepository implements OrganizationRepositoryInterface
{
    //Normal Controller
    public function indexPage()
    {
        if(request()->ajax()) {
            $data = Organization::all();

            return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function($data) {
                return '<div class="dropdown me-1">
                            <button type="button" class="btn btn-sm dropdown-toggle" id="dropdownMenuOffset" data-bs-toggle="dropdown" aria-expanded="false" data-bs-offset="10,20">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                            <ul class="dropdown-menu py-0" aria-labelledby="dropdownMenuOffset" style="">
                                <li><a class="dropdown-item rounded-top" href="javascript:void(0);">Edit</a></li>
                                <li><a class="dropdown-item delete" data-id='.$data->id.' data-name='.$data->name.' href="javascript:void(0);">Delete</a></li>
                            </ul>
                        </div>';
            })
            ->rawColumns(['action'])
            ->make(true);
        }

        return view('pages.organization.index');
    }

    public function editPage($id)
    {
        $organization = Organization::where('slug', $id)->firstOrFail();

        return view('pages.organization.edit', compact(['organization']));
    }

    public function updateData($request, $data, $id)
    {
        $organization = Organization::findOrFail($id);

        $validator = Validator::make($data, [
            'name' => 'required|string|min:3',
            'address' => 'required|string|min:5',
            'category' => 'required|string|min:2'
        ]);

        if($validator->fails())
        {
            return redirect()->back()->with('error', $validator->errors()->first());
        }

        $input = array_merge($data, [
            'name' => $request->name,
            'slug' => $this->createSlug($request->name),
            'address' => $request->address,
            'category' => $request->category,
        ]);

        $organization->update($input);

        return redirect()->route('organizations.index')->with('sukses','Data Berhasil Diupdate');
    }

    public function deleteData($id)
    {
        $organization = Organization::findOrFail($id);

        $organization->delete();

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
        return Organization::select('slug')->where('slug', 'like', $slug.'%')
        ->where('id', '<>', $id)
        ->get();
    }

    // Livewire Controller
    public function organizationTableRender($orderColumn, $sortOrder, $searchTerm)
    {
        // $organizations = Organization::orderBy('created_at','DESC')->get();
        $organizations = Organization::where('name','LIKE','%'.$searchTerm.'%')
        ->orWhere('category','LIKE','%'.$searchTerm.'%')
        ->orWhere('address','LIKE','%'.$searchTerm.'%')
        ->orderBy($orderColumn, $sortOrder)->paginate(5);

        return view('livewire.organization.organization-table', [
            'organizations' => $organizations,
        ]);
    }

    public function organizationCreateFormRender()
    {
        return view('livewire.organization.organization-create');
    }

    public function storeOrganization($name, $address, $category)
    {
        Organization::create([
            'name' => $name,
            'slug' => Str::slug($name),
            'address' => $address,
            'category' => $category,
        ]);

        session()->flash('sukses','Data Berhasil Dibuat');
    }

    public function deleteOrganization($id)
    {
        $organization = Organization::findOrFail($id);

        $organization->delete();

        session()->flash('sukses','Data Berhasil Dihapus');
    }
}

?>
