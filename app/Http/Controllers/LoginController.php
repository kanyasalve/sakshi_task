<?php 
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid credentials'
            ], 401);
        }

        // generate + update token
        $token = Str::random(60);
        $user->api_token = $token;
        $user->save();

        return response()->json([
            'status' => true,
            'message' => 'Login successful',
            'token' => $token,
            'role' => $user->role
        ]);
    }

    public function logout(Request $request)
    {
        $user = User::where('api_token', $request->api_token)->first();

        if ($user) {
            $user->api_token = null;
            $user->save();
        }

        return response()->json([
            'status' => true,
            'message' => 'Logged out'
        ]);
    }
}

?>