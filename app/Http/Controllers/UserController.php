<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->get();

        return view('users.index', compact('users'));
    }

    public function updateRole(Request $request, $id)
    {
        $request->validate([
            'role' => 'required'
        ]);

        $user = User::findOrFail($id);

        if ($user->id == Auth::id() && $request->role !== 'Admin') {
            return back()->with(
                'error',
                'You cannot remove your own admin role.'
            );
        }

        $user->update([
            'role' => $request->role
        ]);
        
        return back()->with('success', 'Role updated successfully.');
    }


}
