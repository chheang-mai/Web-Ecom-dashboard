@extends('dashboard.master')
@section('content')

    @section('site-title')
        Admin | Add Post
    @endsection
    @section('page-main-title')
        Add Post
    @endsection

    <!-- Content wrapper -->
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="col-xl-12">
                <!-- File input -->
              <form action="/update-new-submit/{{ $show[0]->id }}" method="post" enctype="multipart/form-data">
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
                <input type="hidden" name="id" value="{{ $show[0]->id }}">

                <div class="mb-3 col-12">
                    <label class="form-label">Title</label>
                    <input class="form-control" type="text" name="title" value="{{ $show[0]->title }}" />
                </div>

                <div class="mb-3 col-12">
                    <label class="form-label">Thumbnail Image</label>
                    <input class="form-control" type="file" name="thumbnail" />
                    <input type="hidden" name="OldThumbnail" value="{{ $show[0]->thumbnail }}" />
                </div>

                <div class="mb-3 col-12">
                    <label class="form-label">Banner Image</label>
                    <input class="form-control" type="file" name="banner" />
                    <input type="hidden" name="OldBanner" value="{{ $show[0]->banner }}" />
                </div>

                <div class="mb-3 col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" cols="30" rows="6">{{ $show[0]->description }}</textarea>
                </div>
            </div>

            <div class="mb-3">
                <input type="submit" class="btn btn-primary" value="Update Post">
            </div>
        </div>
    </div>
</form>


            </div>
        </div>
    </div>

@endsection