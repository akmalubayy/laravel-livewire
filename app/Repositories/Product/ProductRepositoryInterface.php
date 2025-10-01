<?php

namespace App\Repositories\Product;

interface ProductRepositoryInterface
{
    // Normal Controller interface
    public function indexProduct();
    public function editPage($id);
    public function updateData($data, $request, $id);
    public function deleteData($id);

    // Livewire controller interface
    public function productTableRender($orderColumn, $sortOrder, $searchTerm);
    public function storeProduct($name, $type);
    public function deleteProduct($id);
}


?>
