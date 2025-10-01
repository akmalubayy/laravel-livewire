<?php

namespace App\Repositories\Role;

interface RoleRepositoryInterface
{
    public function indexPage();
    public function storeRole($request);
    public function updateRolePermission($request, $role);
    public function deleteRole($request, $id);
}

?>
