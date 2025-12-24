<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
  public function update(Request $request) {
    $user = $request->user();
    $data = $request->validate([
        'name' => 'string|max:255',
        'email' => 'email|unique:users,email,'.$user->id,
        'password' => 'nullable|min:8|confirmed'
    ]);

    if (!empty($data['password'])) {
        $data['password'] = Hash::make($data['password']);
    }

    $user->update($data);
    return response()->json(['message' => 'Profile updated successfully']);
}
}
