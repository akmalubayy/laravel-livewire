<?php

use Illuminate\Support\Facades\Auth;

function isLinkActive($nameRoute)
{
    $active = request()->routeIs($nameRoute) ? 'active' : '';

    return $active;
}

function isMenuShow($nameRoute)
{
    $active = request()->routeIs($nameRoute) ? 'show' : '';

    return $active;
}

function isAdmin()
{
    $str = 'admin';
    $capitalize = ucwords($str);

    $admin = Auth::user()->roles->implode('name') == $capitalize;
    // $admin = Auth::user()->roles->implode('name');

    return $admin;
}

?>
