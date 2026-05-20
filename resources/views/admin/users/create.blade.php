@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    <!-- HEADER -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h1>

            Create Admin

        </h1>

        <a href="/admin/users"
           class="btn btn-secondary">

            Back

        </a>

    </div>

    <!-- FORM -->

    <div class="card shadow border-0">

        <div class="card-body">

            <form method="POST"
                  action="/admin/users/store">

                @csrf

                <!-- NAME -->

                <div class="mb-3">

                    <label class="form-label">

                        Full Name

                    </label>

                    <input type="text"
                           name="name"
                           class="form-control"
                           required>

                </div>

                <!-- EMAIL -->

                <div class="mb-3">

                    <label class="form-label">

                        Email Address

                    </label>

                    <input type="email"
                           name="email"
                           class="form-control"
                           required>

                </div>

                <!-- PASSWORD -->

                <div class="mb-3">

                    <label class="form-label">

                        Password

                    </label>

                    <input type="password"
                           name="password"
                           class="form-control"
                           required>

                </div>

                <!-- ROLE -->

                <div class="mb-3">

                    <label class="form-label">

                        Role

                    </label>

                    <select name="role"
                            class="form-control">

                        <option value="staff">

                            Staff

                        </option>

                        <option value="super_admin">

                            Super Admin

                        </option>

                    </select>

                </div>

                <!-- BUTTON -->

                <button class="btn btn-primary rounded-3">

                    Create Admin

                </button>

            </form>

        </div>

    </div>

</div>

@endsection