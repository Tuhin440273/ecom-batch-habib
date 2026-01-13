<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\OtherImage;
use App\Models\Product;
use App\Models\SubCategory;
use App\Models\Unit;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        return view('admin.product.index', [
            // Typos Fixed: 'ltest' -> 'latest'
            'products' => Product::latest()->get(['id', 'name', 'price', 'image', 'selling_amount', 'sale', 'stock_amount']),
        ]);
    }

    public function create()
    {
        return view('admin.product.create', [
            'categories'     => Category::all(),
            'sub_categories' => SubCategory::all(),
            'brands'         => Brand::all(),
            'units'          => Unit::all(),
        ]);
    }

    public function getSubCategory(Request $request)
    {
        // Fix: Use Laravel Request instead of $_GET
        $subCategories = SubCategory::where('category_id', $request->id)->get();
        return response()->json($subCategories);
    }

    public function store(Request $request)
    {
        // Fix: $this->validate replaced with $request->validate
        $request->validate([
            'name'              => 'required',
            'category_id'       => 'required',
            'sub_category_id'   => 'required',
            'brand_id'          => 'required',
            'unit_id'           => 'required',
            'price'             => 'required',
            'short_description' => 'required',
            'long_description'  => 'required',
            'image'             => 'required',
            'other_image.*'     => 'required',
        ], [
            // Custom Messages
            'category_id.required' => 'Oi harami...catagori id de.',
            'name.required'        => 'Boder haddi cross korba na.',
        ]);

        // Assuming these static methods exist in your Models
        $productId = Product::newProduct($request);
        
        // Check if other images exist before calling the function to avoid errors
        if($request->hasFile('other_image')){
             OtherImage::newOtherImage($request->file('other_image'), $productId);
        }

        return back()->with('message', 'Product info save successfully.');
    }
}