<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Http\Request;

class SubCategoryController extends Controller
{
    public $categories, $subCategories;

    public function index()
    {
        $this->subCategories = SubCategory::all();
        return view('admin.sub-category.index', ['sub_categories' => $this->subCategories]);
    }

    public function create()
    {
        $this->categories = Category::all();
        return view('admin.sub-category.create', ['categories' => $this->categories]);
    }

    public function store(Request $request)
    {
        SubCategory::newSubCategory($request);
        return back()->with('message', 'Sub category info create successfully.');
    }

    public function edit($id)
    {
        return view('admin.sub-category.edit', [
            'sub_category'  => SubCategory::find($id),
            'categories'    => Category::all(),
        ]);
    }

    public function update(Request $request, $id)
    {
        SubCategory::updateSubCategory($request, $id);
        return redirect('/sub-category')->with('message', 'Sub category info update successfully.');
    }
}
