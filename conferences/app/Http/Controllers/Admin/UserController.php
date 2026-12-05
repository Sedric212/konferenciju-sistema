<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        return view('admin.users.index', [
            'users' => User::with('roles')
                ->orderBy('name')
                ->orderBy('last_name')
                ->get(),
        ]);
    }

    public function edit(int $id)
    {
        return view('admin.users.edit', [
            'user' => User::findOrFail($id),
        ]);
    }

    public function update(Request $request, int $id)
    {
        $user = User::findOrFail($id);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
        ]);

        $user->update($data);

        return to_route('admin.users.index')
            ->with('status', __('messages.saved'));
    }
}