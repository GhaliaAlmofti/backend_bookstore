<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
  public function login(Request $request) {
    $request->validate([
        'username' => 'required',
        'password' => 'required'
    ]);

    $user = User::where('username', $request->username)->first();

    if (!$user || !Hash::check($request->password, $user->password)) {
        return response()->json(['message' => 'Invalid credentials'], 401);
    }


    if ($user->type !== 'admin') {
        return response()->json(['message' => 'Access Denied: Not an admin'], 403);
    }

    return response()->json([
        'token' => $user->createToken('admin_token')->plainTextToken,
        'user' => $user
    ]);
}
}
