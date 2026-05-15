@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    <!-- HEADER -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h1>

            Admin Management

        </h1>

        <a href="/admin/users/create"
           class="btn btn-primary">

            Add Admin

        </a>

    </div>

    <!-- SUCCESS -->

    @if(session('success'))

    <div class="alert alert-success">

        {{ session('success') }}

    </div>

    @endif

    <!-- TABLE -->

    <div class="card shadow border-0">

        <div class="card-body">

            <table class="table table-hover">

                <thead>

                    <tr>

                        <th>#</th>

                        <th>Name</th>

                        <th>Email</th>

                        <th>Role</th>

                        <th>Created</th>

                        <th>Actions</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($admins as $index => $admin)

                    <tr>

                        <!-- NUMBER -->

                        <td>

                            {{ $index + 1 }}

                        </td>

                        <!-- NAME -->

                        <td>

                            {{ $admin->name }}

                        </td>

                        <!-- EMAIL -->

                        <td>

                            {{ $admin->email }}

                        </td>

                        <!-- ROLE -->

                        <td>

                            @if($admin->role == 'super_admin')

                                <span class="badge bg-danger">

                                    Super Admin

                                </span>

                            @else

                                <span class="badge bg-primary">

                                    Staff

                                </span>

                            @endif

                        </td>

                        <!-- CREATED -->

                        <td>

                            {{ $admin->created_at }}

                        </td>

                        <!-- ACTIONS -->

                        <td>

                            @if(auth()->id() != $admin->id)

                            <a href="/admin/users/delete/{{ $admin->id }}"
                               class="btn btn-sm btn-danger">

                                Delete

                            </a>

                            @else

                            <span class="badge bg-secondary">

                                Current User

                            </span>

                            @endif

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="6"
                            class="text-center">

                            No admins found

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection