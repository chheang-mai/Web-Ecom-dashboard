@extends('dashboard.master')
@section('content')

    @section('site-title')
        Admin | Add New Post
    @endsection
    @section('page-main-title')
        Add News
    @endsection

    <!-- Content wrapper -->
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="col-xl-12">
                <!-- File input -->
              <form action="/submit-new/" method="post" enctype="multipart/form-data">
    @csrf

    @if ($errors->any())
        <div class="alert alert-danger" id="alert">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        @if (Session::has('error'))
            <div class="alert alert-danger" id="alert">{{ Session::get('error') }}</div>
        @endif

        <div class="card-body">
            <div class="row">
                <div class="mb-3 col-12">
                    <label class="form-label">Title</label>
                    <input class="form-control" type="text" name="title" value="{{ old('title') }}" />
                </div>

                <div class="mb-3 col-12">
                    <label class="form-label">Thumbnail Image</label>
                    <input class="form-control" type="file" name="thumbnail" accept="image/*" />
                </div>

                <div class="mb-3 col-12">
                    <label class="form-label">Banner Image</label>
                    <input class="form-control" type="file" name="banner" accept="image/*" />
                </div>

                <div class="mb-3 col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" cols="30" rows="6">{{ old('description') }}</textarea>
                </div>
            </div>

            <div class="mb-3">
                <input type="submit" class="btn btn-primary" value="Add Post">
            </div>
        </div>
    </div>
</form>


            </div>
        </div>
    </div>

@endsection