@extends('layouts.dash')
@section('dashcontent')
    <div class="container-scroller">
        <div class="container-fluid page-body-wrapper">
            @include('roles.temp.mainbar')
            <div class="main-panel">
                <div class="row row-sm">
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-header pb-0">
                                <div style="font-weight: 600;font-size: 30px;" class="d-flex justify-content-center">
                                    {{ 'Welcome Back,   ' . Auth::user()->name }}
                                </div>
                                <p style="font-weight: 500;font-size: 20px;">Admins table</p>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">

                                <table class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Name</th>
                                            <th scope="col">Email</th>
                                            <th scope="col">Permission</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($admins as $admin)
                                            <tr>
                                                <th scope="row">{{ $loop->iteration }}</th>
                                                <td>{{ $admin->name }}</td>
                                                <td>{{ $admin->email }}</td>
                                                <td>
                                                    <ul>
                                                        @forelse ($admin->getRoleNames() as $role)
                                                            <li>{{ $role }}</li>
                                                        @empty
                                                        @endforelse
                                                    </ul>
                                                </td>
                                                <td>
                                                    <form action="{{ route('admins.destroy', $admin->id) }}" method="post">
                                                        @csrf
                                                        @method('DELETE')

                                                        @if (in_array('Super Admin', $admin->getRoleNames()->toArray() ?? []))
                                                            @if (Auth::user()->hasRole('Super Admin'))
                                                                <a href="{{ route('admins.edit', $admin->id) }}"
                                                                    class="btn btn-primary btn-sm"><i class="bi bi-pencil-square"></i>
                                                                    Edit</a>
                                                            @endif
                                                        @else
                                                            @can('edit-admin')
                                                                <a href="{{ route('admins.edit', $admin->id) }}"
                                                                    class="btn btn-primary btn-sm"><i class="bi bi-pencil-square"></i>
                                                                    Edit</a>
                                                            @endcan

                                                            @can('delete-admin')
                                                                @if (Auth::user()->id != $admin->id)
                                                                    <button type="submit" class="btn btn-danger btn-sm"
                                                                        onclick="return confirm('Do you want to delete this admin?');"><i
                                                                            class="bi bi-trash"></i> Delete</button>
                                                                @endif
                                                            @endcan
                                                        @endif

                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <td colspan="5">
                                                <span class="text-danger">
                                                    <strong>No admin Found!</strong>
                                                </span>
                                            </td>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <p style="font-weight: 500;font-size: 20px;">Roles table</p>

                                <table class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col" style="max-width:100px;">Role Name</th>
                                            <th scope="col">Permissions</th>
                                            <th scope="col" style="width: 250px;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($roles as $role)
                                            <tr>
                                                <th scope="row">{{ $loop->iteration }}</th>
                                                <td>{{ $role->name }}</td>
                                                <td>
                                                    <ul>
                                                        @forelse ($role->permissions as $permission)
                                                            <li>{{ $permission->name }}</li>
                                                        @empty
                                                        @endforelse
                                                    </ul>
                                                </td>
                                                <td>
                                                    <form action="{{ route('roles.destroy', $role->id) }}" method="post">
                                                        @csrf
                                                        @method('DELETE')

                                                        @if ($role->name = 'Super Admin')
                                                            @can('edit-role')
                                                                <a href="{{ route('roles.edit', $role->id) }}"
                                                                    class="btn btn-primary btn-sm">
                                                                    <i class="bi bi-pencil-square"></i> Edit</a>
                                                            @endcan


                                                            @can('delete-role')
                                                                @if ($role->name = Auth::user()->hasRole($role->name))
                                                                    <button type="submit" class="btn btn-danger btn-sm"
                                                                        onclick="return confirm('Do you want to delete this role?');"><i
                                                                            class="bi bi-trash"></i> Delete</button>
                                                                @endif
                                                            @endcan
                                                        @endif

                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <td colspan="3">
                                                <span class="text-danger">
                                                    <strong>No Role Found!</strong>
                                                </span>
                                            </td>
                                        @endforelse
                                    </tbody>
                                </table>

                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
@endsection