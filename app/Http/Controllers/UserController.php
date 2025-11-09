<?php

namespace App\Http\Controllers;

use App\Models\UserModel;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = UserModel::orderBy('created_at', 'asc')->paginate(10);
        return view('user.index', compact('users'));
    }

    public function create()
    {
        return view('user.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_name' => 'required|string|max:255',
            'user_email' => 'required|email',
            'user_position' => 'required|string',
            'user_department' => 'required|string',
        ]);

        UserModel::create($data);

        return redirect()->route('user.index')->with('success', 'User created successfully');
    }

    public function show(UserModel $user)
    {
        return view('user.show', compact('user'));
    }

    public function edit(UserModel $user)
    {
        return view('user.edit', compact('user'));
    }

    public function update(Request $request, UserModel $user)
    {
        $data = $request->validate([
            'user_name' => 'required|string|max:255',
            'user_email' => 'required|email',
            'user_position' => 'required|string',
            'user_department' => 'required|string',
        ]);

        $user->update($data);

        return redirect()->route('user.index')->with('success', 'User updated successfully');
    }

    public function destroy(UserModel $user)
    {
        $user->delete();
        return redirect()->route('user.index')->with('success', 'User deleted successfully');
    }
}
