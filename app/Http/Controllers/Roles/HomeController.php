<?php

namespace App\Http\Controllers\Roles;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class HomeController extends Controller
{
    // public function __construct(){

    // }
    public function home()
    {
        $roles = Role::all();
        $admins = Admin::all();
        return view('roles.home',compact('roles','admins'));
    }
}
