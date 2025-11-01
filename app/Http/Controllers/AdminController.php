<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{

   public function __construct()
   {
    $this->middleware('auth');
}
    // Admin dashboard (super_admin & admin)
public function index()
{
    $users = User::all();
    return view('admin.dashboard', compact('users'));
}

    // User dashboard
public function user()
{
    $user = auth()->user();
    return view('user.dashboard', compact('user'));
}

    // Create new user form
public function createUser()
{
    return view('admin.create-user');
}

    // Store new user
public function storeUser(Request $request)
{
    $request->validate([
        'name' => 'required|string',
        'email' => 'required|email|unique:users',
        'password' => 'required|string|min:6|confirmed',
        'role' => 'required|in:super_admin,admin,user',
    ]);

        // Create the new user
    $user = new User();
    $user->name = $request->name;
    $user->email = $request->email;
    $user->password = bcrypt($request->password);
    $user->role = $request->role;
    $user->save();

        // Get the updated users list
    $users = User::all();

        // Return to the dashboard view with success message
      //  return view('admin.dashboard', compact('users'))
          //     ->with('success', 'User created successfully!');
    return redirect()->route('admin.dashboard')->with('success', 'User created successfully!');

}

public function editUser(User $user)
{
        // only allow editing admin/user roles via UI (you can change this to include super_admin if you want)
    $roles = ['admin' => 'Admin', 'user' => 'User'];

    return view('admin.edit', compact('user', 'roles'));
}

public function updateUser(Request $request, User $user)
{

    $request->validate([
        'name'  => ['required', 'string', 'max:255'],
        'email' => [
            'required', 'email', 'max:255',
            Rule::unique('users', 'email')->ignore($user->id)
        ],
            // password optional on edit
        'password' => ['nullable', 'string', 'min:6', 'confirmed'],
            'role'     => ['required', Rule::in(['admin','user'])], // add 'super_admin' if you want to allow it
        ]);

    $user->name  = $request->name;
    $user->email = $request->email;
    $user->role  = $request->role;

    if ($request->filled('password')) {
        $user->password = bcrypt($request->password);
    }

    $user->save();

    return redirect()->route('admin.dashboard')->with('success', 'User updated successfully!');
}

public function destroyUser(User $user)
{
        // Block deleting yourself
    if ($user->id === Auth::id()) {
        return back()->with('error', "You can't delete your own account.");
    }

        // Optional: block deleting super_admin accounts
    if ($user->role === 'super_admin') {
        return back()->with('error', "You can't delete a Super Admin.");
    }

    $user->delete();

    return redirect()->route('admin.dashboard')->with('success', 'User deleted successfully!');
}

}
