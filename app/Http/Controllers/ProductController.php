<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class ProductController extends Controller
{
   public function index()
{
    $sellerId = session('user_id');

    $productsQuery = DB::table('products')->orderBy('id', 'desc');

    if ($sellerId != 1) {
        $productsQuery->where('seller_id', $sellerId);
    }

    $products = $productsQuery->paginate(3);

    $products->getCollection()->transform(function ($product) {
        $product->brands = json_decode($product->brands, true) ?? [];
        return $product;
    });

    return view('products.index', compact('products'));
}


 public function store(Request $request)
{
    $sellerId = session('user_id');

    // Ensure seller
    $user = DB::table('users')->where('id', $sellerId)->first();
    if (!$user || $user->role !== 'seller') {
        return redirect()->back()->with('error', 'Unauthorized');
    }

    // Validation
    $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'required|string',
        'brands' => 'required|array|min:1',
        'brands.*.brand_name' => 'required|string',
        'brands.*.detail' => 'required|string',
        'brands.*.price' => 'required|numeric',
        'brands.*.image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    try {

        $brandsData = [];

        foreach ($request->brands as $brand) {

            $image = $brand['image'];
            $filename = time().'_'.uniqid().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('public/public/uploads/brands'), $filename);

            $brandsData[] = [
                'brand_name' => $brand['brand_name'],
                'detail' => $brand['detail'],
                'price' => $brand['price'],
                'image' => 'public/public/uploads/brands/'.$filename, 
            ];
        }

        // Insert into products table
        DB::table('products')->insert([
            'seller_id' => $sellerId,
            'name' => $request->name,
            'description' => $request->description,
            'brands' => json_encode($brandsData),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Product added successfully');

    } catch (\Exception $e) {
        return redirect()->back()->with('error', $e->getMessage());
    }
}
public function pdf($id)
{
    $product = DB::table('products')->where('id', $id)->first();
    if (!$product) abort(404);

    $product->brands = json_decode($product->brands, true);
    if (!is_array($product->brands)) {
        $product->brands = [];
    }

    return view('products.pdf', compact('product'));
}
}