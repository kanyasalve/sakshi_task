<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    // Login UI
    public function loginForm()
    {
        return view('login');
    }

    // Login logic (JSON response)
    public function login(Request $request)
    {
        if (!$request->email || !$request->password) {
            return response()->json([
                'status' => false,
                'message' => 'Email and password required'
            ]);
        }

        $user = DB::table('users')
            ->where('email', $request->email)
            ->first();

        if (!$user || $request->password !== $user->password) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid email or password'
            ]);
        }

        $token = Str::random(60);

        DB::table('users')
            ->where('id', $user->id)
            ->update([
                'api_token' => $token,
                'updated_at' => now()
            ]);

        session()->put([
            'user_id' => $user->id,
            'email'   => $user->email,
            'role'    => $user->role
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Login successful',
            'token'   => $token,
            'user'    => [
                'id'     => $user->id,
                'email'  => $user->email,
                'mobile' => $user->mobile,
                'role'   => $user->role
            ]
        ]);
    }
}
