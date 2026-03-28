@extends('dashboard.master')
@section('site-title')
    Add Logo
@endsection
@section('page-main-title')
    Add Logo
@endsection
@section('content')
<div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="col-xl-12">
                <!-- File input -->
                <form action="/submit-logo" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="card">
                         @if (Session::has('message'))
                            <p class="text-danger text-center">{{ Session::get('message') }}</p>
                        @endif
                        <div class="card-body">

                            <div class="row">
                                <div class="mb-3 col-12">
                                    <label for="formFile" class="form-label text-danger">Recommend image size ..x.. pixels.</label>
                                    <input class="form-control" type="file" name="thumbnail" />
                                </div>
                            </div>
                            <div class="mb-3">
                                <input type="submit" class="btn btn-primary" value="Add Logo">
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