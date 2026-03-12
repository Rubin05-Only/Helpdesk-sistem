<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    public function index()
    {
        $users = User::with('role')->paginate(10);
        $roles = Role::all();
        return view('admin.users.index', compact('users', 'roles'));
    }

    public function updateRole(Request $request, User $user)
    {
        $request->validate([
            'role_id' => 'required|exists:roles,id',
        ]);

        // Prevent admin from demoting themselves
        if ($user->id === auth()->id() && $user->role_id != $request->role_id) {
            return back()->with('error', 'You cannot change your own role.');
        }

        $user->update(['role_id' => $request->role_id]);
        return back()->with('success', 'User role updated successfully.');
    }

    public function toggleStatus(User $user)
    {
        // Prevent admin from disabling themselves
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot disable your own active status.');
        }

        $user->update(['is_active' => !$user->is_active]);
        
        $status = $user->is_active ? 'activated' : 'deactivated';
        return back()->with('success', "User $status successfully.");
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete yourself.');
        }

        $user->delete();
        return back()->with('success', 'User deleted successfully.');
    }
}
