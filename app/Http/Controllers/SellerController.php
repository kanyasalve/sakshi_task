<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class SellerController extends Controller
{
    public function index()
    {
        $sellers = User::where('role', 'seller')->get();
        return view('sellers.index', compact('sellers'));
    }


public function store(Request $request)
{
    $request->validate([
        'email' => 'required|email|unique:users,email',
        'mobile' => 'required|string|max:15',
        'password' => 'required|min:6',
        'skills' => 'required|array|min:1',
        'profile_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    try {
        $profile_image_path = null;

        if ($request->hasFile('profile_image')) {
            $file = $request->file('profile_image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/sellers'), $filename);
            $profile_image_path = 'uploads/sellers/' . $filename;
        }

        $skills = $request->skills ?? [];
        $skills_str = !empty($skills) ? implode(',', $skills) : null;

        DB::table('users')->insert([
            'email' => $request->email,
            'mobile' => $request->mobile,
            'country' => $request->country ?? null,
            'state' => $request->state ?? null,
            'skills' => $skills_str, 
            'role' => 'seller',
            'password' => $request->password,
            'profile_image' => $profile_image_path,
            'api_token' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('sellers.index')->with('success', 'Seller added successfully!');
    } catch (\Exception $e) {
        dd($e->getMessage());
    }


}

}
