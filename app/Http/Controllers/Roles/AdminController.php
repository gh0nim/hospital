<?php

namespace App\Http\Controllers\Roles;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\http\Requests\Roles\StoreAdminRequest;
use App\http\Requests\Roles\UpdateAdminRequest;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AdminController extends Controller
{
    /**
     * Instantiate a new UserController instance.
     */
    public function __construct()
    {
        // $this->middleware('auth');
        // $this->middleware('permission:create-admin|edit-admin|delete-admin', ['only' => ['index', 'show']]);
        // $this->middleware('permission:create-admin', ['only' => ['create', 'store']]);
        // $this->middleware('permission:edit-admin', ['only' => ['edit', 'update']]);
        // $this->middleware('permission:delete-admin', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('roles.home', [
            'users' => Admin::latest('id')->paginate(4),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('roles.admins.create', [
            'roles' => Role::pluck('name')->all()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAdminRequest $request)
    {
        $input = $request->all();
        $input['password'] = Hash::make($request->password);

        $user = Admin::create($input);
        $user->assignRole($request->roles);

        return redirect()->route('roles_home')
            ->with('New user is added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Admin $user)
    {
        return redirect()->route('roles_home');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Admin $user)
    {
        // Check Only Super Admin can update his own Profile
        if ($user->hasRole('Super Admin')) {
            if ($user->id != auth()->user()->id) {
                abort(403, 'USER DOES NOT HAVE THE RIGHT PERMISSIONS');
            }
        }

        return view('roles.admins.edit', [
            'user' => $user,
            'roles' => Role::pluck('name')->all(),
            'userRoles' => $user->roles->pluck('name')->all()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAdminRequest $request, Admin $user)
    {
        $input = $request->all();

        if (!empty($request->password)) {
            $input['password'] = Hash::make($request->password);
        } else {
            $input = $request->except('password');
        }

        $user->update($input);

        $user->syncRoles($request->roles);

        return redirect()->route('roles_home')
            ->with('User is updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Admin $user)
    {
        // About if user is Super Admin or User ID belongs to Auth User
        if ($user->hasRole('Super Admin') || $user->id == auth()->user()->id) {
            abort(403, 'USER DOES NOT HAVE THE RIGHT PERMISSIONS');
        }

        $user->syncRoles([]);
        $user->delete();
        return redirect()->route('roles_home')
            ->with('User is deleted successfully.');
    }
}
