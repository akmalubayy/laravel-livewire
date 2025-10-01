<?php

namespace App\Repositories\User;

interface UserRepositoryInterface
{
    public function indexPage();
    public function storeData($request, $data);
    public function editPage($id);
    public function updateData($request, $id);
    public function deleteData($id);
}

?>
