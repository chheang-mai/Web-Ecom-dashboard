@extends('dashboard.master')
@section('site-title')
        Admin | Add Post
    @endsection
    @section('page-main-title')
        Add Product
    @endsection
    @section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="col-xl-12">
                <!-- File input -->
                <form action="/submit-product" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="card">
                        @if (Session::has('message'))
                            <p class="text-danger text-center">{{ Session::get('message') }}</p>
                        @endif
                        <div class="card-body">

                            <div class="row">
                                <div class="mb-3 col-6">
                                    <label for="formFile" class="form-label">Name</label>
                                    <input class="form-control" type="text" name="name" />
                                </div>
                                <div class="mb-3 col-6">
                                    <label for="formFile" class="form-label">Quantity</label>
                                    <input class="form-control" type="text" name="qty" />
                                </div>
                                <div class="mb-3 col-6">
                                    <label for="formFile" class="form-label">Sale Price</label>
                                    <input class="form-control" type="number" name="regular_price" />
                                </div>
                                <div class="mb-3 col-6">
                                    <label for="formFile" class="form-label">Regular Price</label>
                                    <input class="form-control" type="number" name="sale_price" />
                                </div>
                                <div class="mb-3 col-6">
                                    <label for="formFile" class="form-label">Available Size</label>
                                    <select name="size[]" class="form-control size-color" multiple="multiple">
                                       <option value="s">39-40</option>
                                       <option value="m">40-41</option>
                                       <option value="l">41-42</option>
                                       <option value="xl">42-43</option>
                                       <option value="xxl">43-44</option>
                                    </select>
                                </div>
                                <div class="mb-3 col-6">
                                    <label for="formFile" class="form-label">Available Color</label>
                                    <select name="color[]" class="form-control size-color" multiple="multiple">
                                        <option value="red">Red</option>
                                        <option value="blue">Blue</option>
                                        <option value="black">Black</option>
                                        <option value="white">White</option>
                                        <option value="green">Green</option>
                                    </select>
                                </div>
                                <div class="mb-3 col-6"> 
                                    <label for="formFile" class="form-label">Brand</label>
                                    <select name="category" class="form-control size-color" multiple="multiple">
                                       @foreach ($categories as $category)
                                         <option value="{{ $category->id }}">{{ $category->category_name }}></option>
                                       @endforeach
                                    </select>
                                </div>
                                <div class="mb-3 col-6">
                                    <label for="formFile" class="form-label ">Recommend image size <span style="color: red;">..x.. pixels.</span> </label>
                                    <input class="form-control" type="file" name="thumbnail" />
                                </div>
                                <div class="mb-3 col-12">
                                    <label for="formFile" class="form-label ">Description</label>
                                    <textarea name="description" class="form-control" cols="30" rows="10"></textarea>
                                </div>
                            </div>
                            <div class="mb-3">
                                <input type="submit" class="btn btn-primary" value="Add Product">
                            </div>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>

    @endsection
    @section('script')
    <script>
        @if ($errors->any())
            @foreach ($errors->all() as $err)
                toastr.error("{{ $err }}");
            @endforeach
        @endif
    </script>
@endsection