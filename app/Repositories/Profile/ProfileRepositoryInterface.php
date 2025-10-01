<?php

namespace App\Repositories\Profile;

interface ProfileRepositoryInterface
{
    public function profileUser();
    public function updatePassword($request, $data, $id);
    public function avatarUpdate($request, $data);
}

?>
