<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    public $brands, $brand;

    public function index()
    {
//        $brands = Brand::all();
//        return view('admin.brand.index', compact('brands'));

//        $this->brands = Brand::all();
//        return view('admin.brand.index')->with('brands', $this->brands);

        $this->brands = Brand::all();
        return view('admin.brand.index', ['brands' => $this->brands]);
    }

    public function create()
    {
        return view('admin.brand.create');
    }

    public function store(Request $request)
    {
        Brand::newBrand($request);
        return back()->with('message', 'Brand info create successfully.');
    }

    public function edit($id)
    {
        $this->brand = Brand::find($id);
        return view('admin.brand.edit', ['brand' => $this->brand]);
    }

    public function update(Request $request)
    {
        Brand::updateBrand($request);
        return redirect('/brand')->with('message', "Brand info update successfully.");
    }

    public function delete($id)
    {
        Brand::deleteBrand($id);
        return back()->with('message', 'Brand info delete successfully.');
    }
}
