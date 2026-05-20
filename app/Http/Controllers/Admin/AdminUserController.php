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
        $totalAdmins = User::count();
        $superAdmins = User::where('role', 'super_admin')->count();
        $branchAdmins = User::where('role', '!=', 'super_admin')->count();

        $admins = User::latest()
            ->paginate(20)
            ->withQueryString();

        return view(
            'admin.users.index',
            compact(
                'admins',
                'totalAdmins',
                'superAdmins',
                'branchAdmins'
            )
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

        logActivity(
            'Admin Created',
            'Created admin: ' . $request->name
        );

        return response()->json([
            'success' => true,
            'message' => 'Admin created successfully'
        ]);
    }

    public function update(Request $request, $id)
    {
        $admin = User::findOrFail($id);

        $data = [

            'name' =>
                $request->name,

            'email' =>
                $request->email,

            'role' =>
                $request->role,
        ];

        if (
            $request->filled('password')
        ) {
            $data['password'] = Hash::make(
                $request->password
            );
        }

        $admin->update($data);

        logActivity(
            'Admin Updated',
            'Updated admin: ' . $admin->name
        );

        return back()->with(

            'success',

            'Admin updated successfully'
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
