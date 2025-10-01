<?php

namespace App\Repositories\Client;

interface ClientRepositoryInterface
{
    // Normal Controller
    public function indexPage();
    public function editPage($id);
    public function updateData($request, $data, $id);
    public function deleteData($id);

    // Livewire Controller
    public function storeRender();
    public function storeClient($name, $user_assigned_id, $organization_id, $email, $phone, $isCreateUser);
    public function clientTableRender($orderColumn, $sortOrder, $searchTerm);
    public function deleteClient($id);
}

?>
