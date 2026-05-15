<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\User;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Hash;

class AdminUserController extends Controller
{
    /**
     * LIST ADMINS
     */

    public function index()
    {
        $admins = User::latest()->get();

        return view(
            'admin.users.index',
            compact('admins')
        );
    }

    /**
     * CREATE FORM
     */

    public function create()
    {
        return view(
            'admin.users.create'
        );
    }

    /**
     * STORE ADMIN
     */

    public function store(Request $request)
    {
        User::create([

            'name' =>
                $request->name,

            'email' =>
                $request->email,

            'password' =>
                Hash::make(
                    $request->password
                ),

            'role' =>
                $request->role,
        ]);

        return redirect(
            '/admin/users'
        )->with(

            'success',

            'Admin created successfully'
        );
    }

    /**
     * DELETE ADMIN
     */

    public function delete($id)
    {
        $admin = User::findOrFail($id);

        $admin->delete();

        return back()->with(

            'success',

            'Admin deleted successfully'
        );
    }
}