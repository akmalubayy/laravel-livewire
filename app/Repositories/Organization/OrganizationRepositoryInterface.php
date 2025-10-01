<?php

namespace App\Repositories\Organization;

interface OrganizationRepositoryInterface
{
    // Normal Controller
    public function indexPage();
    public function editPage($id);
    public function updateData($request, $data, $id);
    public function deleteData($id);

    // Livewire Controller
    public function organizationTableRender($orderColumn, $sortOrder, $searchTerm);
    public function organizationCreateFormRender();
    public function storeOrganization($name, $address, $category);
    public function deleteOrganization($id);
}


?>
