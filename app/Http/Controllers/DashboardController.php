<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Product;

class DashboardController extends Controller
{
 public function index()
{
    $userId = session('user_id');
    if (!$userId) return redirect('/login');

    $user = User::find($userId);
    if (!$user) return redirect('/login');

   

        $totalSellers   = User::where('role', 'seller')->count();
        $todaySellers   = User::where('role', 'seller')
                              ->whereDate('created_at', today())
                              ->count();

        $totalProducts  = Product::count();
        $todayProducts  = Product::whereDate('created_at', today())->count();

        return view('dashboard', compact(
            'user',
            'totalSellers',
            'todaySellers',
            'totalProducts',
            'todayProducts'
        ));
    

    return view('dashboard', compact('user'));
}


}
