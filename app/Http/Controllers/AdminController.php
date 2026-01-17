<?php 
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard(Request $request){
        return view('admin.dashboard');
    }

    public function sellers(){
        $sellers = User::where('role','seller')->get();
        return view('admin.sellers',compact('sellers'));
    }

    public function products(){
        // fetch all products
        return view('admin.products');
    }
}
?>