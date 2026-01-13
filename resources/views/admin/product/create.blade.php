@extends('admin.master')

@section('title')
    Add Product
@endsection

@section('body')
    <!-- Start Content-->
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class=".card-title">Add Product Form</h4>
                    </div>
                    <div class="card-body">
                        <p class="text-center text-success">{{session('message')}}</p>
                        <form action="{{route('product.store')}}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label for="status" class="form-label">Category Name</label>
                                <select name="category_id" class="form-control" onchange="getSubCategory(this.value)">
                                    <option value="" selected disabled>---select Category---</option>
                                    @foreach($categories as $category)
                                        <option value="{{$category->id}}">{{$category->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="status" class="form-label">Sub Category Name</label>
                                <select name="sub_category_id" class="form-control" id="subCategory">
                                    <option value="" selected disabled>---Select Sub Category---</option>
                                    @foreach($sub_categories as $sub_category)
                                        <option value="{{$sub_category->id}}">{{$sub_category->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="status" class="form-label">Brand Name</label>
                                <select name="brand_id" class="form-control">
                                    <option value="" selected disabled>---Select Brand---</option>
                                    @foreach($brands as $brand)
                                        <option value="{{$brand->id}}">{{$brand->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="status" class="form-label">Unit Name</label>
                                <select name="unit_id" class="form-control">
                                    <option value="" selected disabled>---Select Unit---</option>
                                    @foreach($units as $unit)
                                        <option value="{{$unit->id}}">{{$unit->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputName" class="form-label">Name</label>
                                <input type="text" name="name" class="form-control" id="exampleInputName"
                                       aria-describedby="emailHelp" placeholder="Enter category name">
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputCode" class="form-label">Code</label>
                                <input type="text" name="code" class="form-control" id="exampleInputCode"
                                       aria-describedby="emailHelp" placeholder="Enter category name">
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputCode" class="form-label">Stock Amount</label>
                                <input type="number" name="stock_amount" class="form-control" id="exampleInputCode"
                                       aria-describedby="emailHelp" placeholder="Enter category name">
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputCode" class="form-label">Product Price</label>
                                <div class="input-group">
                                    <input type="number" name="regular_price" class="form-control" placeholder="Enter Regular Price"/>
                                    <input type="number" name="selling_price" class="form-control" placeholder="Enter Selling Price"/>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputPassword1" class="form-label">Short Description</label>
                                <textarea name="short_description" class="form-control" placeholder="Short Description"></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputPassword1" class="form-label">Long Description</label>
                                <textarea name="long_description" id="summernote" class="form-control"  placeholder="Long Description"></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputPassword1" class="form-label">Meta Title</label>
                                <textarea name="meta_title" class="form-control" placeholder="Meta Title"></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputPassword1" class="form-label">Meta Description</label>
                                <textarea name="meta_description" class="form-control" placeholder="Meta Description"></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="image" class="form-label">Image</label>
                                <input type="file" class="form-control" name="image" accept="image/*"/>
                            </div>
                            <div class="mb-3">
                                <label for="image" class="form-label">Other Image</label>
                                <input type="file" class="form-control" name="other_image[]" multiple accept="image/*"/>
                            </div>
                            <div class="mb-3">
                                <label for="status" class="form-label">Featured Status</label>
                                <label> <input type="radio" name="featured_status" value="1"/> Featured </label>
                                <label> <input type="radio" name="featured_status" value="0"/> Not Featured </label>
                            </div>
                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select name="status" class="form-control">
                                    <option value="" selected disabled>---select status---</option>
                                    <option value="1">Active</option>
                                    <option value="2">InActive</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary">Create New Product</button>
                        </form>
                    </div> <!-- end card-body-->
                </div> <!-- end card-->
            </div>
            <!-- end col -->
        </div>
        <!-- end row -->
    </div> <!-- container -->
@endsection
