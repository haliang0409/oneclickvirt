<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        return $this->success(User::paginate(20));
    }

    public function show($id)
    {
        $user = User::findOrFail($id);
        return $this->success($user);
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        // Basic validation - expand as needed
        $request->validate([
            'nickname' => 'nullable|string|max:64',
            'email' => 'nullable|email|max:128',
        ]);

        $user->update($request->only([
            'nickname', 'email', 'phone', 'telegram', 'qq', 'avatar'
        ]));

        return $this->success($user);
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return $this->success(null, 'User deleted successfully');
    }
}
