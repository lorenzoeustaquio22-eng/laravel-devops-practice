<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6'
        ]);

        User::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect('/users')->with('success', 'Student created successfully!');
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    // public function update(Request $request, User $user)
    // {
    //     $data = $request->validate([
    //         'first_name' => 'required|string|max:255',
    //         'last_name' => 'required|string|max:255',
    //         'email' => 'required|email|unique:users,email,' . $user->id,
    //         'password' => 'nullable|min:6',
    //     ]);

    //     if ($request->filled('password')) {
    //         $data['password'] = Hash::make($request->password);
    //     } else {
    //         unset($data['password']);
    //     }

    //     $user->update($data);

    //     return redirect()->route('users.index')->with('success', 'User updated successfully!');
    // }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $data = $request->only(['first_name', 'last_name', 'email']);

        // password optional
        if ($request->password) {
            $data['password'] = bcrypt($request->password);
        }

        // FILE UPLOAD
        if ($request->hasFile('file')) {

            $file = $request->file('file');
            $filename = time() . '.' . $file->getClientOriginalExtension();

            $path = $file->storeAs('uploads', $filename, 'public');

            $data['file'] = $path; // save to users table
        }

        $user->update($data);

        return redirect('/users')->with('success', 'User updated!');
    }



    public function destroy(User $user)
    {
        $user->delete();

        return redirect('/users')->with('success', 'Student deleted successfully!');
    }

    public function show(User $user)
    {
        return view('users.show', compact('user'));
    }

    public function profile($id) 
    {
        $user = User::findOrFail($id);
        // return view('profile', compact('user'));
        return view('profile', ['user' => $user]);
    } //sample
}
