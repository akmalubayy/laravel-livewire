<?php

namespace App\Repositories\Product;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;


class ProductRepository implements ProductRepositoryInterface
{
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
         return Product::select('slug')->where('slug', 'like', $slug.'%')
         ->where('id', '<>', $id)
         ->get();
     }

    // Normal Controller
    public function indexProduct()
    {
        return view('pages.product.index');
    }

    public function editPage($id)
    {
        $product = Product::where('slug',$id)->firstOrFail();

        return view('pages.product.edit', compact(['product']));
    }

    public function updateData($data, $request, $id)
    {
        $product = Product::findOrFail($id);

        $input = array_merge($data, [
            'name' => $data['name'],
            'slug' => $this->createSlug($data['name']),
            'type' => $data['type']
        ]);

        // dd($input);

        $product->update($input);

        return redirect()->route('products.index')->with('sukses','Data Berhasil Diupdate');
    }

    public function deleteData($id)
    {
        $product = Product::findOrFail($id);

        $product->delete();

        return redirect()->back()->with('sukses','Data Berhasil Dihapus');
    }

    // Livewire Controller
    public function productTableRender($orderColumn, $sortOrder, $searchTerm)
    {
        $products = Product::where('name','LIKE','%'.$searchTerm.'%')
        ->orWhere('type','LIKE','%'.$searchTerm.'%')
        ->orderBy($orderColumn, $sortOrder)->paginate(5);

        return view('livewire.product.product-table', compact(['products']));
    }

    public function storeProduct($name, $type)
    {
        Product::create([
            'name' => $name,
            'slug' => Str::slug($name),
            'type' => $type
        ]);

        session()->flash('sukses','Berhasil menambahkan product');
    }

    public function deleteProduct($id)
    {
        $product = Product::findOrFail($id);

        $product->delete();

        session()->flash('sukses','Data Berhasil Dihapus');
    }
}


?>
