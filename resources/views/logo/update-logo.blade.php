@extends('dashboard.master')


    @section('site-title')
        Admin | Update Post
    @endsection
    @section('page-main-title')
        Update Logo
    @endsection
    @section('content')
    <!-- Content wrapper -->
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="col-xl-12">
                <!-- File input -->
                <form action="/update-logo-submit/{id}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="card">
                        @if (Session::has('success'))
                            <p class="text-success text-center" id="alert">{{ Session::get('success') }}</p>
                        @endif
                        @if (Session::has('error'))
                            <p class="text-danger text-center" id="alert">{{ Session::get('error') }}</p>
                        @endif
                        <div class="card-body">
                            <input type="hidden" name="id" value="{{ $logo[0]->id }}">
                            <div class="row">
                                <div class="mb-2 col-12">
                                    <img src="../uploads/{{ $logo[0]->thumbnail }}" width="100px">
                                </div>
                                <div class="mb-3 col-12">
                                    <label for="formFile" class="form-label text-danger">Recommend image size ..x.. pixels.</label>
                                    <input class="form-control" type="file" name="thumbnail" />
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
