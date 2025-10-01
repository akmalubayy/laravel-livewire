<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use \Spatie\Permission\Models\Permission as SpatiePermissionModel;

class Permission extends SpatiePermissionModel
{
    use HasFactory;

    public static function defaultPermissions()
    {
        return [
            'view_users',
            'add_users',
            'edit_users',
            'delete_users',

            'view_roles',
            'add_roles',
            'edit_roles',
            'delete_roles',

            'view_permissions',
            'add_permissions',
            'edit_permissions',
            'delete_permissions',

            'view_organizations',
            'add_organizations',
            'edit_organizations',
            'delete_organizations',

            'view_clients',
            'add_clients',
            'edit_clients',
            'delete_clients',

            'view_orders',
            'add_orders',
            'edit_orders',
            'delete_orders',

            'view_products',
            'add_products',
            'edit_products',
            'delete_products',

        ];
    }
}
