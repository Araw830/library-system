<?php

namespace App\Http\Controllers;

use App\Models\Library;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|unique:users,email',
            'password' => 'required|min:6',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Automatically create a library for this user
        Library::create([
            'user_id' => $user->id,
        ]);

        return response()->json([
            'message' => 'Registration successful and library created',
            'user' => $user,
        ]);
    }

     public function login(Request $request)
     {
         $request->validate([
             'email' => 'required',
             'password' => 'required',
         ]);

         $user = User::where('email', $request->email)->first();

         if (! $user || ! Hash::check($request->password, $user->password)) {
             return response()->json(['error' => 'Invalid credentials'], 401);
         }

         return response()->json([
             'message' => 'Login successful',
             'user' => $user,
         ]);
     }
}
